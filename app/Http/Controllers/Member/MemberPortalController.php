<?php

namespace App\Http\Controllers\Member;

use App\Helpers\MembershipTypes;
use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Member\UpdateMemberProfileRequest;
use App\Models\CentralInstruction;
use App\Models\Committee;
use App\Models\Designation;
use App\Models\Event;
use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\MemberServiceRequest;
use App\Models\MembershipApplication;
use App\Models\MembershipFee;
use App\Models\MembershipPayment;
use App\Models\News;
use App\Models\Notice;
use App\Models\Organization;
use App\Models\Profession;
use App\Models\WebsiteItem;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Throwable;

class MemberPortalController extends Controller
{
    public static function dashboardData(Member $member): array
    {
        $member->load(self::memberRelations());

        $applications = MembershipApplication::where('member_id', $member->id)
            ->with(['organization' => fn (Relation $query) => $query->getQuery()->withoutGlobalScope('user-access')])
            ->orderByDesc('id')
            ->get();

        $approvedApplications = $applications->where('application_status', 'approved')->values();
        $primaryApplication = $approvedApplications->first() ?? $applications->first();

        $orgIds = $member->organizations->pluck('id')
            ->when($member->organization_id, fn ($collection) => $collection->push($member->organization_id))
            ->unique()
            ->values();

        $payments = MembershipPayment::where('member_id', $member->id)
            ->with('organization')
            ->latest('id')
            ->limit(5)
            ->get();

        $noticeQuery = Notice::published()->where(function ($query) use ($orgIds): void {
            $query->whereNull('organization_id');
            if ($orgIds->isNotEmpty()) {
                $query->orWhereIn('organization_id', $orgIds);
            }
        });

        $notices = (clone $noticeQuery)
            ->orderByDesc('published_date')
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        $portalNoticeCount = (clone $noticeQuery)->count();
        $upcomingEvent = Event::published()->upcoming()->orderBy('event_date')->first();
        $upcomingEventsCount = Event::published()->upcoming()->count();

        $committeesCount = $orgIds->isNotEmpty()
            ? Committee::where('is_active', true)->whereIn('organization_id', $orgIds)->count()
            : 0;

        $stats = [
            'organizations' => $orgIds->count(),
            'positions' => filled($member->current_organizational_post) ? 1 : 0,
            'committees' => $committeesCount,
            'events' => $upcomingEventsCount,
            'applications' => $applications->count(),
            'approved_applications' => $approvedApplications->count(),
            'notices' => $portalNoticeCount,
            'verified_payments' => MembershipPayment::where('member_id', $member->id)->where('payment_status', 'verified')->count(),
        ];

        return compact(
            'member',
            'applications',
            'approvedApplications',
            'primaryApplication',
            'payments',
            'notices',
            'portalNoticeCount',
            'upcomingEvent',
            'stats',
        );
    }

    public function dashboard(Request $request): View
    {
        $member = $this->member($request);

        return view('member.dashboard', self::dashboardData($member));
    }

    public function profile(Request $request): View
    {
        $member = $this->member($request)->load(self::memberRelations());

        $applications = MembershipApplication::where('member_id', $member->id)
            ->with(['organization' => fn (Relation $query) => $query->getQuery()->withoutGlobalScope('user-access')])
            ->orderByDesc('id')
            ->get();
        $primaryApplication = $applications->where('application_status', 'approved')->first() ?? $applications->first();

        $checkpoints = [
            'personal' => filled($member->name_bn) && filled($member->name_en) && filled($member->phone) && filled($member->nid),
            'professional' => filled($member->profession_id) || filled($member->designation_id) || filled($member->institution),
            'organization' => $member->organizations->isNotEmpty() || filled($member->organization_id),
            'education' => filled($member->qualification),
            'address' => filled($member->division_id) && filled($member->district_id) && filled($member->address),
        ];

        $completeness = (int) round((collect($checkpoints)->filter()->count() / count($checkpoints)) * 100);

        return view('member.profile', compact('member', 'applications', 'primaryApplication', 'checkpoints', 'completeness'));
    }

