<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MemberPdf;
use App\Helpers\MembershipTypes;
use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PreviewMembershipDesignRequest;
use App\Http\Requests\Admin\SaveMemberRequest;
use App\Models\CommitteeMember;
use App\Models\Designation;
use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\MembershipPayment;
use App\Models\Organization;
use App\Models\Profession;
use App\Models\User;
use App\Models\WebsiteItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;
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

    /**
     * Organization Membership List: /admin/memberships
     * One row = one membership of a member in one organization (table member_organization).
     *
     * ?tab=renewal  -> approved memberships that expire within 30 days or are already expired
     * ?tab=reports  -> number of memberships per organization and per membership type
     */
    public function memberships(Request $request): View|StreamedResponse
    {
        $filters = $this->membershipFilters($request);
        $tab = $filters['tab'] ?? 'list';

        $query = $this->membershipQuery($filters, $tab)
            ->with(['member', 'organization'])
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        // "Export CSV" button
        if (($filters['format'] ?? null) === 'csv') {
            return $this->exportMembershipsCsv($query->get());
        }

        // Numbers for the cards on top (all memberships the user is allowed to see)
        $today = now()->toDateString();
        $soon = now()->addDays(30)->toDateString();
        $totals = $this->membershipBase()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN application_status = 'approved' THEN 1 ELSE 0 END) as approved")
            ->selectRaw("SUM(CASE WHEN application_status IN ('pending', 'under-review') THEN 1 ELSE 0 END) as pending")
            ->selectRaw("SUM(CASE WHEN application_status = 'correction' THEN 1 ELSE 0 END) as correction")
            ->selectRaw("SUM(CASE WHEN application_status = 'approved' AND expires_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as expiring", [$today, $soon])
            ->selectRaw("SUM(CASE WHEN application_status = 'approved' AND expires_at < ? THEN 1 ELSE 0 END) as expired", [$today])
            ->toBase()
            ->first();

        // List / renewal tab: one page of rows. Reports tab: counts only.
        $rows = null;
        $payments = collect();
        if ($tab !== 'reports') {
            $rows = $query->paginate(pagination_per_page())->withQueryString();
            $payments = $this->paymentsFor($rows->getCollection());
        }

        $organizations = Organization::query()->orderBy('name_en')->get();

        return view('admin.members.memberships', [
            'tab' => $tab,
            'rows' => $rows,
            'payments' => $payments,
            'totals' => $totals,
            'organizations' => $organizations,
            'membershipTypes' => app(MembershipTypes::class)->all(),
            'statuses' => MembershipApplication::STATUSES,
            'byOrganization' => $tab === 'reports' ? $this->countMembershipsBy('organization_id') : collect(),
            'byType' => $tab === 'reports' ? $this->countMembershipsBy('member_type') : collect(),
            'today' => $today,
            // used by the tab bar (navigation.blade.php)
            'screens' => self::SCREENS,
            'selected' => ['id' => $rows?->first()?->member_id ?? Member::query()->value('id') ?? 0],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function membershipFilters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_id' => ['nullable', 'integer'],
            'member_type' => ['nullable', 'string', 'max:20'],
            'status' => ['nullable', Rule::in(MembershipApplication::STATUSES)],
            'tab' => ['nullable', Rule::in(['renewal', 'reports'])],
            'format' => ['nullable', Rule::in(['csv'])],
        ]);
    }

    /** Print preview of the memberships list: same filters and tab as the page, all rows, same layout as the member list print. */
    public function printMemberships(Request $request): View
    {
        return view('admin.members.print-memberships', $this->membershipReportData($request, false));
    }

    public function membershipsPdf(Request $request, MemberPdf $pdf): Response
    {
        $html = view('admin.members.print-memberships', $this->membershipReportData($request, true))->render();

        return response($pdf->render($html), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="memberships.pdf"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function membershipReportData(Request $request, bool $pdf): array
    {
        $filters = $this->membershipFilters($request);
        $tab = ($filters['tab'] ?? null) === 'renewal' ? 'renewal' : 'list';
        $memberships = $this->membershipQuery($filters, $tab)
            ->with(['member', 'organization'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return [
            'memberships' => $memberships,
            'payments' => $this->paymentsFor($memberships),
            'tab' => $tab,
            'today' => now()->toDateString(),
            'single' => false,
            'pdf' => $pdf,
            'filterSummary' => $this->membershipFilterSummary($filters),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, string>
     */
    private function membershipFilterSummary(array $filters): array
    {
        $summary = [];
        if (! empty($filters['search'])) {
            $summary['Search'] = $filters['search'];
        }
        if (! empty($filters['organization_id'])) {
            $summary['Organization'] = Organization::query()->find((int) $filters['organization_id'])?->displayName() ?? ui('Not provided');
        }
        if (! empty($filters['member_type'])) {
            $summary['Membership type'] = membership_type_name($filters['member_type']);
        }
        if (! empty($filters['status'])) {
            $summary['Status'] = ui(ucfirst(str_replace('-', ' ', $filters['status'])));
        }

        return $summary;
    }

    /** All memberships the logged-in user is allowed to see (members and organizations are scoped by access). */
    private function membershipBase(): Builder
    {
        return MembershipApplication::query()
            ->whereIn('member_id', Member::query()->select('id'))
            ->whereIn('organization_id', Organization::query()->select('id'));
    }

    /** The base query plus the search box, the dropdown filters and the selected tab. */
    private function membershipQuery(array $filters, string $tab): Builder
    {
        $query = $this->membershipBase();

        if (! empty($filters['search'])) {
            $text = $filters['search'];
            $query->whereHas('member', function (Builder $member) use ($text): void {
                $member->where(function (Builder $names) use ($text): void {
                    foreach (['name_bn', 'name_en', 'member_code', 'phone', 'email', 'nid'] as $field) {
                        $names->orWhere($field, 'like', '%'.$text.'%');
                    }
                });
            });
        }

        foreach (['organization_id', 'member_type'] as $field) {
            if (! empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        if (! empty($filters['status'])) {
            $query->where('application_status', $filters['status']);
        }

        if ($tab === 'renewal') {
            $query->where('application_status', 'approved')
                ->whereNotNull('expires_at')
                ->whereDate('expires_at', '<=', now()->addDays(30)->toDateString());
        }

        return $query;
    }

    /** Payments of the given memberships, keyed like "memberId-organizationId". */
    private function paymentsFor(Collection $memberships): Collection
    {
        if ($memberships->isEmpty()) {
            return collect();
        }

        return MembershipPayment::query()
            ->whereIn('member_id', $memberships->pluck('member_id')->unique())
            ->get()
            ->keyBy(fn (MembershipPayment $payment): string => $payment->member_id.'-'.$payment->organization_id);
    }

    /** Number of memberships grouped by one column (organization_id or member_type). */
    private function countMembershipsBy(string $column): Collection
    {
        return $this->membershipBase()
            ->select($column)
            ->selectRaw('COUNT(*) as total')
            ->groupBy($column)
            ->orderByDesc('total')
            ->pluck('total', $column);
    }

    private function exportMembershipsCsv(Collection $memberships): StreamedResponse
    {
        $payments = $this->paymentsFor($memberships);

        return response()->streamDownload(function () use ($memberships, $payments): void {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['member_code', 'name_bn', 'name_en', 'organization', 'membership_type', 'status', 'starts_at', 'expires_at', 'payment_status', 'amount'], escape: '');
            foreach ($memberships as $membership) {
                $payment = $payments->get($membership->member_id.'-'.$membership->organization_id);
                fputcsv($file, [
                    $membership->member?->member_code,
                    $membership->member?->name_bn,
                    $membership->member?->name_en,
                    $membership->organization?->displayName(),
                    $membership->member_type,
                    $membership->application_status,
                    $membership->starts_at?->toDateString(),
                    $membership->expires_at?->toDateString(),
                    $payment?->payment_status,
                    $payment?->amount,
                ], escape: '');
            }
            fclose($file);
        }, 'memberships.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Membership Status & Expiry Management: /admin/membership-status
     *
     * Lists approved memberships (and memberships of suspended / canceled members) with a status that is
     * worked out from the expiry date and the member status. See MembershipApplication::membershipStatus().
     *
     * ?tab=expired|renewal|suspended|canceled  -> only that status
     * ?tab=history                             -> status change log (taken from review_history)
     * ?selected=ID                             -> the membership shown in the right-hand panel
     */
    public function membershipStatus(Request $request): View|StreamedResponse
    {
        $filters = $this->membershipStatusFilters($request);
        $tab = $filters['tab'] ?? 'overview';

        // "Status change log" tab
        if ($tab === 'history') {
            return view('admin.members.membership-status', $this->membershipStatusPageData($filters, $tab) + [
                'log' => $this->membershipStatusLog($filters),
                'rows' => null,
                'selected' => null,
            ]);
        }

        $query = $this->membershipStatusQuery($filters, $tab)
            ->with(['member', 'organization'])
            ->orderByRaw('expires_at IS NULL, expires_at ASC')
            ->orderByDesc('id');

        // "Export CSV" button
        if (($filters['format'] ?? null) === 'csv') {
            return $this->exportMembershipStatusCsv($query->get());
        }

        $rows = $query->paginate(pagination_per_page())->withQueryString();

        // The membership in the right-hand panel: ?selected=ID, otherwise the first row of the page
        $selected = null;
        if (! empty($filters['selected'])) {
            $selected = $this->membershipStatusPopulation()->with(['member', 'organization'])->find($filters['selected']);
        }
        $selected ??= $rows->first();

        return view('admin.members.membership-status', $this->membershipStatusPageData($filters, $tab) + [
            'rows' => $rows,
            'selected' => $selected,
            'log' => null,
        ]);
    }

    /** Renew / Suspend / Reactivate / Cancel buttons in the right-hand panel. */
    public function updateMembershipStatus(Request $request, int $membership): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['renew', 'suspend', 'reactivate', 'cancel'])],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);
        $action = $data['action'];
        $user = $request->user();

        // Renewing changes the membership dates (same right as approving). The others change the member status.
        abort_unless($user->can($action === 'renew' ? 'membership-applications.decide' : 'persons.edit'), 403);

        $record = $this->membershipBase()->with('member')->findOrFail($membership);
        $member = $record->member;
        $before = $record->membershipStatus() ?? $record->application_status;

        if ($action === 'renew') {
            if ($record->application_status !== 'approved') {
                return back()->withErrors(['status' => ui('Only approved memberships can be renewed')]);
            }
            if ($record->member_type === 'life') {
                return back()->withErrors(['status' => ui('Lifetime memberships do not need renewal')]);
            }
            if ($member->status === 'cancelled') {
                return back()->withErrors(['status' => ui('A canceled membership cannot be renewed')]);
            }
        }
        if ($action === 'suspend' && in_array($member->status, ['suspended', 'cancelled'], true)) {
            return back()->withErrors(['status' => ui('This member is already suspended or canceled')]);
        }
        if ($action === 'reactivate' && ! in_array($member->status, ['suspended', 'cancelled'], true)) {
            return back()->withErrors(['status' => ui('Only suspended or canceled members can be reactivated')]);
        }
        if ($action === 'cancel' && $member->status === 'cancelled') {
            return back()->withErrors(['status' => ui('This membership is already canceled')]);
        }

        DB::transaction(function () use ($record, $member, $action, $data, $user, $before): void {
            if ($action === 'renew') {
                // Count from the old expiry date if it is still in the future, otherwise from today
                $from = $record->expires_at && $record->expires_at->gt(today()) ? $record->expires_at->copy() : today();
                $record->starts_at ??= today();
                $record->expires_at = $from->addYears(MembershipApplication::RENEWAL_YEARS);
            } else {
                $member->update(['status' => ['suspend' => 'suspended', 'reactivate' => 'active', 'cancel' => 'cancelled'][$action]]);
            }

            // The status change log is kept in review_history, next to the approval steps
            $history = $record->review_history ?? [];
            $history[] = [
                'from' => $before,
                'status' => ['renew' => 'renewed', 'suspend' => 'suspended', 'reactivate' => 'reactivated', 'cancel' => 'canceled'][$action],
                'reviewer_id' => $user->id,
                'reviewer' => $user->name,
                'remarks' => $data['remarks'] ?? null,
                'at' => now()->toIso8601String(),
            ];
            $record->review_history = $history;
            $record->save();
        });

        $message = [
            'renew' => 'Membership renewed',
            'suspend' => 'Member suspended',
            'reactivate' => 'Member reactivated',
            'cancel' => 'Membership canceled',
        ][$action];

        return back()->with('success', ui($message));
    }

    private function membershipStatusFilters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_id' => ['nullable', 'integer'],
            'member_type' => ['nullable', 'string', 'max:20'],
            'status' => ['nullable', Rule::in(['active', 'expired', 'renewal', 'suspended', 'canceled'])],
            'tab' => ['nullable', Rule::in(['expired', 'renewal', 'suspended', 'canceled', 'history'])],
            'selected' => ['nullable', 'integer'],
            'format' => ['nullable', Rule::in(['csv'])],
        ]);
    }

    /** Everything the page needs besides the rows: cards, dropdown options, tab. */
    private function membershipStatusPageData(array $filters, string $tab): array
    {
        $counts = ['total' => $this->membershipStatusPopulation()->count()];
        foreach (['active', 'expired', 'renewal', 'suspended', 'canceled'] as $status) {
            $counts[$status] = $this->applyMembershipStatus($this->membershipStatusPopulation(), $status)->count();
        }

        return [
            'tab' => $tab,
            'counts' => $counts,
            'organizations' => Organization::query()->orderBy('name_en')->get(),
            'membershipTypes' => app(MembershipTypes::class)->all(),
            'statuses' => ['active', 'expired', 'renewal', 'suspended', 'canceled'],
            // used by the page frame (navigation.blade.php)
            'screens' => self::SCREENS,
        ];
    }

    /** Memberships that have a status: approved ones, plus the memberships of suspended / canceled members. */
    private function membershipStatusPopulation(): Builder
    {
        return $this->membershipBase()->where(function (Builder $query): void {
            $query->where('application_status', 'approved')
                ->orWhereIn('member_id', $this->membersWithStatus(['suspended', 'cancelled']));
        });
    }

    /** ids of members with one of the given statuses (as a sub query). */
    private function membersWithStatus(array|string $statuses): Builder
    {
        return Member::query()->whereIn('status', (array) $statuses)->select('id');
    }

    /** Same rules as MembershipApplication::membershipStatus(), written as a database query. */
    private function applyMembershipStatus(Builder $query, string $status): Builder
    {
        $today = now()->toDateString();
        $soon = now()->addDays(MembershipApplication::RENEWAL_DAYS)->toDateString();

        return match ($status) {
            'canceled' => $query->whereIn('member_id', $this->membersWithStatus('cancelled')),
            'suspended' => $query->whereIn('member_id', $this->membersWithStatus('suspended')),
            'expired' => $query->where('application_status', 'approved')
                ->whereNotNull('expires_at')->whereDate('expires_at', '<', $today)
                ->whereNotIn('member_id', $this->membersWithStatus(['suspended', 'cancelled'])),
            'renewal' => $query->where('application_status', 'approved')
                ->whereNotNull('expires_at')->whereDate('expires_at', '>=', $today)->whereDate('expires_at', '<=', $soon)
                ->whereNotIn('member_id', $this->membersWithStatus(['suspended', 'cancelled'])),
            'active' => $query->where('application_status', 'approved')
                ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhereDate('expires_at', '>', $soon))
                ->whereNotIn('member_id', $this->membersWithStatus(['suspended', 'cancelled'])),
        };
    }

    /** Population + search box + dropdowns + the status of the selected tab. */
    private function membershipStatusQuery(array $filters, string $tab): Builder
    {
        $query = $this->membershipStatusPopulation();

        if (! empty($filters['search'])) {
            $text = $filters['search'];
            $query->whereHas('member', function (Builder $member) use ($text): void {
                $member->where(function (Builder $names) use ($text): void {
                    foreach (['name_bn', 'name_en', 'member_code', 'phone', 'email', 'nid'] as $field) {
                        $names->orWhere($field, 'like', '%'.$text.'%');
                    }
                });
            });
        }

        foreach (['organization_id', 'member_type'] as $field) {
            if (! empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        // A tab (Expired, Renewal due...) wins over the Status dropdown
        $status = in_array($tab, ['expired', 'renewal', 'suspended', 'canceled'], true) ? $tab : ($filters['status'] ?? null);
        if ($status) {
            $this->applyMembershipStatus($query, $status);
        }

        return $query;
    }

    /** Status change log: every step saved in review_history, newest first. */
    private function membershipStatusLog(array $filters): LengthAwarePaginator
    {
        $memberships = $this->membershipStatusQuery($filters, 'history')
            ->whereNotNull('review_history')
            ->with(['member', 'organization'])
            ->latest('updated_at')
            ->limit(300)
            ->get();

        $events = $memberships->flatMap(fn (MembershipApplication $membership) => collect($membership->review_history ?? [])
            ->map(fn (array $event) => $event + ['membership' => $membership]))
            ->sortByDesc(fn (array $event) => $event['at'] ?? '')
            ->values();

        $perPage = pagination_per_page();
        $page = LengthAwarePaginator::resolveCurrentPage();

        return new LengthAwarePaginator($events->forPage($page, $perPage), $events->count(), $perPage, $page, [
            'path' => request()->url(),
            'query' => request()->query(),
        ]);
    }

    private function exportMembershipStatusCsv(Collection $memberships): StreamedResponse
    {
        return response()->streamDownload(function () use ($memberships): void {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['member_code', 'name_bn', 'name_en', 'organization', 'membership_type', 'starts_at', 'expires_at', 'days_left', 'membership_status'], escape: '');
            foreach ($memberships as $membership) {
                fputcsv($file, [
                    $membership->member?->member_code,
                    $membership->member?->name_bn,
                    $membership->member?->name_en,
                    $membership->organization?->displayName(),
                    $membership->member_type,
                    $membership->starts_at?->toDateString(),
                    $membership->expires_at?->toDateString(),
                    $membership->daysLeft(),
                    $membership->membershipStatus(),
                ], escape: '');
            }
            fclose($file);
        }, 'membership-status.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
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
                // Membership section form-e na thakle existing membership change korbo na
                $updateMemberships = $request->has('memberships_present');
                $memberships = collect($request->validated('memberships', []))->values();
                $primary = $memberships->first();
                $member->fill($request->safe()->only(Member::FORM_FIELDS));
                if ($updateMemberships) {
                    $member->organization_id = $primary['organization_id'] ?? null;
                    $member->member_type = $primary['member_type'] ?? null;
                }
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
                if ($updateMemberships) {
                    $existingOrganizationIds = $member->organizations()->pluck('organizations.id')->all();
                    $member->organizations()->sync($memberships->mapWithKeys(fn (array $row): array => [$row['organization_id'] => [
                        'member_type' => $row['member_type'] ?? null,
                        ...($creating || ! in_array((int) $row['organization_id'], $existingOrganizationIds, true) ? ['application_status' => MembershipApplication::initialStatus()] : []),
                    ]])->all());
                }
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

    /**
     * "Add organization" button on the person profile (Organization memberships panel).
     * Creates one more application for the member; it is not approved or paid yet.
     */
    /** The status box on the member page: /admin/member/{person} */
    public function updateStatus(Request $request, int $member): RedirectResponse
    {
        $record = Member::query()->findOrFail($member);
        $data = $request->validate(['status' => ['required', Rule::in(Member::STATUSES)]]);
        $record->update($data);

        return to_route('admin.member.show', $record->id)->with('success', 'সদস্যের অবস্থা হালনাগাদ হয়েছে।');
    }

    /** One or many members from the list page: /admin/members */
    public function bulkStatus(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'member_ids' => ['required', 'array', 'max:500'],
            'member_ids.*' => ['integer', 'distinct'],
            'status' => ['required', Rule::in(Member::STATUSES)],
        ]);

        // The user-access scope of Member drops ids the user may not see
        $members = Member::query()->whereIn('id', $data['member_ids'])->get();
        DB::transaction(fn () => $members->each(fn (Member $member) => $member->update(['status' => $data['status']])));

        return back()->with('success', system_number($members->count()).' জন সদস্যের অবস্থা হালনাগাদ হয়েছে।');
    }

    public function addOrganization(Request $request, int $person): RedirectResponse
    {
        $member = Member::query()->findOrFail($person);
        $data = $request->validate([
            'organization_id' => ['required', 'integer', Rule::in(Organization::query()->where('status', 'active')->pluck('id')->all())],
            'member_type' => ['required', Rule::in(app(MembershipTypes::class)->all()->pluck('code')->all())],
        ]);

        $alreadyMember = MembershipApplication::query()->where('member_id', $member->id)->where('organization_id', $data['organization_id'])->exists();
        if ($alreadyMember) {
            return back()->withErrors(['organization_id' => ui('This member already belongs to this organization')]);
        }

        DB::transaction(function () use ($member, $data, $request): void {
            $member->organizations()->attach($data['organization_id'], [
                'member_type' => $data['member_type'],
                'application_status' => MembershipApplication::initialStatus(),
            ]);
            $member->syncApplicationStatus();

            // The membership fee of System Settings is waiting to be paid for this organization
            MembershipPayment::query()->firstOrCreate(
                ['member_id' => $member->id, 'organization_id' => (int) $data['organization_id']],
                [
                    'member_type' => $data['member_type'],
                    'amount' => MembershipPayment::defaultFee(),
                    'created_by' => $request->user()->id,
                ],
            );
        });

        return back()->with('success', ui('Organization membership added'));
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

    /**
     * Person profile page: /admin/member/{id}
     *
     * Steps (same idea as a simple "all_doctors" method):
     *   1. check permission
     *   2. find the member
     *   3. load the related data (applications, payments, history)
     *   4. send everything to the view
     */
    public function personProfile(Request $request, $id): View|StreamedResponse
    {
        // Permission
        abort_unless($request->user()?->can('persons.view') || $request->user()?->can('members.view'), 403);

        return $this->profilePage($request, $id, 'admin.members.person-profile');
    }

    /**
     * Member Details & History: /admin/memberships/{person}/details
     * Shows the same real member data as the person profile (permission memberships.view is checked in the route).
     */
    public function membershipDetails(Request $request, $id): View|StreamedResponse
    {
        return $this->profilePage($request, $id, 'admin.members.membership-details', true);
    }

    /**
     * Member Document Management: /admin/memberships/{person}/documents
     * Shows the files saved with the member (profile photo and NID softcopy, uploaded on the
     * member create / edit form). There is no separate documents table.
     */
    public function documents(Request $request, $id): View|StreamedResponse
    {
        return $this->profilePage($request, $id, 'admin.members.documents', true);
    }

    /**
     * Member Search & Verification: /admin/member-verification
     * The filters (organization, membership type, status) narrow the member list of the select2 box.
     * After a member is selected and "Search" is pressed (?member=ID) the real data of that member is shown.
     */
    public function verification(Request $request): View
    {
        $filters = $request->validate([
            'member' => ['nullable', 'integer', 'min:1'],
            'organization_id' => ['nullable', 'integer'],
            'member_type' => ['nullable', 'string', 'max:20'],
            'status' => ['nullable', Rule::in(MembershipApplication::STATUSES)],
        ]);

        $member = null;
        $profile = [];
        if (! empty($filters['member'])) {
            $member = Member::with($this->profileRelations())->findOrFail($filters['member']);
            $profile = $this->profileData($member);
            $profile['verificationChecks'] = $this->verificationChecks($member, $profile['applications'], $profile['documents']);
        }

        return view('admin.members.verification', [
            'filters' => $filters,
            'member' => $member,
            'organizationOptions' => Organization::query()->where('status', 'active')->orderBy('name_en')->get(),
            'typeOptions' => app(MembershipTypes::class)->all(),
            'statusOptions' => MembershipApplication::STATUSES,
            'selectedMemberText' => $member ? $this->memberOptionText($member) : null,
            ...$profile,
        ]);
    }

    /** Options of the member select2 box (?q=text&page=1 plus the three filters). */
    public function verificationMembers(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'organization_id' => ['nullable', 'integer'],
            'member_type' => ['nullable', 'string', 'max:20'],
            'status' => ['nullable', Rule::in(MembershipApplication::STATUSES)],
        ]);

        $query = Member::query()->orderBy('name_en')->orderBy('id');

        if (! empty($filters['organization_id']) || ! empty($filters['member_type']) || ! empty($filters['status'])) {
            $query->whereIn('id', $this->membershipQuery($filters, 'list')->select('member_id'));
        }

        if (! empty($filters['q'])) {
            $text = $filters['q'];
            $query->where(function (Builder $names) use ($text): void {
                foreach (['name_bn', 'name_en', 'member_code', 'phone', 'email', 'nid'] as $field) {
                    $names->orWhere($field, 'like', '%'.$text.'%');
                }
            });
        }

        $members = $query->paginate(20, ['id', 'name_bn', 'name_en', 'member_code', 'phone']);

        return response()->json([
            'results' => $members->getCollection()->map(fn (Member $member): array => [
                'id' => $member->id,
                'text' => $this->memberOptionText($member),
            ])->values(),
            'pagination' => ['more' => $members->hasMorePages()],
        ]);
    }

    /** "Name (Bangla) / Name (English) · Member code · Phone" for the select2 box. */
    private function memberOptionText(Member $member): string
    {
        $name = $member->name_bn.($member->name_en ? ' / '.$member->name_en : '');

        return trim($name.' · '.$member->member_code.($member->phone ? ' · '.$member->phone : ''), ' ·');
    }

    /**
     * The "Verification summary" list: each check is either passed or not.
     *
     * @param  Collection<int, MembershipApplication>  $applications
     * @param  array<string, array{label: string, path: ?string, icon: string}>  $documents
     * @return list<array{label: string, ok: bool}>
     */
    private function verificationChecks(Member $member, Collection $applications, array $documents): array
    {
        $hasValidMembership = $applications->contains(
            fn (MembershipApplication $application): bool => $application->application_status === 'approved'
                && (! $application->expires_at || ! $application->expires_at->isPast())
        );

        return [
            ['label' => 'Central profile', 'ok' => filled($member->name_bn) && filled($member->name_en) && filled($member->phone)],
            ['label' => 'National ID', 'ok' => filled($member->nid)],
            ['label' => 'Uploaded documents', 'ok' => collect($documents)->every(fn (array $document): bool => filled($document['path']))],
            ['label' => 'Membership validity', 'ok' => $hasValidMembership],
            ['label' => 'Organization information', 'ok' => $applications->isNotEmpty()],
        ];
    }

    /** Loads the member and sends the profile data to the given view. */
    private function profilePage(Request $request, $id, string $view, bool $withDetails = false): View|StreamedResponse
    {
        // The query string may only contain these values: ?tab=...&document=...&format=csv
        $request->validate([
            'tab' => ['nullable', Rule::in(['overview', 'personal', 'memberships', 'education', 'committee', 'documents', 'history'])],
            'document' => ['nullable', Rule::in(['photo', 'nid'])],
            'format' => ['nullable', Rule::in(['csv'])],
        ]);

        // 1) The member (404 page if the id does not exist)
        $member = Member::with($this->profileRelations())->findOrFail($id);

        // "Export CSV" button
        if ($request->query('format') === 'csv') {
            return $this->exportMemberCsv($member);
        }

        // 2) Related data (the same data is used by the print page and the PDF)
        $profile = $this->profileData($member);

        // Extra values only the Member Details & History page needs
        $details = $withDetails ? $this->detailsData($profile) : [];

        // Documents tab: which file is shown in the preview (default: NID, then photo)
        $documents = $profile['documents'];
        $selectedDocKey = $request->query('document');
        if (! isset($documents[$selectedDocKey]) || ! $documents[$selectedDocKey]['path']) {
            $selectedDocKey = $member->nid_softcopy_path ? 'nid' : ($member->photo_path ? 'photo' : null);
        }

        // 3) Send everything to the view
        return view($view, [
            'member' => $member,
            'tab' => $request->query('tab') ?: 'overview',
            ...$profile,
            ...$details,
            'selectedDocKey' => $selectedDocKey,
            'selectedDocPath' => $selectedDocKey ? $documents[$selectedDocKey]['path'] : null,
        ]);
    }

    /**
     * Everything the person profile page shows, so the page, the print view and the PDF stay the same.
     *
     * @return array<string, mixed>
     */
    private function profileData(Member $member): array
    {
        // One application per organization the member applied to
        $applications = MembershipApplication::with([
            'organization' => fn (Relation $query) => $query->withoutGlobalScope('user-access'),
            'reviewer',
        ])->where('member_id', $member->id)->orderBy('id')->get();

        // Payments, keyed by organization id so the view can do $payments->get($organizationId)
        $payments = MembershipPayment::where('member_id', $member->id)->get()->keyBy('organization_id');

        // Values for the top card
        $primaryApplication = $applications->firstWhere('application_status', 'approved') ?? $applications->first();
        $primaryMemberType = $primaryApplication?->member_type ?? $member->member_type;

        $validityText = ui('Not provided');
        if ($primaryApplication?->starts_at || $primaryApplication?->expires_at) {
            $from = $primaryApplication->starts_at ? system_date($primaryApplication->starts_at) : '—';
            $to = $primaryApplication->expires_at ? system_date($primaryApplication->expires_at) : '—';
            $validityText = $from.' – '.$to;
        }

        // Every committee this member belongs to
        $committeeMemberships = CommitteeMember::with([
            'committee' => fn (Relation $query) => $query->withoutGlobalScope('user-access'),
            'committee.organization',
            'designation',
        ])->where('member_id', $member->id)->orderBy('id')->get();

        return [
            'committeeMemberships' => $committeeMemberships,
            'applications' => $applications,
            'payments' => $payments,
            'availableOrganizations' => Organization::query()->where('status', 'active')->whereNotIn('id', $applications->pluck('organization_id'))->orderBy('name_en')->get(),
            'membershipTypes' => app(MembershipTypes::class)->all(),
            'activityEvents' => $this->activityEvents($member, $applications),
            'primaryMemberType' => $primaryMemberType,
            'validityText' => $validityText,
            'approvedCount' => $applications->where('application_status', 'approved')->count(),
            'documentCount' => ($member->photo_path ? 1 : 0) + ($member->nid_softcopy_path ? 1 : 0),
            'presentAddress' => $this->presentAddress($member),
            'permanentAddress' => $this->permanentAddress($member),
            'personalFacts' => $this->personalFacts($member),
            'documents' => $this->profileDocuments($member),
        ];
    }

    /**
     * Extra values for the Member Details & History page: top card, payment summary, application history, documents.
     *
     * @param  array<string, mixed>  $profile  the array from profileData()
     * @return array<string, mixed>
     */
    private function detailsData(array $profile): array
    {
        $applications = $profile['applications'];
        $payments = $profile['payments'];

        // Payment summary (one payment row per organization)
        $totalFee = $payments->sum(fn (MembershipPayment $payment): float => $payment->payableAmount());
        $totalPaid = $payments->where('payment_status', 'verified')->sum(fn (MembershipPayment $payment): float => $payment->payableAmount());

        // Membership period, for example "2026 – Present"
        $firstStart = $applications->filter(fn ($application) => $application->starts_at)->sortBy('starts_at')->first()?->starts_at;
        $lastExpiry = $applications->filter(fn ($application) => $application->expires_at)->sortByDesc('expires_at')->first()?->expires_at;
        $periodText = ui('Not provided');
        if ($firstStart) {
            $periodEnd = $lastExpiry && $lastExpiry->isPast() ? system_year($lastExpiry->year) : ui('Present');
            $periodText = system_year($firstStart->year).' – '.$periodEnd;
        }

        // Application & approval history: submitted -> payment verified -> every review step
        $applicationEvents = collect();
        foreach ($applications as $application) {
            $organizationName = $application->organization?->displayName() ?? ui('Organization');

            if ($application->created_at) {
                $applicationEvents->push([
                    'title' => ui('Application submitted').' ('.$organizationName.')',
                    'at' => $application->created_at,
                    'icon' => 'fa-check',
                ]);
            }

            $payment = $payments->get($application->organization_id);
            if ($payment?->payment_status === 'verified') {
                $applicationEvents->push([
                    'title' => ui('Payment verified').' ('.$organizationName.')',
                    'at' => $payment->reviewed_at ?? $payment->date ?? $payment->updated_at,
                    'icon' => 'fa-check',
                ]);
            }

            $history = is_array($application->review_history) ? $application->review_history : [];
            if ($history !== []) {
                foreach ($history as $step) {
                    $status = (string) ($step['status'] ?? 'pending');
                    $applicationEvents->push([
                        'title' => ui(ucfirst(str_replace('-', ' ', $status))).' ('.$organizationName.')',
                        'at' => isset($step['at']) ? Carbon::parse($step['at']) : ($application->reviewed_at ?? $application->updated_at),
                        'icon' => $status === 'rejected' ? 'fa-xmark' : 'fa-check',
                    ]);
                }
            } elseif ($application->reviewed_at) {
                // Old applications without a saved history: show the last review only
                $applicationEvents->push([
                    'title' => ui(ucfirst(str_replace('-', ' ', $application->application_status))).' ('.$organizationName.')',
                    'at' => $application->reviewed_at,
                    'icon' => $application->application_status === 'rejected' ? 'fa-xmark' : 'fa-check',
                ]);
            }
        }

        // Uploaded files with type and size, for the Documents panel
        $documentRows = collect($profile['documents'])
            ->filter(fn (array $document) => $document['path'])
            ->map(function (array $document, string $key): array {
                $file = public_path($document['path']);
                $document['key'] = $key;
                $document['type'] = strtoupper(pathinfo($document['path'], PATHINFO_EXTENSION));
                $document['size'] = is_file($file) ? Number::fileSize(filesize($file), 1) : null;
                $document['uploaded_at'] = is_file($file) ? Carbon::createFromTimestamp(filemtime($file)) : null;

                return $document;
            })
            ->values();

        return [
            'primaryApplication' => $applications->firstWhere('application_status', 'approved') ?? $applications->first(),
            'totalFee' => $totalFee,
            'totalPaid' => $totalPaid,
            'totalDue' => max(0, $totalFee - $totalPaid),
            'periodText' => $periodText,
            'applicationEvents' => $applicationEvents->sortBy('at')->values(),
            'documentRows' => $documentRows,
        ];
    }

    /** Relations loaded with the member. Locations ignore the "user-access" scope so every address is shown. */
    private function profileRelations(): array
    {
        $relations = ['profession', 'designation', 'organizations'];

        foreach (['organization', 'division', 'district', 'upazila', 'metropolitan', 'permanentDivision', 'permanentDistrict', 'permanentUpazila', 'permanentMetropolitan'] as $name) {
            $relations[$name] = fn (Relation $query) => $query->getQuery()->withoutGlobalScope('user-access');
        }

        return $relations;
    }

    /** Download one member as a CSV file. */
    private function exportMemberCsv(Member $member): StreamedResponse
    {
        return response()->streamDownload(function () use ($member): void {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['member_code', 'name_bn', 'name_en', 'email', 'phone', 'organization', 'status'], escape: '');
            fputcsv($file, [$member->member_code, $member->name_bn, $member->name_en, $member->email, $member->phone, $member->organizationNames(), $member->status], escape: '');
            fclose($file);
        }, $member->member_code.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** "Village, Post office, Upazila, ..." or the full address text if the member typed one. */
    private function presentAddress(Member $member): ?string
    {
        $parts = array_filter([
            $member->present_village,
            $member->present_post_office,
            $member->upazila?->displayName(),
            $member->metropolitan?->displayName(),
            $member->district?->displayName(),
            $member->division?->displayName(),
        ]);

        return $member->address ?: ($parts ? implode(', ', $parts) : null);
    }

    private function permanentAddress(Member $member): ?string
    {
        $parts = array_filter([
            $member->permanent_village,
            $member->permanent_post_office,
            $member->permanentUpazila?->displayName(),
            $member->permanentMetropolitan?->displayName(),
            $member->permanentDistrict?->displayName(),
            $member->permanentDivision?->displayName(),
        ]);

        return $member->permanent_address ?: ($parts ? implode(', ', $parts) : null);
    }

    /** Label => value list shown in the "Personal information" box. */
    private function personalFacts(Member $member): array
    {
        return [
            'Member code' => $member->member_code,
            'Name (Bangla)' => $member->name_bn,
            'Name (English)' => $member->name_en,
            'Father name' => $member->father_name,
            'Mother name' => $member->mother_name,
            'Birth date' => $member->birth_date ? system_date($member->birth_date) : null,
            'Gender' => $member->gender ? ui(ucfirst($member->gender)) : null,
            'Blood group' => $member->blood_group,
            'National ID' => $member->nid,
            'Phone' => $member->phone,
            'WhatsApp number' => $member->whatsapp,
            'Email' => $member->email,
            'Division' => $member->division?->displayName(),
            'District' => $member->district?->displayName(),
            'Upazila' => $member->upazila?->displayName(),
            'Metropolitan' => $member->metropolitan?->displayName(),
            'Present address' => $this->presentAddress($member),
            'Permanent address' => $this->permanentAddress($member),
            'Registration date' => $member->created_at ? system_datetime($member->created_at) : null,
        ];
    }

    /** The two uploaded files of a member (NID softcopy and profile photo). */
    private function profileDocuments(Member $member): array
    {
        $nidIsPdf = $member->nid_softcopy_path
            && strtolower(pathinfo($member->nid_softcopy_path, PATHINFO_EXTENSION)) === 'pdf';

        return [
            'nid' => [
                'label' => 'NID softcopy',
                'path' => $member->nid_softcopy_path,
                'icon' => $nidIsPdf ? 'fa-file-pdf' : 'fa-file-image',
            ],
            'photo' => [
                'label' => 'Profile photo',
                'path' => $member->photo_path,
                'icon' => 'fa-file-image',
            ],
        ];
    }

    /** Everything that happened to this member, oldest first (used by the "Activity history" timeline). */
    private function activityEvents(Member $member, Collection $applications): Collection
    {
        $events = collect();

        if ($member->created_at) {
            $events->push([
                'title' => ui('Member registered'),
                'subtitle' => $member->member_code,
                'remarks' => null,
                'at' => $member->created_at,
                'icon' => 'fa-user-plus',
            ]);
        }

        if ($member->declaration_accepted_at) {
            $events->push([
                'title' => ui('Declaration accepted'),
                'subtitle' => $member->displayName(),
                'remarks' => null,
                'at' => $member->declaration_accepted_at,
                'icon' => 'fa-file-signature',
            ]);
        }

        foreach ($applications as $application) {
            $organizationName = $application->organization?->displayName() ?? ui('Organization');

            if ($application->created_at) {
                $events->push([
                    'title' => ui('Application submitted').' ('.$organizationName.')',
                    'subtitle' => $application->code(),
                    'remarks' => null,
                    'at' => $application->created_at,
                    'icon' => 'fa-file-lines',
                ]);
            }

            $history = is_array($application->review_history) ? $application->review_history : [];

            if ($history !== []) {
                // One event for every review step saved on the application
                foreach ($history as $step) {
                    $status = (string) ($step['status'] ?? 'pending');
                    $events->push([
                        'title' => ui(ucfirst(str_replace('-', ' ', $status))).' ('.$organizationName.')',
                        'subtitle' => (string) ($step['reviewer'] ?? ui('Central administration')),
                        'remarks' => $step['remarks'] ?? null,
                        'at' => $step['at'] ?? $application->reviewed_at ?? $application->updated_at,
                        'icon' => $status === 'rejected' ? 'fa-circle-xmark' : 'fa-user-check',
                    ]);
                }
            } elseif ($application->reviewed_at) {
                // Old applications without a saved history: show the last review only
                $events->push([
                    'title' => ui(ucfirst(str_replace('-', ' ', $application->application_status))).' ('.$organizationName.')',
                    'subtitle' => $application->reviewer?->name ?? ui('Central administration'),
                    'remarks' => $application->review_note,
                    'at' => $application->reviewed_at,
                    'icon' => $application->application_status === 'rejected' ? 'fa-circle-xmark' : 'fa-user-check',
                ]);
            }
        }

        return $events->sortBy('at')->values();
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
        $member->load($this->profileRelations());

        return view('admin.members.print', ['members' => collect([$member]), 'single' => true, 'profile' => $this->profileData($member)]);
    }

    public function printIdCard(Member $member): View
    {
        $member->load($this->profileRelations());

        $applications = MembershipApplication::query()
            ->where('member_id', $member->id)
            ->with(['organization' => fn (Relation $query) => $query->getQuery()->withoutGlobalScope('user-access')])
            ->orderByRaw("CASE WHEN application_status = 'approved' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->get();
        $activeApplication = $applications->firstWhere('application_status', 'approved') ?? $applications->first();
        $activeOrganization = $activeApplication?->organization ?? $member->organization;
        $chairmanProfile = WebsiteItem::query()
            ->where('type', 'chairman')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->first(fn (WebsiteItem $item): bool => ($item->settings['group'] ?? null) === 'profile');
        $secretaryProfile = WebsiteItem::query()
            ->where('type', 'leader')
            ->where('is_active', true)
            ->where(function (Builder $query): void {
                $query->where('subtitle_bn', 'like', '%মহাসচিব%')
                    ->orWhere('subtitle_en', 'like', '%Secretary%');
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        return view('member.id-card', compact(
            'member',
            'applications',
            'activeApplication',
            'activeOrganization',
            'chairmanProfile',
            'secretaryProfile'
        ) + ['adminPrint' => true]);
    }

    public function listPdf(Request $request, MemberPdf $pdf): Response
    {
        return $this->pdfResponse($pdf, $this->memberQuery($request)->latest('id')->get(), false, 'members.pdf');
    }

    public function memberPdf(Member $member, MemberPdf $pdf): Response
    {
        $member->load($this->profileRelations());

        return $this->pdfResponse($pdf, collect([$member]), true, $member->member_code.'.pdf');
    }

    private function pdfResponse(MemberPdf $pdf, Collection $members, bool $single, string $filename): Response
    {
        return response($pdf->render(view('admin.members.print', ['members' => $members, 'single' => $single, 'pdf' => true, 'filterSummary' => $single ? [] : $this->printFilters(), 'profile' => $single ? $this->profileData($members->first()) : null])->render()), 200, [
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
