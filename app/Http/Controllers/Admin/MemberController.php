<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MemberPdf;
use App\Helpers\MembershipTypes;
use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PreviewMembershipDesignRequest;
use App\Http\Requests\Admin\SaveMemberRequest;
use App\Models\Designation;
use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\MembershipPayment;
use App\Models\Organization;
use App\Models\Profession;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MemberController extends Controller
{
    public const SCREENS = [
        'directory' => ['image' => 20, 'path' => 'member', 'route' => 'member.index', 'title' => 'Central Person Directory', 'permission' => 'persons.view', 'view' => 'directory', 'icon' => 'fa-people-group'],
        'person-create' => ['image' => 21, 'path' => 'member/create', 'route' => 'member.create', 'title' => 'Add Member', 'permission' => 'persons.create', 'view' => 'person-form', 'icon' => 'fa-user-plus'],
        'person-profile' => ['image' => 22, 'path' => 'member/{person}', 'route' => 'member.show', 'title' => 'Person Profile Details', 'permission' => 'persons.view', 'view' => 'person-profile', 'icon' => 'fa-user'],
        'person-edit' => ['image' => 23, 'path' => 'member/{person}/edit', 'route' => 'member.edit', 'title' => 'Edit Person Profile', 'permission' => 'persons.edit', 'view' => 'person-form', 'icon' => 'fa-user-pen'],
        'memberships' => ['image' => 24, 'path' => 'memberships', 'route' => 'memberships.index', 'title' => 'Organization Membership List', 'permission' => 'memberships.view', 'view' => 'memberships', 'icon' => 'fa-users'],
        'member-details' => ['image' => 25, 'path' => 'memberships/{person}/details', 'route' => 'memberships.show', 'title' => 'Member Details & History', 'permission' => 'memberships.view', 'view' => 'member-details', 'icon' => 'fa-user-group'],
        'documents' => ['image' => 26, 'path' => 'memberships/{person}/documents', 'route' => 'memberships.documents', 'title' => 'Member Document Management', 'permission' => 'member-documents.view', 'view' => 'documents', 'icon' => 'fa-folder-open'],
        'verification' => ['image' => 27, 'path' => 'member-verification', 'route' => 'memberships.verification', 'title' => 'Member Search & Verification', 'permission' => 'memberships.verify', 'view' => 'verification', 'icon' => 'fa-user-check'],
        'applications' => ['image' => 28, 'path' => 'membership-applications', 'route' => 'membership-applications.index', 'title' => 'Membership Approval & Renewal', 'permission' => 'membership-applications.view', 'view' => 'applications', 'icon' => 'fa-user-plus'],
        'application-review' => ['image' => 29, 'path' => 'membership-applications/{person}/review', 'route' => 'membership-applications.show', 'title' => 'Application Review Details', 'permission' => 'membership-applications.review', 'view' => 'application-review', 'icon' => 'fa-clipboard-check'],
        'payments' => ['image' => 30, 'path' => 'membership-payments', 'route' => 'membership-payments.index', 'title' => 'Payment Verification Queue', 'permission' => 'membership-payments.view', 'view' => 'payments', 'icon' => 'fa-wallet'],
        'approval' => ['image' => 31, 'path' => 'membership-applications/{person}/decision', 'route' => 'membership-applications.decision', 'title' => 'Membership Approval / Rejection', 'permission' => 'membership-applications.review', 'view' => 'application-review', 'icon' => 'fa-user-check'],
        'membership-status' => ['image' => 32, 'path' => 'membership-status', 'route' => 'memberships.status', 'title' => 'Membership Status & Expiry Management', 'permission' => 'memberships.status', 'view' => 'membership-status', 'icon' => 'fa-user-clock'],
    ];

    public function show(Request $request): View|StreamedResponse
    {

        $screen = $request->route('screen');
        $page = self::SCREENS[$screen];

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization' => ['nullable', Rule::in(['BSTA', 'BTA', 'BPS', 'SKO', 'MTS', 'KTS'])],
            'status' => ['nullable', 'string', 'max:30'],
            'member_type' => ['nullable', Rule::in(app(MembershipTypes::class)->all()->pluck('code')->all())],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'selected' => ['nullable', 'integer', 'min:1', 'max:12'],
            'tab' => ['nullable', Rule::in(['overview', 'personal', 'memberships', 'education', 'committee', 'documents', 'history', 'payment', 'verification', 'add', 'renewal', 'reports', 'expired', 'suspended', 'canceled'])],
            'document' => ['nullable', 'integer', 'min:1', 'max:6'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50,100'],
            'format' => ['nullable', Rule::in(['csv', 'template'])],
        ]);
        $people = $this->people();
        $selected = $people->firstWhere('id', (int) ($request->route('person') ?? ($filters['selected'] ?? 1)));
        abort_unless($selected, 404);
        $statusField = match ($screen) {
            'applications', 'application-review', 'approval' => 'application_status',
            'payments' => 'payment_status',
            'membership-status' => 'membership_status',
            default => 'status'
        };
        $filtered = $people->filter(function (array $person) use ($filters, $statusField): bool {
            $search = mb_strtolower($filters['search'] ?? '');

            return ($search === '' || str_contains(mb_strtolower(implode(' ', $person)), $search))
                && (empty($filters['organization']) || $person['organization'] === $filters['organization'])
                && (empty($filters['status']) || $person[$statusField] === $filters['status'])
                && (empty($filters['member_type']) || $person['member_type'] === $filters['member_type'])
                && (empty($filters['gender']) || $person['gender'] === $filters['gender']);
        })->values();
        if (($filters['tab'] ?? '') === 'expired') {
            $filtered = $filtered->where('membership_status', 'expired')->values();
        }
        if (in_array($filters['tab'] ?? '', ['suspended', 'canceled'], true)) {
            $filtered = $filtered->where('membership_status', $filters['tab'])->values();
        }
        if (($filters['format'] ?? null) !== null) {
            return $this->export($filtered, $filters['format']);
        }
        $perPage = pagination_per_page();
        $rows = new LengthAwarePaginator($filtered->forPage(LengthAwarePaginator::resolveCurrentPage(), $perPage), $filtered->count(), $perPage, null, ['path' => $request->url(), 'query' => $request->query()]);
        $documents = collect([
            ['id' => 1, 'name' => 'National ID', 'file' => 'nid_sample.pdf', 'size' => '2.1 MB', 'status' => 'verified', 'icon' => 'fa-file-pdf'],
            ['id' => 2, 'name' => 'Academic certificate', 'file' => 'phd_certificate.pdf', 'size' => '1.8 MB', 'status' => 'verified', 'icon' => 'fa-file-pdf'],
            ['id' => 3, 'name' => 'Appointment letter', 'file' => 'appointment.pdf', 'size' => '1.2 MB', 'status' => 'verified', 'icon' => 'fa-file-pdf'],
            ['id' => 4, 'name' => 'Service certificate', 'file' => 'service_certificate.pdf', 'size' => '900 KB', 'status' => 'pending', 'icon' => 'fa-file-pdf'],
            ['id' => 5, 'name' => 'Profile photo', 'file' => 'profile_sample.jpg', 'size' => '450 KB', 'status' => 'verified', 'icon' => 'fa-file-image'],
            ['id' => 6, 'name' => 'Teaching certificate', 'file' => 'teaching_certificate.pdf', 'size' => '1.5 MB', 'status' => 'rejected', 'icon' => 'fa-file-pdf'],
        ]);
        $statuses = match ($screen) {
            'applications', 'application-review', 'approval' => ['pending', 'under-review', 'approved', 'correction', 'rejected', 'renewal'],
            'payments' => ['pending', 'verified', 'rejected', 'correction'],
            'membership-status' => ['active', 'expired', 'suspended', 'canceled', 'renewal'],
            default => ['active', 'pending', 'inactive', 'suspended']
        };

        return view('admin.membership-design.index', compact('screen', 'page', 'people', 'selected', 'rows', 'documents', 'statuses') + [
            'screens' => self::SCREENS,
            'selectedDocument' => $documents->firstWhere('id', (int) ($filters['document'] ?? 1)),
            'organizations' => ['BSTA', 'BTA', 'BPS', 'SKO', 'MTS', 'KTS'],
            'counts' => $people->countBy($statusField),
            'memberOrganizations' => $screen === 'person-create' ? Organization::query()->where('status', 'active')->orderBy('name_en')->get() : collect(),
            'membershipTypes' => app(MembershipTypes::class)->all(),
            'professions' => in_array($screen, ['person-create', 'person-edit'], true) ? Profession::query()->orderBy('name_en')->get() : collect(),
            'designations' => in_array($screen, ['person-create', 'person-edit'], true) ? Designation::query()->orderBy('name_en')->get() : collect(),
            'geographicAreas' => in_array($screen, ['person-create', 'person-edit'], true)
                ? GeographicArea::query()->where('status', 'active')->orderBy('sort_order')->orderBy('name_en')->get()->groupBy('type')
                : collect(),
        ]);
    }

    public function directory(Request $request): View|StreamedResponse
    {
        $query = $this->memberQuery($request);

        if ($request->query('format') === 'csv') {
            $members = (clone $query)->latest('id')->get();

            return response()->streamDownload(function () use ($members): void {
                $stream = fopen('php://output', 'w');
                fputcsv($stream, ['member_code', 'name_bn', 'name_en', 'email', 'phone', 'organization', 'status'], escape: '');
                foreach ($members as $member) {
                    fputcsv($stream, [$member->member_code, $member->name_bn, $member->name_en, $member->email, $member->phone, $member->organizationNames(), $member->status], escape: '');
                }
                fclose($stream);
            }, 'member-directory.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        $totals = Member::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active")
            ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending")
            ->selectRaw("SUM(CASE WHEN gender = 'male' THEN 1 ELSE 0 END) as male")
            ->selectRaw("SUM(CASE WHEN gender = 'female' THEN 1 ELSE 0 END) as female")
            ->toBase()
            ->first();

        $members = $query->latest('id')->paginate(pagination_per_page())->withQueryString();

        return view('admin.members.directory', [
            'members' => $members,
            'totals' => $totals,
            'screens' => self::SCREENS,
            'selected' => ['id' => $members->first()?->id ?? Member::query()->value('id') ?? 0],
            'statuses' => Member::STATUSES,
            ...$this->memberOptions(),
        ]);
    }

    public function store(SaveMemberRequest $request): RedirectResponse
    {
        return $this->saveMember($request, new Member);
    }

    public function update(SaveMemberRequest $request, Member $member): RedirectResponse
    {
        return $this->saveMember($request, $member);
    }

    public function edit(Member $member): View
    {
        $member->load(['organizations', 'profession', 'designation', 'organization']);
        $selected = $member->attributesToArray();
        $selected['birth_date'] = $member->birth_date?->toDateString();
        $selected['person_id'] = $member->member_code;
        $selected['designation'] = $member->designation?->displayName() ?? '';
        $selected['organization'] = $member->organizations->map->displayName()->join(', ');
        $selected['status'] = $member->status;
        $selected['name_en'] = $member->name_en;
        $options = $this->memberOptions();
        $options['memberOrganizations'] = Organization::query()->where('status', 'active')->orderBy('name_en')->get()->merge($member->organizations);
        $existingAreas = array_filter($member->only([
            'division_id', 'district_id', 'upazila_id', 'metropolitan_id',
            'permanent_division_id', 'permanent_district_id', 'permanent_upazila_id', 'permanent_metropolitan_id',
        ]));
        $options['geographicAreas'] = $options['geographicAreas']->flatten(1)->merge(GeographicArea::withoutGlobalScope('user-access')->whereIn('id', $existingAreas)->get())->unique('id')->values()->groupBy('type');

        return view('admin.members.edit', ['member' => $member, 'selected' => $selected, ...$options]);
    }

    private function saveMember(SaveMemberRequest $request, Member $member): RedirectResponse
    {
        $uploads = [];
        $oldUploads = $member->only(['photo_path', 'nid_softcopy_path']);
        $creating = ! $member->exists;
        try {
            foreach (['photo' => 'photos', 'nid_softcopy' => 'nid'] as $field => $folder) {
                if ($request->hasFile($field)) {
                    $uploads[$field.'_path'] = UploadHelper::upload($request->file($field), 'members/'.$folder);
                }
            }
            DB::transaction(function () use ($request, $member, $uploads, $creating): void {
                $memberships = collect($request->validated('memberships', []))->values();
                $primary = $memberships->first();
                $member->fill($request->safe()->only(Member::FORM_FIELDS));
                $member->organization_id = $primary['organization_id'] ?? null;
                $member->member_type = $primary['member_type'] ?? null;
                if ($creating) {
                    $member->created_by = $request->user()->id;
                }
                foreach ($uploads as $field => $path) {
                    $member->$field = $path;
                }
                $member->save();
                $password = $request->validated('password');
                if ($member->user) {
                    $userUpdates = [
                        'name' => $member->name_en,
                        'name_bn' => $member->name_bn,
                        'phone' => $member->phone,
                        'photo_path' => $member->photo_path,
                    ];
                    if ($member->email) {
                        $userUpdates['email'] = $member->email;
                    }
                    if (filled($password)) {
                        $userUpdates['password'] = $password;
                    }
                    $member->user->update($userUpdates);
                } elseif (filled($password) && $member->email) {
                    $user = User::create([
                        'name' => $member->name_en,
                        'name_bn' => $member->name_bn,
                        'email' => $member->email,
                        'phone' => $member->phone,
                        'username' => strtolower($member->member_code),
                        'password' => $password,
                        'photo_path' => $member->photo_path,
                        'status' => 'active',
                        'access_scope' => 'selected',
                        'change_password' => false,
                    ]);
                    $member->user_id = $user->id;
                    $member->save();
                }
                $existingOrganizationIds = $member->organizations()->pluck('organizations.id')->all();
                $member->organizations()->sync($memberships->mapWithKeys(fn (array $row): array => [$row['organization_id'] => [
                    'member_type' => $row['member_type'] ?? null,
                    ...($creating || ! in_array((int) $row['organization_id'], $existingOrganizationIds, true) ? ['application_status' => MembershipApplication::initialStatus()] : []),
                ]])->all());
            });
        } catch (\Throwable $exception) {
            foreach ($uploads as $path) {
                Storage::disk('uploads')->delete(substr($path, 8));
            }
            throw $exception;
        }
        foreach ($uploads as $field => $path) {
            if (! empty($oldUploads[$field]) && $oldUploads[$field] !== $path) {
                Storage::disk('uploads')->delete(substr($oldUploads[$field], 8));
            }
        }

        return ($request->user()->can('members.view') ? redirect()->route('admin.members.show', $member) : redirect()->route($creating ? 'admin.member.create' : 'admin.members.edit', $creating ? [] : $member))
            ->with('success', ui('Member saved successfully').' '.$member->member_code);
    }

    public function index(Request $request): View
    {

        $query = $this->memberQuery($request);
        $perPage = pagination_per_page();
        $modalMember = $request->filled('view_member')
            ? Member::query()->with(['profession', 'designation', 'organization', 'organizations', 'division', 'district', 'upazila', 'metropolitan'])->findOrFail($request->integer('view_member'))
            : null;

        return view('admin.members.index', [
            'members' => $query->latest('id')->paginate($perPage)->appends($request->except('view_member')),
            'modalMember' => $modalMember,
            ...$this->memberOptions(),
        ]);
    }

    public function personProfile(Request $request, int $person): View|StreamedResponse
    {
        abort_unless($request->user()?->can('persons.view') || $request->user()?->can('members.view'), 403);

        $filters = $request->validate([
            'tab' => ['nullable', Rule::in(['overview', 'personal', 'memberships', 'education', 'committee', 'documents', 'history'])],
            'document' => ['nullable', Rule::in(['photo', 'nid'])],
            'format' => ['nullable', Rule::in(['csv'])],
        ]);

        $relations = ['profession', 'designation', 'organizations'];
        foreach (['organization', 'division', 'district', 'upazila', 'metropolitan', 'permanentDivision', 'permanentDistrict', 'permanentUpazila', 'permanentMetropolitan'] as $relation) {
            $relations[$relation] = function (Relation $query): void {
                $query->getQuery()->withoutGlobalScope('user-access');
            };
        }

        $member = Member::query()->with($relations)->findOrFail($person);

        $applications = MembershipApplication::query()
            ->where('member_id', $member->id)
            ->with([
                'organization' => fn (Relation $query) => $query->withoutGlobalScope('user-access'),
                'reviewer',
            ])
            ->orderBy('id')
            ->get();
        if (($filters['format'] ?? null) === 'csv') {
            return response()->streamDownload(function () use ($member): void {
                $stream = fopen('php://output', 'w');
                fputcsv($stream, ['member_code', 'name_bn', 'name_en', 'email', 'phone', 'organization', 'status'], escape: '');
                fputcsv($stream, [$member->member_code, $member->name_bn, $member->name_en, $member->email, $member->phone, $member->organizationNames(), $member->status], escape: '');
                fclose($stream);
            }, $member->member_code.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        $activityEvents = collect();
        if ($member->created_at) {
            $activityEvents->push([
                'title' => ui('Member registered'),
                'subtitle' => $member->member_code,
                'remarks' => null,
                'at' => $member->created_at,
                'icon' => 'fa-user-plus',
            ]);
        }
        if ($member->declaration_accepted_at) {
            $activityEvents->push([
                'title' => ui('Declaration accepted'),
                'subtitle' => $member->displayName(),
                'remarks' => null,
                'at' => $member->declaration_accepted_at,
                'icon' => 'fa-file-signature',
            ]);
        }
        foreach ($applications as $application) {
            $orgName = $application->organization?->displayName() ?? ui('Organization');
            if ($application->created_at) {
                $activityEvents->push([
                    'title' => ui('Application submitted').' ('.$orgName.')',
                    'subtitle' => $application->code(),
                    'remarks' => null,
                    'at' => $application->created_at,
                    'icon' => 'fa-file-lines',
                ]);
            }
            $history = is_array($application->review_history) ? $application->review_history : [];
            if ($history !== []) {
                foreach ($history as $event) {
                    $activityEvents->push([
                        'title' => ui(ucfirst(str_replace('-', ' ', (string) ($event['status'] ?? 'pending')))).' ('.$orgName.')',
                        'subtitle' => (string) ($event['reviewer'] ?? ui('Central administration')),
                        'remarks' => $event['remarks'] ?? null,
                        'at' => $event['at'] ?? $application->reviewed_at ?? $application->updated_at,
                        'icon' => ($event['status'] ?? '') === 'rejected' ? 'fa-circle-xmark' : 'fa-user-check',
                    ]);
                }
            } elseif ($application->reviewed_at) {
                $activityEvents->push([
                    'title' => ui(ucfirst(str_replace('-', ' ', $application->application_status))).' ('.$orgName.')',
                    'subtitle' => $application->reviewer?->name ?? ui('Central administration'),
                    'remarks' => $application->review_note,
                    'at' => $application->reviewed_at,
                    'icon' => $application->application_status === 'rejected' ? 'fa-circle-xmark' : 'fa-user-check',
                ]);
            }
        }
        $activityEvents = $activityEvents->sortBy('at')->values();

        return view('admin.members.person-profile', [
            'member' => $member,
            'applications' => $applications,
            'payments' => MembershipPayment::query()->where('member_id', $member->id)->get()->keyBy('organization_id'),
            'activityEvents' => $activityEvents,
        ]);
    }

    public function detail(Member $member): View
    {
        $member->load(['profession', 'designation', 'organization', 'organizations', 'division', 'district', 'upazila', 'metropolitan']);

        return view('admin.members.show', compact('member'));
    }

    public function printList(Request $request): View
    {
        return view('admin.members.print', ['members' => $this->memberQuery($request)->latest('id')->get(), 'single' => false, 'filterSummary' => $this->printFilters()]);
    }

    public function printMember(Member $member): View
    {
        $member->load(['profession', 'designation', 'organization', 'organizations', 'division', 'district', 'upazila', 'metropolitan']);

        return view('admin.members.print', ['members' => collect([$member]), 'single' => true]);
    }

    public function listPdf(Request $request, MemberPdf $pdf): Response
    {
        return $this->pdfResponse($pdf, $this->memberQuery($request)->latest('id')->get(), false, 'members.pdf');
    }

    public function memberPdf(Member $member, MemberPdf $pdf): Response
    {
        $member->load(['profession', 'designation', 'organization', 'organizations', 'division', 'district', 'upazila', 'metropolitan']);

        return $this->pdfResponse($pdf, collect([$member]), true, $member->member_code.'.pdf');
    }

    private function pdfResponse(MemberPdf $pdf, Collection $members, bool $single, string $filename): Response
    {
        return response($pdf->render(view('admin.members.print', ['members' => $members, 'single' => $single, 'pdf' => true, 'filterSummary' => $single ? [] : $this->printFilters()])->render()), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    private function printFilters(): array
    {
        $filters = [];
        foreach (['search' => 'Search', 'from_date' => 'Registration from', 'to_date' => 'Registration to'] as $field => $label) {
            if (request()->filled($field)) {
                $filters[$label] = $field === 'search' ? request()->string($field)->toString() : system_date(request($field));
            }
        }
        foreach (['profession_id' => [Profession::class, 'Profession'], 'designation_id' => [Designation::class, 'Designation'], 'organization_id' => [Organization::class, 'Organization'], 'division_id' => [GeographicArea::class, 'Division'], 'district_id' => [GeographicArea::class, 'District'], 'upazila_id' => [GeographicArea::class, 'Upazila'], 'metropolitan_id' => [GeographicArea::class, 'Metropolitan']] as $field => [$model, $label]) {
            if (request()->filled($field)) {
                $record = $model::query()->find(request()->integer($field));
                $filters[$label] = $record?->displayName() ?? ui('Not provided');
            }
        }
        foreach (['gender' => 'Gender', 'member_type' => 'Membership type'] as $field => $label) {
            if (request()->filled($field)) {
                $filters[$label] = $field === 'member_type' ? membership_type_name(request()->string($field)->toString()) : ui(ucfirst(request()->string($field)->toString()));
            }
        }

        return $filters;
    }

    private function memberQuery(Request $request): Builder
    {
        $filters = $request->validate([
            'per_page' => ['nullable', 'integer', 'in:10,25,50,100'],
            'page' => ['nullable', 'integer', 'min:1'],
            'view_member' => ['nullable', 'integer', 'min:1'],
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(Member::STATUSES)],
            'profession_id' => ['nullable', 'integer'],
            'designation_id' => ['nullable', 'integer'],
            'organization_id' => ['nullable', 'integer'],
            'division_id' => ['nullable', 'integer'],
            'district_id' => ['nullable', 'integer'],
            'upazila_id' => ['nullable', 'integer'],
            'metropolitan_id' => ['nullable', 'integer'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'member_type' => ['nullable', Rule::in(app(MembershipTypes::class)->all()->pluck('code')->all())],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', Rule::when($request->filled('from_date'), ['after_or_equal:from_date'])],
        ]);
        $query = Member::query()->with(['profession', 'designation', 'organization', 'organizations', 'division', 'district', 'upazila', 'metropolitan']);
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['search'])) {
            $query->where(function (Builder $search) use ($filters): void {
                foreach (['member_code', 'name_bn', 'name_en', 'phone', 'email', 'nid', 'workplace'] as $field) {
                    $search->orWhere($field, 'like', '%'.$filters['search'].'%');
                }
            });
        }
        foreach (['profession_id', 'designation_id', 'division_id', 'district_id', 'upazila_id', 'metropolitan_id', 'gender'] as $field) {
            if (! empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }
        if (! empty($filters['organization_id']) || ! empty($filters['member_type'])) {
            $query->where(function (Builder $memberships) use ($filters): void {
                $memberships->whereHas('organizations', function (Builder $organizations) use ($filters): void {
                    if (! empty($filters['organization_id'])) {
                        $organizations->where('organizations.id', $filters['organization_id']);
                    }
                    if (! empty($filters['member_type'])) {
                        $organizations->where('member_organization.member_type', $filters['member_type']);
                    }
                })->orWhere(function (Builder $legacy) use ($filters): void {
                    $legacy->whereDoesntHave('organizations');
                    foreach (['organization_id', 'member_type'] as $field) {
                        if (! empty($filters[$field])) {
                            $legacy->where($field, $filters[$field]);
                        }
                    }
                });
            });
        }
        if (! empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }
        if (! empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        return $query;
    }

    private function memberOptions(): array
    {
        return [
            'membershipTypes' => app(MembershipTypes::class)->all(),
            'professions' => Profession::query()->orderBy('name_en')->get(),
            'designations' => Designation::query()->orderBy('name_en')->get(),
            'memberOrganizations' => Organization::query()->orderBy('name_en')->get(),
            'geographicAreas' => GeographicArea::query()->where('status', 'active')->orderBy('name_en')->get()->groupBy('type'),
        ];
    }

    public function preview(PreviewMembershipDesignRequest $request): RedirectResponse
    {
        return back()->withInput($request->safe()->except(['nid_softcopy', 'photo', 'document_file', 'import_file']))
            ->with('info', ui('Form checked successfully. This design preview does not save records.'));
    }

    private function export(Collection $people, string $format): StreamedResponse
    {
        return response()->streamDownload(function () use ($people, $format): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['name_bn', 'name_en', 'email', 'phone', 'organization', 'status'], escape: '');
            if ($format === 'csv') {
                foreach ($people as $person) {
                    fputcsv($stream, [$person['name_bn'], $person['name_en'], $person['email'], $person['phone'], $person['organization'], $person['membership_status']], escape: '');
                }
            }
            fclose($stream);
        }, $format === 'template' ? 'person-import-template.csv' : 'membership-preview.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function people(): Collection
    {
        $names = [
            ['প্রফেসর ড. আলমগীর হোসেন', 'Prof. Dr. Alamgir Hossain', 'Convener'],
            ['মো. নুরুল ইসলাম', 'Md. Nurul Islam', 'Member secretary'],
            ['ডা. ফারহানা আক্তার', 'Dr. Farhana Akter', 'Joint convener'],
            ['মো. আব্দুল করিম', 'Md. Abdul Karim', 'General secretary'],
            ['প্রিন্সিপাল মো. শফিকুল ইসলাম', 'Principal Md. Shafiqul Islam', 'Treasurer'],
            ['মাওলানা আব্দুর রহমান', 'Maulana Abdur Rahman', 'Organizing secretary'],
            ['শামসুন নাহার', 'Shamsun Nahar', 'Education affairs secretary'],
            ['মো. রফিকুল ইসলাম', 'Md. Rafiqul Islam', 'Member'],
            ['রেহানা পারভীন', 'Rehana Parvin', 'Member'],
            ['মো. হাসান মাহমুদ', 'Md. Hasan Mahmud', 'Member'],
            ['সালমা খাতুন', 'Salma Khatun', 'Member'],
            ['মো. আনিসুর রহমান', 'Md. Anisur Rahman', 'Member'],
        ];

        return collect($names)->map(function (array $name, int $index): array {
            $id = $index + 1;
            $org = ['BSTA', 'BTA', 'BPS', 'SKO', 'BSTA', 'MTS', 'KTS', 'BSTA', 'BTA', 'BPS', 'MTS', 'SKO'][$index];

            return [
                'id' => $id,
                'name_bn' => $name[0],
                'name_en' => $name[1],
                'designation' => $name[2],
                'organization' => $org,
                'person_id' => 'SKO-CP-'.str_pad((string) $id, 4, '0', STR_PAD_LEFT),
                'member_id' => $org.'-'.str_pad((string) (120 + $id), 5, '0', STR_PAD_LEFT),
                'application_id' => 'APP-2026-'.(1459 - $id),
                'gender' => in_array($index, [2, 6, 8, 10], true) ? 'female' : 'male',
                'status' => ['active', 'active', 'active', 'active', 'active', 'active', 'inactive', 'active', 'pending', 'active', 'suspended', 'pending'][$index],
                'membership_status' => ['active', 'active', 'renewal', 'canceled', 'active', 'expired', 'suspended', 'expired', 'active', 'active', 'renewal', 'active'][$index],
                'application_status' => ['under-review', 'approved', 'correction', 'rejected', 'pending', 'approved', 'under-review', 'renewal', 'pending', 'approved', 'correction', 'approved'][$index],
                'payment_status' => ['verified', 'verified', 'pending', 'rejected', 'pending', 'verified', 'verified', 'correction', 'pending', 'verified', 'verified', 'verified'][$index],
                'member_type' => ['general', 'general', 'life', 'employee', 'general', 'associate', 'general', 'general', 'life', 'general', 'associate', 'employee'][$index],
                'phone' => '0170000'.str_pad((string) $id, 4, '0', STR_PAD_LEFT),
                'email' => 'person'.$id.'@example.test',
                'nid' => '123450'.str_pad((string) $id, 4, '0', STR_PAD_LEFT),
                'birth_date' => '1980-01-15',
                'blood_group' => ['O+', 'A+', 'B+', 'O-'][$index % 4],
                'address' => 'ধানমন্ডি, ঢাকা, বাংলাদেশ',
                'unit' => ['Central committee', 'Dhaka district', 'Savar upazila'][$index % 3],
                'submitted_at' => '2026-11-10 10:24:00',
                'starts_at' => '2026-07-01',
                'expires_at' => in_array($index, [5, 7], true) ? '2026-03-01' : '2027-06-30',
                'amount' => $index === 2 ? 5000 : 500,
                'payment_method' => ['bKash', 'Nagad', 'Bank receipt'][$index % 3],
                'transaction' => 'TXN'.str_pad((string) (921000 + $id), 8, '0', STR_PAD_LEFT),
            ];
        });
    }
}