    public function editProfile(Request $request): View
    {
        $member = $this->member($request)->load(self::memberRelations());

        $divisions = GeographicArea::withoutGlobalScope('user-access')->where('type', 'division')->where('status', 'active')->orderBy('sort_order')->orderBy('id')->get();
        $districts = GeographicArea::withoutGlobalScope('user-access')->where('type', 'district')->where('status', 'active')->orderBy('sort_order')->orderBy('id')->get();
        $upazilas = GeographicArea::withoutGlobalScope('user-access')->whereIn('type', ['upazila', 'metropolitan'])->where('status', 'active')->orderBy('sort_order')->orderBy('id')->get();
        $professions = Profession::query()->orderBy('name_bn')->orderBy('id')->get();
        $designations = Designation::query()->orderBy('name_bn')->orderBy('id')->get();

        return view('member.edit-profile', compact('member', 'divisions', 'districts', 'upazilas', 'professions', 'designations'));
    }

    public function updateProfile(UpdateMemberProfileRequest $request): RedirectResponse
    {
        $member = $this->member($request);
        $oldPhoto = $member->photo_path;
        $newPhoto = null;

        try {
            $data = $request->safe()->except(['photo']);
            if ($request->hasFile('photo')) {
                $newPhoto = UploadHelper::upload($request->file('photo'), 'members/photos');
                $member->photo_path = $newPhoto;
            }
            $member->fill($data)->save();

            $request->user('member')->update([
                'phone' => $member->phone,
                'photo_path' => $member->photo_path,
            ]);
        } catch (Throwable $exception) {
            if ($newPhoto && str_starts_with($newPhoto, 'uploads/members/')) {
                Storage::disk('uploads')->delete(substr($newPhoto, 8));
            }
            throw $exception;
        }

        if ($newPhoto && $oldPhoto && $oldPhoto !== $newPhoto && str_starts_with($oldPhoto, 'uploads/members/')) {
            Storage::disk('uploads')->delete(substr($oldPhoto, 8));
        }

        return to_route('member.profile')->with('success', ui('Profile updated successfully'));
    }

    public function membership(Request $request): View
    {
        $member = $this->member($request)->load(self::memberRelations());

        $applications = MembershipApplication::where('member_id', $member->id)
            ->with(['organization' => fn (Relation $query) => $query->getQuery()->withoutGlobalScope('user-access')])
            ->orderByDesc('id')
            ->get();

        $approved = $applications->where('application_status', 'approved')->values();
        $expiringSoonCount = $approved->filter(fn (MembershipApplication $app): bool => $app->expires_at && $app->expires_at->lte(now()->addDays(45)))->count();

        $memberTypes = app(MembershipTypes::class)->all();
        $fees = MembershipFee::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

        return view('member.membership', compact('member', 'applications', 'approved', 'expiringSoonCount', 'memberTypes', 'fees'));
    }

    public function tracking(Request $request): View
    {
        $member = $this->member($request)->load(self::memberRelations());
        $serviceRequests = MemberServiceRequest::where('member_id', $member->id)
            ->with('organization')
            ->latest()
            ->paginate(pagination_per_page(), ['*'], 'request_page')
            ->withQueryString();
        $applications = MembershipApplication::where('member_id', $member->id)
            ->with([
                'organization' => fn (Relation $query) => $query->getQuery()->withoutGlobalScope('user-access'),
                'reviewer',
            ])
            ->orderByDesc('id')
            ->get();

        $selectedOrganizationId = $request->integer('organization') ?: null;
        $selected = $selectedOrganizationId
            ? ($applications->firstWhere('organization_id', $selectedOrganizationId) ?? $applications->first())
            : $applications->first();

        $counts = [
            'total' => $applications->count(),
            'approved' => $applications->where('application_status', 'approved')->count(),
            'review' => $applications->whereIn('application_status', ['pending', 'under-review'])->count(),
            'correction' => $applications->where('application_status', 'correction')->count(),
            'rejected' => $applications->where('application_status', 'rejected')->count(),
        ];

        $memberTypes = app(MembershipTypes::class)->all();

        return view('member.tracking', compact('member', 'applications', 'selected', 'counts', 'memberTypes', 'serviceRequests'));
    }

    public function committee(Request $request): View
    {
        $member = $this->member($request)->load(self::memberRelations());
        $orgIds = $member->organizations->pluck('id')
            ->when($member->organization_id, fn ($collection) => $collection->push($member->organization_id))
            ->unique()
            ->values();

        $committees = $orgIds->isNotEmpty()
            ? Committee::with(['organization', 'committeeType', 'division', 'district'])
                ->where('is_active', true)
                ->whereIn('organization_id', $orgIds)
                ->ordered()
                ->get()
            : collect();

        return view('member.committee', compact('member', 'committees'));
    }

