<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MemberPdf;
use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Models\Committee;
use App\Models\CommitteeDesignation;
use App\Models\CommitteeDocument;
use App\Models\CommitteeLevel;
use App\Models\CommitteeMember;
use App\Models\CommitteeType;
use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\Organization;
use App\Services\CommitteeExcelImporter;
use App\Services\SimpleXlsxService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CommitteeController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,inactive'],
            'committee_status' => ['nullable', Rule::in(array_keys(Committee::STATUSES))],
            'approval_status' => ['nullable', Rule::in(array_keys(Committee::APPROVAL_STATUSES))],
            'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'committee_type_id' => ['nullable', 'integer', 'exists:committee_types,id'],
            'committee_level_id' => ['nullable', 'integer', 'exists:committee_levels,id'],
            'division_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'district_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'upazila_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'selected' => ['nullable', 'integer'],
        ]);

        $filters = $this->normalizeFilters($validated);
        $query = $this->filteredQuery($filters);

        $items = $query
            ->with([
                'organization',
                'committeeType',
                'committeeLevel',
                'division',
                'district',
                'upazila',
                'metropolitan',
                'approver',
                'committeeMembers' => fn ($q) => $q->with('designation', 'member')->orderBy('sort_order')->orderBy('id')->limit(5),
            ])
            ->withCount('committeeMembers')
            ->ordered()
            ->paginate(pagination_per_page())
            ->withQueryString();

        $selectedId = isset($validated['selected']) ? (int) $validated['selected'] : null;
        $selectedCommittee = $selectedId
            ? $items->getCollection()->firstWhere('id', $selectedId)
            : $items->getCollection()->first();

        $previewMap = $items->getCollection()->mapWithKeys(fn (Committee $committee): array => [
            $committee->id => $this->previewPayload($committee),
        ]);

        $years = Committee::query()
            ->whereNotNull('start_date')
            ->orWhereNotNull('end_date')
            ->get(['start_date', 'end_date'])
            ->flatMap(function (Committee $c): array {
                $list = [];
                if ($c->start_date) {
                    $list[] = (int) $c->start_date->format('Y');
                }
                if ($c->end_date) {
                    $list[] = (int) $c->end_date->format('Y');
                }

                return $list;
            })
            ->unique()
            ->sortDesc()
            ->values();

        return view('admin.committees.index', [
            'items' => $items,
            'stats' => $this->stats(),
            'filters' => $filters,
            'selectedCommittee' => $selectedCommittee,
            'previewMap' => $previewMap,
            'organizations' => $this->organizations(),
            'committeeTypes' => $this->committeeTypes(),
            'committeeLevels' => $this->committeeLevels(),
            'divisions' => $this->areas('division'),
            'districts' => $this->areas('district'),
            'upazilas' => $this->areas('upazila'),
            'years' => $years,
            'committeeStatuses' => Committee::STATUSES,
            'approvalStatuses' => Committee::APPROVAL_STATUSES,
        ]);
    }

    public function approvals(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'committee_level_id' => ['nullable', 'integer', 'exists:committee_levels,id'],
            'approval_status' => ['nullable', Rule::in(array_keys(Committee::APPROVAL_STATUSES))],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $organizationId = $validated['organization_id'] ?? null;
        $levelId = $validated['committee_level_id'] ?? null;
        $approvalStatus = array_key_exists('approval_status', $validated) && $validated['approval_status'] !== null
            ? (string) $validated['approval_status']
            : 'pending';

        $query = Committee::query()
            ->with(['organization', 'committeeType', 'committeeLevel', 'division', 'district', 'upazila', 'approver'])
            ->withCount('committeeMembers');

        if ($approvalStatus !== '') {
            $query->where('approval_status', $approvalStatus);
        }

        if ($organizationId) {
            $query->where('organization_id', $organizationId);
        }

        if ($levelId) {
            $query->where('committee_level_id', $levelId);
        }

        if ($search !== '') {
            $query->where(function (Builder $q) use ($search): void {
                $q->where('name_bn', 'like', '%'.$search.'%')
                    ->orWhere('name_en', 'like', '%'.$search.'%')
                    ->orWhere('reference_no', 'like', '%'.$search.'%')
                    ->orWhere('approval_no', 'like', '%'.$search.'%')
                    ->orWhereHas('organization', function (Builder $org) use ($search): void {
                        $org->where('name_bn', 'like', '%'.$search.'%')
                            ->orWhere('name_en', 'like', '%'.$search.'%')
                            ->orWhere('acronym', 'like', '%'.$search.'%');
                    });
            });
        }

        $items = $query->orderByDesc('updated_at')
            ->paginate(pagination_per_page())
            ->withQueryString();

        $counts = [
            'pending' => Committee::query()->where('approval_status', 'pending')->count(),
            'approved' => Committee::query()->where('approval_status', 'approved')->count(),
            'rejected' => Committee::query()->where('approval_status', 'rejected')->count(),
        ];

        return view('admin.committees.approvals', [
            'items' => $items,
            'counts' => $counts,
            'filters' => [
                'search' => $search,
                'organization_id' => $organizationId,
                'committee_level_id' => $levelId,
                'approval_status' => $approvalStatus,
            ],
            'organizations' => $this->organizations(),
            'committeeLevels' => $this->committeeLevels(),
            'approvalStatuses' => Committee::APPROVAL_STATUSES,
        ]);
    }

    public function decideApproval(Request $request, Committee $committee): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject,pending'],
            'approval_no' => ['nullable', 'string', 'max:120'],
            'approval_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $decision = $validated['decision'];
        $note = trim((string) ($validated['approval_note'] ?? ''));

        if ($decision === 'approve') {
            $orgPrefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) ($committee->organization?->acronym ?: 'SKO')));
            $approvalNo = trim((string) ($validated['approval_no'] ?? ''))
                ?: ($committee->approval_no ?: sprintf('%s/APR/%s/%03d', $orgPrefix ?: 'SKO', now()->format('Y'), $committee->id));

            $committee->update([
                'approval_status' => 'approved',
                'approval_no' => $approvalNo,
                'approved_by' => $request->user()?->id,
                'approved_at' => now(),
                'approval_note' => $note !== '' ? $note : null,
                'is_active' => true,
            ]);
            $message = 'কমিটিটি সফলভাবে অনুমোদিত হয়েছে এবং ওয়েবসাইটে প্রকাশিত হয়েছে।';
        } elseif ($decision === 'reject') {
            $committee->update([
                'approval_status' => 'rejected',
                'approved_by' => $request->user()?->id,
                'approved_at' => now(),
                'approval_note' => $note !== '' ? $note : null,
                'is_active' => false,
            ]);
            $message = 'কমিটির অনুমোদন প্রস্তাব প্রত্যাখ্যান করা হয়েছে।';
        } else {
            $committee->update([
                'approval_status' => 'pending',
                'approved_by' => null,
                'approved_at' => null,
                'approval_note' => $note !== '' ? $note : null,
                'is_active' => false,
            ]);
            $message = 'কমিটিটি পুনরায় অপেক্ষমাণ তালিকায় পাঠানো হয়েছে।';
        }

        return redirect()->back()->with('success', $message);
    }

    public function bulkDecideApproval(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'committee_ids' => ['required', 'array', 'min:1'],
            'committee_ids.*' => ['integer', 'distinct', 'exists:committees,id'],
            'decision' => ['required', 'in:approve,reject,pending'],
            'approval_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $decision = $validated['decision'];
        $note = trim((string) ($validated['approval_note'] ?? ''));
        $noteValue = $note !== '' ? $note : null;
        $userId = $request->user()?->id;
        $now = now();

        $count = DB::transaction(function () use ($validated, $decision, $noteValue, $userId, $now): int {
            $committees = Committee::query()
                ->with('organization')
                ->whereIn('id', $validated['committee_ids'])
                ->get();

            foreach ($committees as $committee) {
                if ($decision === 'approve') {
                    $orgPrefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) ($committee->organization?->acronym ?: 'SKO')));
                    $approvalNo = $committee->approval_no ?: sprintf('%s/APR/%s/%03d', $orgPrefix ?: 'SKO', $now->format('Y'), $committee->id);

                    $committee->update([
                        'approval_status' => 'approved',
                        'approval_no' => $approvalNo,
                        'approved_by' => $userId,
                        'approved_at' => $now,
                        'approval_note' => $noteValue,
                        'is_active' => true,
                    ]);
                } elseif ($decision === 'reject') {
                    $committee->update([
                        'approval_status' => 'rejected',
                        'approved_by' => $userId,
                        'approved_at' => $now,
                        'approval_note' => $noteValue,
                        'is_active' => false,
                    ]);
                } else {
                    $committee->update([
                        'approval_status' => 'pending',
                        'approved_by' => null,
                        'approved_at' => null,
                        'approval_note' => $noteValue,
                        'is_active' => false,
                    ]);
                }
            }

            return $committees->count();
        });

        $message = match ($decision) {
            'approve' => sprintf('%s টি কমিটি সফলভাবে অনুমোদিত হয়েছে এবং ওয়েবসাইটে প্রকাশিত হয়েছে।', system_number($count)),
            'reject' => sprintf('%s টি কমিটির অনুমোদন প্রস্তাব প্রত্যাখ্যান করা হয়েছে।', system_number($count)),
            default => sprintf('%s টি কমিটি পুনরায় অপেক্ষমাণ তালিকায় পাঠানো হয়েছে।', system_number($count)),
        };

        return redirect()->back()->with('success', $message);
    }

    public function membersIndex(Request $request): View
    {
        [$query, $permitted, $allowed, $filters] = $this->filteredMembers($request);

        $items = $query->orderByDesc('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        $memberStats = [
            'total' => $permitted()->count(),
            'top_leaders' => $permitted()->where('is_top_leader', true)->count(),
            'executive' => $permitted()->where('is_executive', true)->count(),
            'active' => $permitted()->where('status', 'active')->count(),
        ];

        $committees = Committee::query()
            ->with('organization')
            ->when($allowed !== null, fn (Builder $q) => $q->whereIn('id', $allowed))
            ->orderBy('name_bn')
            ->get(['id', 'organization_id', 'name_bn', 'name_en']);

        return view('admin.committees.members', [
            'items' => $items,
            'stats' => $memberStats,
            'filters' => $filters,
            'committees' => $committees,
            'organizations' => $allowed === null ? $this->organizations() : $this->organizations()->whereIn('id', $committees->pluck('organization_id'))->values(),
            'designations' => $this->committeeDesignations(),
        ]);
    }

    /** Printable list, one set of A4 pages per committee, using the same filters as the list page. */
    public function membersDocument(Request $request): View
    {
        [$query] = $this->filteredMembers($request);

        $groups = $query
            ->with(['committee.organization', 'designation', 'member.designation'])
            ->get()
            ->sortBy([
                fn (CommitteeMember $a, CommitteeMember $b): int => [$a->committee?->sort_order, $a->committee_id] <=> [$b->committee?->sort_order, $b->committee_id],
                fn (CommitteeMember $a, CommitteeMember $b): int => [! $a->is_top_leader, $a->designation?->sort_order ?? PHP_INT_MAX, $a->sort_order, $a->id]
                    <=> [! $b->is_top_leader, $b->designation?->sort_order ?? PHP_INT_MAX, $b->sort_order, $b->id],
            ])
            ->groupBy('committee_id');

        return view('admin.committees._members-document', ['groups' => $groups]);
    }

    /** @return array{0: Builder, 1: \Closure, 2: ?array, 3: array<string, mixed>} */
    private function filteredMembers(Request $request): array
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'committee_id' => ['nullable', 'integer', 'exists:committees,id'],
            'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'committee_designation_id' => ['nullable', 'integer', 'exists:committee_designations,id'],
            'role_filter' => ['nullable', 'in:top_leader,executive'],
            'status' => ['nullable', Rule::in(array_keys(CommitteeMember::STATUSES))],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $committeeId = $validated['committee_id'] ?? null;
        $organizationId = $validated['organization_id'] ?? null;
        $designationId = $validated['committee_designation_id'] ?? null;
        $roleFilter = (string) ($validated['role_filter'] ?? '');
        $status = (string) ($validated['status'] ?? '');

        $allowed = \App\Helpers\UserAccess::committeeIds($request->user());
        $permitted = fn (): Builder => CommitteeMember::query()
            ->when($allowed !== null, fn (Builder $q) => $q->whereIn('committee_id', $allowed));

        $query = $permitted()
            ->with(['committee.organization', 'designation', 'member']);

        if ($committeeId) {
            $query->where('committee_id', $committeeId);
        }

        if ($organizationId) {
            $query->whereHas('committee', fn (Builder $q) => $q->where('organization_id', $organizationId));
        }

        if ($designationId) {
            $query->where('committee_designation_id', $designationId);
        }

        if ($roleFilter === 'top_leader') {
            $query->where('is_top_leader', true);
        } elseif ($roleFilter === 'executive') {
            $query->where('is_executive', true);
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function (Builder $q) use ($search): void {
                $q->whereHas('member', function (Builder $m) use ($search): void {
                    $m->where('name_bn', 'like', '%'.$search.'%')
                        ->orWhere('name_en', 'like', '%'.$search.'%')
                        ->orWhere('member_code', 'like', '%'.$search.'%')
                        ->orWhere('institution', 'like', '%'.$search.'%')
                        ->orWhere('workplace', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                })->orWhereHas('committee', function (Builder $sub) use ($search): void {
                    $sub->where('name_bn', 'like', '%'.$search.'%')
                        ->orWhere('name_en', 'like', '%'.$search.'%');
                });
            });
        }

        $filters = [
            'search' => $search,
            'committee_id' => $committeeId,
            'organization_id' => $organizationId,
            'committee_designation_id' => $designationId,
            'role_filter' => $roleFilter,
            'status' => $status,
        ];

        return [$query, $permitted, $allowed, $filters];
    }

    public function storeAnyMember(Request $request): RedirectResponse
    {
        $request->validate([
            'committee_id' => ['required', 'integer', 'exists:committees,id'],
        ]);

        $committee = Committee::query()->findOrFail($request->integer('committee_id'));

        return $this->storeMember($request, $committee);
    }

    public function create(): View
    {
        $item = new Committee([
            'committee_status' => 'current',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return $this->formView('admin.committees.create', $item);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $data = $this->prepareCommitteeData($validated);

        $canApprove = $request->user()?->can('committees.approve') ?? false;
        $requestedApproval = (string) ($data['approval_status'] ?? 'pending');

        if ($canApprove && $requestedApproval === 'approved') {
            $org = Organization::withoutGlobalScope('user-access')->find($data['organization_id']);
            $orgPrefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) ($org?->acronym ?: 'SKO')));
            $data['approval_status'] = 'approved';
            $data['approval_no'] = trim((string) ($data['approval_no'] ?? '')) ?: sprintf('%s/APR/%s/%s', $orgPrefix ?: 'SKO', now()->format('Y'), strtoupper(Str::random(4)));
            $data['approved_by'] = $request->user()?->id;
            $data['approved_at'] = now();
        } else {
            $data['approval_status'] = 'pending';
            $data['approval_no'] = null;
            $data['approved_by'] = null;
            $data['approved_at'] = null;
            $data['is_active'] = false;
        }

        $committee = DB::transaction(function () use ($request, $data): Committee {
            $committee = Committee::create($data);
            $this->syncInitialMembers(
                $committee,
                (array) $request->input('members', [])
            );
            $this->storeUploadedDocuments($committee, $request);

            return $committee;
        });

        return $this->done($request);
    }

    public function show(Committee $committee): View
    {
        $committee->load([
            'organization',
            'committeeType',
            'committeeLevel',
            'division',
            'district',
            'upazila',
            'metropolitan',
            'approver',
            'committeeMembers.designation',
            'committeeMembers.member',
            'documents.uploader',
        ]);

        $topLeaders = $committee->committeeMembers->where('is_top_leader', true)->values();
        if ($topLeaders->isEmpty()) {
            $topLeaders = $committee->committeeMembers->take(2)->values();
        }

        return view('admin.committees.show', [
            'committee' => $committee,
            'topLeaders' => $topLeaders,
            'hierarchy' => $this->buildHierarchy($committee),
            'designations' => $this->committeeDesignations(),
            'documentTypes' => CommitteeDocument::TYPES,
            'contact' => $committee->resolvedContact(),
        ]);
    }

    public function edit(Committee $committee): View
    {
        $committee->load([
            'organization',
            'committeeType',
            'committeeLevel',
            'division',
            'district',
            'upazila',
            'metropolitan',
            'approver',
            'committeeMembers.designation',
            'committeeMembers.member',
            'documents.uploader',
        ]);

        return $this->formView('admin.committees.edit', $committee);
    }

    public function update(Request $request, Committee $committee): RedirectResponse
    {
        $validated = $request->validate($this->rules($committee->id));
        $data = $this->prepareCommitteeData($validated, $committee->id);
        unset($data['approval_status'], $data['approval_no']);

        DB::transaction(function () use ($request, $committee, $data): void {
            $committee->update($data);
            $this->storeUploadedDocuments($committee, $request);
        });

        return $this->done($request);
    }

    public function destroy(Committee $committee): RedirectResponse
    {
        $committee->delete();

        return to_route('admin.committees.index')->with('success', ui('Record deleted'));
    }

    public function storeMember(Request $request, Committee $committee): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => [
                'required',
                'integer',
                'exists:members,id',
                Rule::unique('committee_members', 'member_id')->where('committee_id', $committee->id),
            ],
            'committee_designation_id' => ['nullable', 'integer', 'exists:committee_designations,id'],
            'designation_label' => ['nullable', 'string', 'max:150'],
            'is_executive' => ['nullable', 'boolean'],
            'is_top_leader' => ['nullable', 'boolean'],
            'status' => ['nullable', Rule::in(array_keys(CommitteeMember::STATUSES))],
        ], [
            'member_id.required' => 'অনুগ্রহ করে একজন নিবন্ধিত সদস্য নির্বাচন করুন।',
            'member_id.unique' => 'এই সদস্য ইতোমধ্যেই এই কমিটিতে যুক্ত আছেন।',
        ]);

        $designation = ! empty($validated['committee_designation_id'])
            ? CommitteeDesignation::query()->find($validated['committee_designation_id'])
            : null;

        $committee->committeeMembers()->create([
            'member_id' => (int) $validated['member_id'],
            'committee_designation_id' => $designation?->id,
            'designation_label' => ($validated['designation_label'] ?? null) ?: $designation?->name_bn ?: 'সদস্য',
            'is_executive' => $request->boolean('is_executive', $designation ? $designation->category !== 'general' : true),
            'is_top_leader' => $request->boolean('is_top_leader'),
            'status' => $validated['status'] ?? 'active',
            'sort_order' => (int) $committee->committeeMembers()->max('sort_order') + 1,
        ]);

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function updateMember(Request $request, Committee $committee, CommitteeMember $committeeMember): RedirectResponse
    {
        abort_unless($committeeMember->committee_id === $committee->id, 404);

        $validated = $request->validate([
            'committee_designation_id' => ['nullable', 'integer', 'exists:committee_designations,id'],
            'designation_label' => ['nullable', 'string', 'max:150'],
            'status' => ['required', Rule::in(array_keys(CommitteeMember::STATUSES))],
            'is_executive' => ['nullable', 'boolean'],
            'is_top_leader' => ['nullable', 'boolean'],
        ]);

        $designation = ! empty($validated['committee_designation_id'])
            ? CommitteeDesignation::query()->find($validated['committee_designation_id'])
            : null;

        $committeeMember->update([
            'committee_designation_id' => $designation?->id,
            'designation_label' => ($validated['designation_label'] ?? null) ?: $designation?->name_bn ?: $committeeMember->designation_label,
            'status' => $validated['status'],
            'is_executive' => $request->boolean('is_executive'),
            'is_top_leader' => $request->boolean('is_top_leader'),
        ]);

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function destroyMember(Committee $committee, CommitteeMember $committeeMember): RedirectResponse
    {
        abort_unless($committeeMember->committee_id === $committee->id, 404);
        $committeeMember->delete();

        return redirect()->back()->with('success', ui('Record deleted'));
    }

    public function importMembers(Request $request, Committee $committee): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $imported = 0;
        $skipped = 0;
        $handle = fopen($request->file('csv_file')->getPathname(), 'r');
        if ($handle !== false) {
            fgetcsv($handle, escape: '');
            $nextSort = (int) $committee->committeeMembers()->max('sort_order') + 1;
            $designationsByTitle = CommitteeDesignation::query()->get()->keyBy('name_bn');
            $existingMemberIds = $committee->committeeMembers()->pluck('member_id')->all();

            while (($row = fgetcsv($handle, escape: '')) !== false) {
                $identifier = trim((string) ($row[0] ?? ''));
                $desigLabel = trim((string) ($row[1] ?? 'সদস্য'));
                $isTop = ! empty($row[2]) && in_array(strtolower(trim((string) $row[2])), ['1', 'yes', 'true'], true);

                if ($identifier === '') {
                    continue;
                }

                $member = Member::withoutGlobalScope('user-access')
                    ->where('member_code', $identifier)
                    ->orWhere('phone', $identifier)
                    ->orWhere('email', $identifier)
                    ->first();

                if (! $member || in_array($member->id, $existingMemberIds, true)) {
                    $skipped++;

                    continue;
                }

                $designation = $designationsByTitle->get($desigLabel);
                $committee->committeeMembers()->create([
                    'member_id' => $member->id,
                    'committee_designation_id' => $designation?->id,
                    'designation_label' => $desigLabel ?: 'সদস্য',
                    'is_executive' => $designation ? $designation->category !== 'general' : false,
                    'is_top_leader' => $isTop || $designation?->category === 'primary',
                    'status' => 'active',
                    'sort_order' => $nextSort++,
                ]);
                $existingMemberIds[] = $member->id;
                $imported++;
            }
            fclose($handle);
        }

        $message = sprintf('ইমপোর্ট সম্পন্ন: %d জন যুক্ত, %d জন বাদ পড়েছে (নিবন্ধিত সদস্য নয় বা ইতোমধ্যে যুক্ত)।', $imported, $skipped);

        return redirect()->back()->with('success', $message);
    }

    public function storeDocument(Request $request, Committee $committee): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'document_type' => ['required', Rule::in(array_keys(CommitteeDocument::TYPES))],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx,xls,xlsx', 'max:10240'],
        ]);

        $file = $request->file('file');
        $path = UploadHelper::upload($file, 'committees/documents');

        $committee->documents()->create([
            'title' => $validated['title'],
            'document_type' => $validated['document_type'],
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => (int) $file->getSize(),
            'uploaded_by' => $request->user()?->id,
        ]);

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function downloadDocument(Committee $committee, CommitteeDocument $document): BinaryFileResponse
    {
        abort_unless($document->committee_id === $committee->id, 404);

        $relativePath = ltrim(preg_replace('#^uploads/#', '', (string) $document->file_path), '/');
        abort_unless($relativePath !== '' && ! str_contains($relativePath, '..') && Storage::disk('uploads')->exists($relativePath), 404);

        return response()->download(
            Storage::disk('uploads')->path($relativePath),
            $document->original_name ?: basename($relativePath)
        );
    }

    public function destroyDocument(Committee $committee, CommitteeDocument $document): RedirectResponse
    {
        abort_unless($document->committee_id === $committee->id, 404);

        $relativePath = ltrim(preg_replace('#^uploads/#', '', (string) $document->file_path), '/');
        if ($relativePath !== '' && ! str_contains($relativePath, '..') && Storage::disk('uploads')->exists($relativePath)) {
            Storage::disk('uploads')->delete($relativePath);
        }

        $document->delete();

        return redirect()->back()->with('success', ui('Record deleted'));
    }

    public function memberSearch(Request $request): JsonResponse
    {
        // Used by the committee pages and by the application form
        abort_unless($request->user()->canAny(['committees.view', 'committee-applications.create']), 403);

        $term = trim((string) $request->query('q', ''));
        $excludeCommitteeId = $request->integer('committee_id') ?: null;

        $existingMemberIds = $excludeCommitteeId
            ? CommitteeMember::query()->where('committee_id', $excludeCommitteeId)->pluck('member_id')->all()
            : [];

        $members = Member::withoutGlobalScope('user-access')
            ->when($existingMemberIds !== [], fn (Builder $q) => $q->whereNotIn('id', $existingMemberIds))
            ->when($term !== '', function (Builder $q) use ($term): void {
                $q->where(function (Builder $sub) use ($term): void {
                    $sub->where('name_bn', 'like', '%'.$term.'%')
                        ->orWhere('name_en', 'like', '%'.$term.'%')
                        ->orWhere('member_code', 'like', '%'.$term.'%')
                        ->orWhere('phone', 'like', '%'.$term.'%')
                        ->orWhere('email', 'like', '%'.$term.'%');
                });
            })
            ->orderBy('name_bn')
            ->limit(25)
            ->get(['id', 'member_code', 'name_bn', 'name_en', 'phone', 'email', 'institution', 'workplace', 'photo_path']);

        return response()->json([
            'results' => $members->map(fn (Member $m): array => [
                'id' => $m->id,
                'text' => sprintf('%s (%s) — %s', $m->displayName(), $m->member_code, $m->phone ?: 'N/A'),
                'name_bn' => $m->name_bn,
                'name_en' => $m->name_en,
                'member_code' => $m->member_code,
                'workplace' => $m->institution ?: $m->workplace,
                'phone' => $m->phone,
                'email' => $m->email,
                'photo' => $m->photo_path ? (str_starts_with($m->photo_path, 'http') ? $m->photo_path : asset($m->photo_path)) : null,
            ]),
        ]);
    }

    public function downloadImportTemplate(string $format, CommitteeExcelImporter $importer, SimpleXlsxService $xlsx): Response|StreamedResponse
    {
        $rows = $importer->sampleRows();

        if ($format === 'xlsx') {
            $binary = $xlsx->buildXlsx($rows, 'Committees');

            return response($binary, 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="committees-import-template.xlsx"',
                'Cache-Control' => 'private, no-store',
            ]);
        }

        return response()->streamDownload(function () use ($rows): void {
            $stream = fopen('php://output', 'w');
            fwrite($stream, "\xEF\xBB\xBF");
            foreach ($rows as $row) {
                fputcsv($stream, $row, escape: '');
            }
            fclose($stream);
        }, 'committees-import-template.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function importCommittees(Request $request, CommitteeExcelImporter $importer): RedirectResponse
    {
        $request->validate([
            'import_file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
        ]);

        $file = $request->file('import_file');

        try {
            $user = $request->user();
            $result = $importer->import(
                $file->getPathname(),
                $file->getClientOriginalExtension(),
                (bool) $user?->can('committees.approve'),
                $user?->id,
            );
        } catch (RuntimeException $exception) {
            return redirect()->back()->withErrors(['import_file' => $exception->getMessage()]);
        }

        $message = sprintf(
            'ইমপোর্ট সম্পন্ন: %s টি কমিটি তৈরি হয়েছে (অপেক্ষমাণ অবস্থায়), %s টি বাদ পড়েছে।',
            system_number($result['imported']),
            system_number($result['skipped']),
        );

        $redirect = redirect()->route('admin.committees.index');
        if ($result['imported'] > 0) {
            $redirect->with('success', $message);
        } else {
            $redirect->with('warning', $message);
        }

        if ($result['errors'] !== []) {
            $redirect->with('import_errors', $result['errors']);
        }

        return $redirect;
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $filters = $this->normalizeFilters($request->all());
        $committees = $this->filteredQuery($filters)
            ->with(['organization', 'committeeType', 'committeeLevel', 'division', 'district'])
            ->withCount('committeeMembers')
            ->ordered()
            ->get();

        return response()->streamDownload(function () use ($committees): void {
            $stream = fopen('php://output', 'w');
            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, [
                'Reference No',
                'Name (BN)',
                'Name (EN)',
                'Organization',
                'Type',
                'Level',
                'Location',
                'Tenure',
                'Expiry Date',
                'Members',
                'Status',
            ], escape: '');

            foreach ($committees as $committee) {
                fputcsv($stream, [
                    $committee->reference_no ?: '',
                    $committee->name_bn,
                    $committee->name_en,
                    $committee->organization?->displayName() ?? '',
                    $committee->committeeType?->localizedName() ?? '',
                    $committee->levelLabel(),
                    $committee->locationLabel(),
                    $committee->localizedTenure(),
                    $committee->end_date?->toDateString() ?? '',
                    $committee->displayMemberCount(),
                    $committee->statusLabel(),
                ], escape: '');
            }
            fclose($stream);
        }, 'committees.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function printList(Request $request): View
    {
        $filters = $this->normalizeFilters($request->all());
        $committees = $this->filteredQuery($filters)
            ->with(['organization', 'committeeType', 'committeeLevel', 'division', 'district'])
            ->withCount('committeeMembers')
            ->ordered()
            ->get();

        return view('admin.committees.print', [
            'committees' => $committees,
            'pdf' => false,
            'single' => false,
        ]);
    }

    public function listPdf(Request $request, MemberPdf $pdf): Response|RedirectResponse
    {
        $filters = $this->normalizeFilters($request->all());
        $committees = $this->filteredQuery($filters)
            ->with(['organization', 'committeeType', 'committeeLevel', 'division', 'district'])
            ->withCount('committeeMembers')
            ->ordered()
            ->get();

        $html = view('admin.committees.print', [
            'committees' => $committees,
            'pdf' => true,
            'single' => false,
        ])->render();

        try {
            return response($pdf->render($html), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="committees.pdf"',
                'Cache-Control' => 'private, no-store',
            ]);
        } catch (RuntimeException) {
            return to_route('admin.committees.print', $request->query());
        }
    }

    public function printCommittee(Committee $committee): View
    {
        $committee->load(['organization', 'committeeType', 'committeeLevel', 'division', 'district', 'upazila', 'committeeMembers.designation']);

        return view('admin.committees.print', [
            'committees' => collect([$committee]),
            'pdf' => false,
            'single' => true,
        ]);
    }

    public function committeePdf(Committee $committee, MemberPdf $pdf): Response|RedirectResponse
    {
        $committee->load(['organization', 'committeeType', 'committeeLevel', 'division', 'district', 'upazila', 'committeeMembers.designation']);

        $html = view('admin.committees.print', [
            'committees' => collect([$committee]),
            'pdf' => true,
            'single' => true,
        ])->render();

        try {
            return response($pdf->render($html), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="committee-'.$committee->id.'.pdf"',
                'Cache-Control' => 'private, no-store',
            ]);
        } catch (RuntimeException) {
            return to_route('admin.committees.show.print', $committee);
        }
    }

    /** @return array<string, mixed> */
    private function normalizeFilters(array $validated): array
    {
        return [
            'search' => trim((string) ($validated['search'] ?? '')),
            'status' => (string) ($validated['status'] ?? ''),
            'committee_status' => (string) ($validated['committee_status'] ?? ''),
            'approval_status' => (string) ($validated['approval_status'] ?? ''),
            'organization_id' => $validated['organization_id'] ?? null,
            'committee_type_id' => $validated['committee_type_id'] ?? null,
            'committee_level_id' => $validated['committee_level_id'] ?? null,
            'division_id' => $validated['division_id'] ?? null,
            'district_id' => $validated['district_id'] ?? null,
            'upazila_id' => $validated['upazila_id'] ?? null,
            'year' => $validated['year'] ?? null,
        ];
    }

    private function filteredQuery(array $filters): Builder
    {
        $query = Committee::query();

        if ($filters['organization_id']) {
            $query->where('organization_id', $filters['organization_id']);
        }
        if ($filters['committee_type_id']) {
            $query->where('committee_type_id', $filters['committee_type_id']);
        }
        if ($filters['committee_level_id']) {
            $query->where('committee_level_id', $filters['committee_level_id']);
        }
        if ($filters['division_id']) {
            $query->where('division_id', $filters['division_id']);
        }
        if ($filters['district_id']) {
            $query->where('district_id', $filters['district_id']);
        }
        if ($filters['upazila_id']) {
            $query->where('upazila_id', $filters['upazila_id']);
        }
        if ($filters['committee_status'] !== '') {
            $query->withEffectiveStatus($filters['committee_status']);
        }
        if ($filters['approval_status'] !== '') {
            $query->where('approval_status', $filters['approval_status']);
        }
        if ($filters['year']) {
            $year = (int) $filters['year'];
            $query->where(function (Builder $q) use ($year): void {
                $q->whereYear('start_date', $year)
                    ->orWhereYear('end_date', $year)
                    ->orWhere('tenure_en', 'like', '%'.$year.'%');
            });
        }
        if ($filters['status'] === 'active') {
            $query->where('is_active', true);
        } elseif ($filters['status'] === 'inactive') {
            $query->where('is_active', false);
        }
        if ($filters['search'] !== '') {
            $search = $filters['search'];
            $query->where(function (Builder $q) use ($search): void {
                $q->where('name_bn', 'like', '%'.$search.'%')
                    ->orWhere('name_en', 'like', '%'.$search.'%')
                    ->orWhere('slug', 'like', '%'.$search.'%')
                    ->orWhere('tenure_bn', 'like', '%'.$search.'%')
                    ->orWhere('tenure_en', 'like', '%'.$search.'%')
                    ->orWhere('reference_no', 'like', '%'.$search.'%')
                    ->orWhereHas('organization', function (Builder $org) use ($search): void {
                        $org->where('name_bn', 'like', '%'.$search.'%')
                            ->orWhere('name_en', 'like', '%'.$search.'%')
                            ->orWhere('acronym', 'like', '%'.$search.'%');
                    });
            });
        }

        return $query;
    }

    /** @return array<string, int> */
    private function stats(): array
    {
        return [
            'total' => Committee::query()->count(),
            'current' => Committee::query()->withEffectiveStatus('current')->count(),
            'former' => Committee::query()->withEffectiveStatus('former')->count(),
            'expired' => Committee::query()->withEffectiveStatus('expired')->count(),
            'pending_approval' => Committee::query()->where('approval_status', 'pending')->count(),
        ];
    }

    /** @return array<string, mixed> */
    private function previewPayload(Committee $committee): array
    {
        return [
            'id' => $committee->id,
            'name_bn' => $committee->displayNameWithOrganization('bn'),
            'name_en' => $committee->displayNameWithOrganization('en'),
            'acronym' => $committee->organization?->acronym ?: 'SKO',
            'organization' => $committee->organizationDisplayName(),
            'type' => $committee->committeeType?->localizedName() ?? '—',
            'level' => $committee->levelLabel(),
            'location' => $committee->locationLabel(),
            'tenure' => $committee->localizedTenure(),
            'end_date' => $committee->end_date ? system_date($committee->end_date) : '—',
            'reference_no' => $committee->reference_no ?: '—',
            'members_count' => system_number($committee->displayMemberCount()).' জন',
            'status_label' => $committee->statusLabel(),
            'status_class' => $committee->statusBadgeClass(),
            'approval_label' => $committee->approvalLabel(),
            'approval_class' => $committee->approvalBadgeClass(),
            'approval_no' => $committee->approval_no ?: '—',
            'approver' => $committee->approver?->name ?: '—',
            'show_url' => route('admin.committees.show', $committee),
            'edit_url' => route('admin.committees.edit', $committee),
            'frontend_url' => ($committee->is_active && $committee->isApproved()) ? route('frontend.committee-details', $committee) : null,
            'members' => $committee->committeeMembers->take(3)->values()->map(fn (CommitteeMember $m, int $idx): array => [
                'no' => system_number($idx + 1),
                'name' => $m->displayName(),
                'designation' => $m->displayDesignation(),
                'phone' => $m->phone ?: '—',
                'photo' => $m->photoUrl(),
            ])->all(),
        ];
    }

    /** @return array<string, mixed> */
    private function buildHierarchy(Committee $committee): array
    {
        $grouped = $committee->committeeMembers
            ->groupBy(fn (CommitteeMember $m): string => $m->displayDesignation())
            ->map(fn (Collection $group, string $title): array => [
                'title' => $title,
                'count' => $group->count(),
                'category' => $group->first()?->designation?->category ?: 'executive',
            ])
            ->values();

        $top = $grouped->firstWhere('category', 'primary') ?? $grouped->first();
        $second = $grouped->filter(fn (array $item): bool => $top && $item['title'] !== $top['title'] && $item['category'] !== 'general')->take(2)->values();
        $third = $grouped->filter(fn (array $item): bool => (! $top || $item['title'] !== $top['title']) && ! $second->contains('title', $item['title']))->take(3)->values();

        return [
            'top' => $top ?: ['title' => 'সভাপতি', 'count' => 0],
            'second' => $second->all(),
            'third' => $third->all(),
        ];
    }

    private function syncInitialMembers(Committee $committee, array $rows): void
    {
        $designations = CommitteeDesignation::query()->get()->keyBy('id');
        $seenMemberIds = [];

        foreach ($rows as $index => $row) {
            $memberId = ! empty($row['member_id']) ? (int) $row['member_id'] : null;
            if (! $memberId || in_array($memberId, $seenMemberIds, true)) {
                continue;
            }
            if (! Member::withoutGlobalScope('user-access')->whereKey($memberId)->exists()) {
                continue;
            }
            $seenMemberIds[] = $memberId;

            $desigId = ! empty($row['committee_designation_id']) ? (int) $row['committee_designation_id'] : null;
            $desig = $desigId ? $designations->get($desigId) : null;

            $isExecutive = array_key_exists('is_executive', $row)
                ? filter_var($row['is_executive'], FILTER_VALIDATE_BOOLEAN)
                : ($desig ? $desig->category !== 'general' : true);

            $committee->committeeMembers()->create([
                'member_id' => $memberId,
                'committee_designation_id' => $desig?->id,
                'designation_label' => $desig?->name_bn ?: (trim((string) ($row['designation_label'] ?? '')) ?: 'সদস্য'),
                'is_executive' => $isExecutive,
                'is_top_leader' => ! empty($row['is_top_leader']),
                'status' => 'active',
                'sort_order' => $index + 1,
            ]);
        }
    }

    private function storeUploadedDocuments(Committee $committee, Request $request): void
    {
        $docUploads = $request->file('documents', []);
        $docTypes = (array) $request->input('document_types', []);
        $docTitles = (array) $request->input('document_titles', []);

        if (! is_array($docUploads)) {
            return;
        }

        foreach ($docUploads as $index => $file) {
            if (! $file) {
                continue;
            }
            $type = (string) ($docTypes[$index] ?? 'other');
            if (! array_key_exists($type, CommitteeDocument::TYPES)) {
                $type = 'other';
            }
            $title = trim((string) ($docTitles[$index] ?? '')) ?: CommitteeDocument::TYPES[$type]['bn'];
            $path = UploadHelper::upload($file, 'committees/documents');

            $committee->documents()->create([
                'title' => $title,
                'document_type' => $type,
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => (int) $file->getSize(),
                'uploaded_by' => $request->user()?->id,
            ]);
        }
    }

    private function formView(string $view, Committee $item): View
    {
        return view($view, [
            'item' => $item,
            'organizations' => $this->organizations(),
            'committeeTypes' => $this->committeeTypes(),
            'committeeLevels' => $this->committeeLevels(),
            'committeeDesignations' => $this->committeeDesignations(),
            'divisions' => $this->areas('division'),
            'districts' => $this->areas('district'),
            'upazilas' => $this->areas('upazila'),
            'metropolitans' => $this->areas('metropolitan'),
            'committeeStatuses' => Committee::STATUSES,
            'documentTypes' => CommitteeDocument::TYPES,
        ]);
    }

    private function rules(?int $ignoreId = null): array
    {
        $slugRule = Rule::unique('committees', 'slug');
        if ($ignoreId) {
            $slugRule = $slugRule->ignore($ignoreId);
        }

        return [
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
            'committee_type_id' => ['required', 'integer', 'exists:committee_types,id'],
            'committee_level_id' => ['nullable', 'integer', 'exists:committee_levels,id'],
            'division_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'district_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'upazila_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'metropolitan_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'name_bn' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', $slugRule],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'committee_status' => ['required', Rule::in(array_keys(Committee::STATUSES))],
            'approval_status' => ['nullable', Rule::in(array_keys(Committee::APPROVAL_STATUSES))],
            'approval_no' => ['nullable', 'string', 'max:120'],
            'reference_no' => ['nullable', 'string', 'max:120'],
            'description_bn' => ['nullable', 'string', 'max:20000'],
            'description_en' => ['nullable', 'string', 'max:20000'],
            'office_address' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_website' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['required', 'boolean'],
            'documents.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx,xls,xlsx', 'max:10240'],
            'members.*.member_id' => ['nullable', 'integer', 'distinct', 'exists:members,id'],
            'members.*.committee_designation_id' => ['nullable', 'integer', 'exists:committee_designations,id'],
        ];
    }

    private function prepareCommitteeData(array $data, ?int $ignoreId = null): array
    {
        unset($data['documents']);

        $divisionId = ! empty($data['division_id']) ? (int) $data['division_id'] : null;
        $districtId = ! empty($data['district_id']) ? (int) $data['district_id'] : null;

        if ($divisionId !== null) {
            $division = GeographicArea::withoutGlobalScope('user-access')
                ->where('type', 'division')
                ->find($divisionId);

            if (! $division) {
                throw ValidationException::withMessages([
                    'division_id' => ui('Selected division is invalid'),
                ]);
            }
        }

        if ($districtId !== null) {
            $district = GeographicArea::withoutGlobalScope('user-access')
                ->where('type', 'district')
                ->find($districtId);

            if (! $district) {
                throw ValidationException::withMessages([
                    'district_id' => ui('Selected district is invalid'),
                ]);
            }

            if ($divisionId !== null && (int) $district->parent_id !== $divisionId) {
                throw ValidationException::withMessages([
                    'district_id' => ui('Selected district does not belong to the chosen division'),
                ]);
            }

            $divisionId ??= (int) $district->parent_id;
        }

        $data['division_id'] = $divisionId;
        $data['district_id'] = $districtId;
        $data['upazila_id'] = ! empty($data['upazila_id']) ? (int) $data['upazila_id'] : null;
        $data['metropolitan_id'] = ! empty($data['metropolitan_id']) ? (int) $data['metropolitan_id'] : null;

        $data['slug'] = ! empty($data['slug'])
            ? Str::slug($data['slug'])
            : $this->generateUniqueSlug($data['name_en'], $data['name_bn'], $ignoreId);

        $startYear = ! empty($data['start_date']) ? substr((string) $data['start_date'], 0, 4) : '';
        $endYear = ! empty($data['end_date']) ? substr((string) $data['end_date'], 0, 4) : '';

        if ($startYear !== '' || $endYear !== '') {
            $tenureEn = $startYear !== '' && $endYear !== ''
                ? $startYear.' - '.$endYear
                : ($startYear ?: $endYear);

            $data['tenure_en'] = $tenureEn;
            $data['tenure_bn'] = strtr($tenureEn, [
                '0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪',
                '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯',
            ]);
        } else {
            $data['tenure_en'] = null;
            $data['tenure_bn'] = null;
        }

        if (
            ($data['committee_status'] ?? 'current') === 'current'
            && ! empty($data['end_date'])
            && $data['end_date'] < today()->toDateString()
        ) {
            $data['committee_status'] = 'expired';
        }

        return $data;
    }

    private function generateUniqueSlug(string $nameEn, string $nameBn, ?int $ignoreId = null): string
    {
        $base = Str::slug($nameEn) ?: Str::slug($nameBn, '-', 'bn') ?: 'committee';
        $slug = $base;
        $counter = 2;

        while (
            Committee::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function organizations(): Collection
    {
        $nameCol = app()->getLocale() === 'bn' ? 'name_bn' : 'name_en';

        return Organization::withoutGlobalScope('user-access')
            ->orderBy($nameCol)
            ->orderBy('id')
            ->get();
    }

    private function committeeTypes(): Collection
    {
        return CommitteeType::query()->ordered()->get();
    }

    private function committeeLevels(): Collection
    {
        return CommitteeLevel::query()->where('is_active', true)->ordered()->get();
    }

    private function committeeDesignations(): Collection
    {
        return CommitteeDesignation::query()->where('is_active', true)->ordered()->get();
    }

    private function areas(string $type): Collection
    {
        return GeographicArea::withoutGlobalScope('user-access')
            ->where('type', $type)
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    private function done(Request $request): RedirectResponse
    {
        if ($request->user()->can('committees.view')) {
            return to_route('admin.committees.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }
}
