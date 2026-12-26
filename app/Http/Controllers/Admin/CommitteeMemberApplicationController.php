<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CommitteeApproval;
use App\Helpers\UserAccess;
use App\Http\Controllers\Controller;
use App\Models\Committee;
use App\Models\CommitteeDesignation;
use App\Models\CommitteeLevel;
use App\Models\CommitteeMember;
use App\Models\CommitteeMemberApplication;
use App\Models\Member;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CommitteeMemberApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'committee_id' => ['nullable', 'integer', 'exists:committees,id'],
            'approval_status' => ['nullable', Rule::in(array_keys(CommitteeMemberApplication::APPROVAL_STATUSES))],
            'payment_status' => ['nullable', Rule::in(array_keys(CommitteeMemberApplication::PAYMENT_STATUSES))],
        ]);

        $filters = [
            'search' => trim((string) ($validated['search'] ?? '')),
            'organization_id' => $validated['organization_id'] ?? null,
            'committee_id' => $validated['committee_id'] ?? null,
            'approval_status' => (string) ($validated['approval_status'] ?? ''),
            'payment_status' => (string) ($validated['payment_status'] ?? ''),
        ];

        $allowed = CommitteeApproval::viewableIds($request->user());
        $permitted = fn (): Builder => CommitteeMemberApplication::query()
            ->when($allowed !== null, fn (Builder $q) => $q->whereIn('committee_id', $allowed));

        $query = $permitted()
            ->with(['committee.organization', 'committeeLevel', 'applicant', 'approver', 'approvals.level'])
            ->withCount('items');

        if ($filters['organization_id']) {
            $query->whereHas('committee', fn(Builder $q) => $q->where('organization_id', $filters['organization_id']));
        }
        if ($filters['committee_id']) {
            $query->where('committee_id', $filters['committee_id']);
        }
        if ($filters['approval_status'] !== '') {
            $query->where('approval_status', $filters['approval_status']);
        }
        if ($filters['payment_status'] !== '') {
            $query->where('payment_status', $filters['payment_status']);
        }
        if ($filters['search'] !== '') {
            $search = $filters['search'];
            $query->where(function (Builder $q) use ($search): void {
                $q->where('application_no', 'like', '%' . $search . '%')
                    ->orWhereHas('committee', function (Builder $c) use ($search): void {
                        $c->where('name_bn', 'like', '%' . $search . '%')
                            ->orWhere('name_en', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('items.member', function (Builder $m) use ($search): void {
                        $m->where('name_bn', 'like', '%' . $search . '%')
                            ->orWhere('name_en', 'like', '%' . $search . '%')
                            ->orWhere('phone', 'like', '%' . $search . '%')
                            ->orWhere('member_code', 'like', '%' . $search . '%');
                    });
            });
        }

        $items = $query->latest('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        $stats = [
            'total' => $permitted()->count(),
            'pending' => $permitted()->where('approval_status', 'pending')->count(),
            'approved' => $permitted()->where('approval_status', 'approved')->count(),
            'rejected' => $permitted()->where('approval_status', 'rejected')->count(),
            'unpaid_amount' => (float) $permitted()->where('payment_status', 'unpaid')->where('approval_status', '!=', 'rejected')->sum('total_charge'),
        ];

        $committees = Committee::query()->with('organization')->when($allowed !== null, fn (Builder $q) => $q->whereIn('id', $allowed))->ordered()->get(['id', 'organization_id', 'name_bn', 'name_en']);
        $organizations = Organization::withoutGlobalScope('user-access')->when($allowed !== null, fn (Builder $q) => $q->whereIn('id', $committees->pluck('organization_id')))->orderBy('name_bn')->orderBy('id')->get();

        return view('admin.committees.member-applications.index', [
            'items' => $items,
            'stats' => $stats,
            'filters' => $filters,
            'committees' => $committees,
            'organizations' => $organizations,
            'approvalStatuses' => CommitteeMemberApplication::APPROVAL_STATUSES,
            'paymentStatuses' => CommitteeMemberApplication::PAYMENT_STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        $selectedCommitteeId = $request->integer('committee_id') ?: null;

        $allowed = UserAccess::committeeIds($request->user());
        $committees = Committee::query()
            ->with(['organization', 'committeeLevel'])
            ->when($allowed !== null, fn (Builder $q) => $q->whereIn('id', $allowed))
            ->ordered()
            ->get();

        $designations = CommitteeDesignation::query()
            ->where('is_active', true)
            ->ordered()
            ->get();

        return view('admin.committees.member-applications.create', [
            'committees' => $committees,
            'designations' => $designations,
            'selectedCommitteeId' => $selectedCommitteeId,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'committee_id' => ['required', 'integer', 'exists:committees,id'],
            'note' => ['nullable', 'string', 'max:1000'],
            'members' => ['required', 'array', 'min:1'],
            'members.*.member_id' => ['required', 'integer', 'distinct', 'exists:members,id'],
            'members.*.committee_designation_id' => ['required', 'integer', 'exists:committee_designations,id'],
            'members.*.is_executive' => ['nullable'],
            'members.*.is_top_leader' => ['nullable'],
        ], [
            'committee_id.required' => 'অনুগ্রহ করে একটি কমিটি নির্বাচন করুন।',
            'members.required' => 'কমপক্ষে একজন সদস্য যুক্ত করুন।',
            'members.min' => 'কমপক্ষে একজন সদস্য যুক্ত করুন।',
            'members.*.member_id.distinct' => 'একই সদস্যকে একই আবেদনে একাধিকবার যুক্ত করা যাবে না।',
            'members.*.committee_designation_id.required' => 'প্রতিটি সদস্যের জন্য পদবি নির্বাচন করুন।',
        ]);

        $committee = Committee::query()
            ->with('committeeLevel')
            ->findOrFail((int) $validated['committee_id']);

        $memberIds = collect($validated['members'])
            ->pluck('member_id')
            ->map(fn($id): int => (int) $id)
            ->all();

        $alreadyInCommittee = CommitteeMember::query()
            ->where('committee_id', $committee->id)
            ->whereIn('member_id', $memberIds)
            ->with('member')
            ->get();

        if ($alreadyInCommittee->isNotEmpty()) {
            $names = $alreadyInCommittee->map(fn(CommitteeMember $cm): string => $cm->displayName())->implode(', ');
            throw ValidationException::withMessages([
                'members' => "নিম্নলিখিত সদস্য(রা) ইতিমধ্যেই এই কমিটিতে যুক্ত আছেন: {$names}।",
            ]);
        }

        $unitCharge = round((float) ($committee->committeeLevel?->membership_charge ?? 0), 2);
        $memberCount = count($validated['members']);
        $totalCharge = round($unitCharge * $memberCount, 2);
        $designations = CommitteeDesignation::query()->get()->keyBy('id');

        $application = DB::transaction(function () use ($request, $validated, $committee, $unitCharge, $memberCount, $totalCharge, $designations): CommitteeMemberApplication {
            $application = CommitteeMemberApplication::create([
                'committee_id' => $committee->id,
                'committee_level_id' => $committee->committee_level_id,
                'unit_charge' => $unitCharge,
                'member_count' => $memberCount,
                'total_charge' => $totalCharge,
                'payment_status' => 'unpaid',
                'approval_status' => 'pending',
                'note' => trim((string) ($validated['note'] ?? '')) ?: null,
                'applied_by' => $request->user()?->id,
            ]);

            $application->update([
                'application_no' => sprintf('CMA-%s-%04d', now()->format('Y'), $application->id),
            ]);

            foreach ($validated['members'] as $row) {
                $desig = $designations->get((int) $row['committee_designation_id']);
                $isExecutive = array_key_exists('is_executive', $row)
                    ? filter_var($row['is_executive'], FILTER_VALIDATE_BOOLEAN)
                    : ($desig ? $desig->category !== 'general' : true);

                $application->items()->create([
                    'member_id' => (int) $row['member_id'],
                    'committee_designation_id' => $desig?->id,
                    'is_executive' => $isExecutive,
                    'is_top_leader' => filter_var($row['is_top_leader'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ]);
            }

            return $application;
        });

        $message = sprintf(
            'আবেদন %s সফলভাবে জমা হয়েছে (%s জন সদস্য, মোট প্রদেয়: %s ৳ — অপরিশোধিত)। অনুমোদনের পর সদস্যরা কমিটিতে যুক্ত হবেন।',
            $application->application_no,
            system_number($memberCount),
            system_number($totalCharge, 2),
        );

        return to_route('admin.committees.member-applications.show', $application)->with('success', $message);
    }

    public function show(CommitteeMemberApplication $application): View
    {
        $application->load([
            'committee.organization',
            'committeeLevel',
            'applicant',
            'approver',
            'items.member',
            'items.designation',
            'approvals.level',
            'approvals.user',
        ]);

        $approval = new CommitteeApproval;
        $authority = $approval->authority(request()->user(), $application);

        return view('admin.committees.member-applications.show', [
            'application' => $application,
            'authority' => $authority && $approval->open($application, $authority) ? $authority : null,
            'authorityLevel' => $authority && $authority['level_id'] ? CommitteeLevel::find($authority['level_id']) : null,
        ]);
    }

    /** HTML fragment shown inside the list page modal (also used for print and PDF). */
    public function document(CommitteeMemberApplication $application): View
    {
        $application->load(['committee.organization', 'items.member.designation', 'items.designation']);

        return view('admin.committees.member-applications._document', [
            'application' => $application,
        ]);
    }

    public function decide(Request $request, CommitteeMemberApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'approval_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $approval = new CommitteeApproval;
        $authority = $approval->authority($request->user(), $application);
        abort_unless($authority !== null, 403, 'এই আবেদন অনুমোদনের ক্ষমতা আপনার নেই।');

        if (! $approval->open($application, $authority)) {
            return redirect()->back()->withErrors([
                'decision' => 'এই আবেদনটি ইতিমধ্যেই নিষ্পত্তি বা আপনার বা উচ্চতর স্তর থেকে অনুমোদিত হয়েছে।',
            ]);
        }

        $note = trim((string) ($validated['approval_note'] ?? '')) ?: null;

        $record = [
            'committee_level_id' => $authority['level_id'],
            'user_id' => $request->user()->id,
            'decision' => $validated['decision'],
            'is_final' => $authority['final'],
            'note' => $note,
        ];

        if ($validated['decision'] === 'approve' && ! $authority['final']) {
            DB::transaction(function () use ($approval, $authority, $application, $record): void {
                $locked = CommitteeMemberApplication::query()->lockForUpdate()->findOrFail($application->id);
                if ($approval->open($locked, $authority)) {
                    $locked->approvals()->create($record);
                }
            });

            return to_route('admin.committees.member-applications.show', $application)
                ->with('success', 'অনুমোদন সংরক্ষিত হয়েছে। চূড়ান্ত অনুমোদনের অপেক্ষায় আছে।');
        }

        if ($validated['decision'] === 'approve') {
            $addedCount = 0;

            DB::transaction(function () use ($request, $application, $note, $record, &$addedCount): void {
                $locked = CommitteeMemberApplication::query()
                    ->with('items.designation')
                    ->lockForUpdate()
                    ->findOrFail($application->id);

                if ($locked->approval_status !== 'pending') {
                    return;
                }

                $existingMemberIds = CommitteeMember::query()
                    ->where('committee_id', $locked->committee_id)
                    ->pluck('member_id')
                    ->all();

                $nextSort = (int) CommitteeMember::query()
                    ->where('committee_id', $locked->committee_id)
                    ->max('sort_order') + 1;

                foreach ($locked->items as $item) {
                    if (in_array($item->member_id, $existingMemberIds, true)) {
                        continue;
                    }

                    if (! Member::withoutGlobalScope('user-access')->whereKey($item->member_id)->exists()) {
                        continue;
                    }

                    CommitteeMember::create([
                        'committee_id' => $locked->committee_id,
                        'member_id' => $item->member_id,
                        'committee_designation_id' => $item->committee_designation_id,
                        'designation_label' => $item->designation?->name_bn ?: 'সদস্য',
                        'is_executive' => (bool) $item->is_executive,
                        'is_top_leader' => (bool) $item->is_top_leader,
                        'status' => 'active',
                        'sort_order' => $nextSort++,
                    ]);

                    $existingMemberIds[] = $item->member_id;
                    $addedCount++;
                }

                $locked->approvals()->create($record);
                $locked->update([
                    'approval_status' => 'approved',
                    'approved_by' => $request->user()?->id,
                    'approved_at' => now(),
                    'approval_note' => $note,
                ]);
            });

            return to_route('admin.committees.member-applications.show', $application)
                ->with('success', sprintf('আবেদনটি অনুমোদিত হয়েছে এবং %s জন সদস্য কমিটিতে যুক্ত হয়েছেন।', system_number($addedCount)));
        }

        $application->approvals()->create($record);
        $application->update([
            'approval_status' => 'rejected',
            'approved_by' => $request->user()?->id,
            'approved_at' => now(),
            'approval_note' => $note,
        ]);

        return to_route('admin.committees.member-applications.show', $application)
            ->with('success', 'আবেদনটি প্রত্যাখ্যান করা হয়েছে।');
    }
}