    public function events(Request $request): View
    {
        $member = $this->member($request)->load(self::memberRelations());
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'view' => ['nullable', 'in:upcoming,ongoing,completed'],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $view = (string) ($validated['view'] ?? '');

        $upcomingCount = Event::published()->upcoming()->count();
        $ongoingCount = Event::published()->ongoing()->count();
        $completedCount = Event::published()->completed()->count();
        $nextEvent = Event::published()->upcoming()->orderBy('event_date')->first();

        $events = Event::published()
            ->when($view === 'upcoming', fn ($q) => $q->upcoming())
            ->when($view === 'ongoing', fn ($q) => $q->ongoing())
            ->when($view === 'completed', fn ($q) => $q->completed())
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('title_bn', 'like', '%'.$search.'%')
                ->orWhere('title_en', 'like', '%'.$search.'%')
                ->orWhere('location_bn', 'like', '%'.$search.'%')
                ->orWhere('location_en', 'like', '%'.$search.'%')))
            ->orderByDesc('event_date')
            ->orderBy('sort_order')
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('member.events', compact('member', 'events', 'nextEvent', 'upcomingCount', 'ongoingCount', 'completedCount', 'search', 'view'));
    }

    public function idCard(Request $request): View
    {
        $member = $this->member($request)->load(self::memberRelations());

        $applications = MembershipApplication::where('member_id', $member->id)
            ->with(['organization' => fn (Relation $query) => $query->getQuery()->withoutGlobalScope('user-access')])
            ->orderByRaw("CASE WHEN application_status = 'approved' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->get();

        $selectedOrgId = $request->integer('organization') ?: null;
        $activeApplication = $selectedOrgId
            ? ($applications->firstWhere('organization_id', $selectedOrgId) ?? $applications->first())
            : $applications->first();

        $activeOrganization = $activeApplication?->organization ?? $member->organization;
        $memberTypes = app(MembershipTypes::class)->all();

        $chairmanProfile = WebsiteItem::where('type', 'chairman')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->first(fn (WebsiteItem $item): bool => ($item->settings['group'] ?? null) === 'profile');

        $secretaryProfile = WebsiteItem::where('type', 'leader')
            ->where('is_active', true)
            ->where(function ($query): void {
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
            'memberTypes',
            'chairmanProfile',
            'secretaryProfile'
        ));
    }

    public function notifications(Request $request): View
    {
        $member = $this->member($request)->load(self::memberRelations());

        $orgIds = $member->organizations->pluck('id')
            ->when($member->organization_id, fn ($collection) => $collection->push($member->organization_id))
            ->unique()
            ->values();

        $selectedOrganizationId = $request->integer('organization') ?: null;
        if ($selectedOrganizationId !== null && ! $orgIds->contains($selectedOrganizationId)) {
            $selectedOrganizationId = null;
        }

        $scopeByOrg = function ($query) use ($orgIds, $selectedOrganizationId): void {
            if ($selectedOrganizationId !== null) {
                $query->where('organization_id', $selectedOrganizationId);

                return;
            }

            $query->where(function ($sub) use ($orgIds): void {
                $sub->whereNull('organization_id');
                if ($orgIds->isNotEmpty()) {
                    $sub->orWhereIn('organization_id', $orgIds);
                }
            });
        };

        $notices = Notice::published()
            ->with(['category', 'organization'])
            ->tap($scopeByOrg)
            ->orderByRaw('CASE WHEN organization_id IS NOT NULL THEN 0 ELSE 1 END')
            ->orderByDesc('published_date')
            ->orderBy('sort_order')
            ->limit(15)
            ->get();

        $news = News::published()
            ->with('organization')
            ->tap($scopeByOrg)
            ->orderByRaw('CASE WHEN organization_id IS NOT NULL THEN 0 ELSE 1 END')
            ->orderByDesc('published_date')
            ->orderBy('sort_order')
            ->limit(10)
            ->get();

        $instructions = CentralInstruction::published()
            ->with(['category', 'organization'])
            ->tap($scopeByOrg)
            ->orderByRaw('CASE WHEN organization_id IS NOT NULL THEN 0 ELSE 1 END')
            ->orderByDesc('issued_date')
            ->limit(10)
            ->get();

        $applications = MembershipApplication::where('member_id', $member->id)
            ->with(['organization' => fn (Relation $query) => $query->getQuery()->withoutGlobalScope('user-access')])
            ->when($selectedOrganizationId !== null, fn ($q) => $q->where('organization_id', $selectedOrganizationId))
            ->orderByDesc('updated_at')
            ->limit(6)
            ->get();

        $payments = MembershipPayment::where('member_id', $member->id)
            ->with('organization')
            ->when($selectedOrganizationId !== null, fn ($q) => $q->where('organization_id', $selectedOrganizationId))
            ->orderByDesc('updated_at')
            ->limit(6)
            ->get();

        return view('member.notifications', compact('member', 'notices', 'news', 'instructions', 'applications', 'payments', 'selectedOrganizationId'));
    }

    public function security(Request $request): View
    {
        $member = $this->member($request)->load(self::memberRelations());
        $user = $request->user('member');

        return view('member.security', compact('member', 'user'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user('member');

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => ui('Current password does not match')]);
        }

        $user->update(['password' => $validated['password']]);

        return to_route('member.security')->with('success', ui('Password updated successfully'));
    }

    public function renewal(Request $request): View
    {
        $member = $this->member($request)->load(self::memberRelations());
        $applications = MembershipApplication::where('member_id', $member->id)
            ->with(['organization' => fn (Relation $query) => $query->getQuery()->withoutGlobalScope('user-access')])
            ->orderBy('id')
            ->get();
        $fees = MembershipFee::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $defaultFee = (float) system_setting('membership_fee', 500);
        $memberTypes = app(MembershipTypes::class)->all();

        return view('member.renewal', compact('member', 'applications', 'fees', 'defaultFee', 'memberTypes'));
    }

    public function application(Request $request): View
    {
        $member = $this->member($request)->load(self::memberRelations());
        $organizations = Organization::withoutGlobalScope('user-access')
            ->where('status', 'active')
            ->where('show_on_website', true)
            ->orderBy(app()->getLocale() === 'en' ? 'name_en' : 'name_bn')
            ->orderBy('id')
            ->get();
        $appliedIds = $member->organizations->pluck('id')->all();
        $memberTypes = app(MembershipTypes::class)->all();

        return view('member.application', compact('member', 'organizations', 'appliedIds', 'memberTypes'));
    }

    public function services(Request $request): View
    {
        $member = $this->member($request)->load(self::memberRelations());
        $services = WebsiteItem::where('type', 'service')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('member.services', compact('member', 'services'));
    }

    public function requests(Request $request): View
    {
        $member = $this->member($request)->load(self::memberRelations());
        $requests = MemberServiceRequest::where('member_id', $member->id)
            ->with('organization')
            ->latest()
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('member.requests', compact('member', 'requests'));
    }

    public function storeRequest(Request $request): RedirectResponse
    {
        $member = $this->member($request);
        $data = $request->validate([
            'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'type' => ['required', 'in:service,complaint,welfare,other'],
            'subject' => ['required', 'string', 'max:255'],
            'details' => ['required', 'string', 'max:5000'],
        ]);
        $organizationId = $data['organization_id'] ?? null;
        if ($organizationId && ! $member->organizations()->whereKey($organizationId)->exists()) {
            return back()->withErrors(['organization_id' => ui('Select one of your organizations')])->withInput();
        }
        MemberServiceRequest::create([...$data, 'member_id' => $member->id]);

        return to_route('member.requests')->with('success', ui('Request submitted successfully'));
    }

    private function member(Request $request): Member
    {
        return $request->user('member')->member()->firstOrFail();
    }

    private static function memberRelations(): array
    {
        $relations = ['user', 'profession', 'designation', 'organizations'];

        foreach ([
            'organization',
            'division',
            'district',
            'upazila',
            'metropolitan',
            'permanentDivision',
            'permanentDistrict',
            'permanentUpazila',
            'permanentMetropolitan',
        ] as $relation) {
            $relations[$relation] = function (Relation $query): void {
                $query->getQuery()->withoutGlobalScope('user-access');
            };
        }

        return $relations;
    }
}
