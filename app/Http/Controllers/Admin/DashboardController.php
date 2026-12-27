<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Committee;
use App\Models\Event;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Notice;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Everyone lands here after login; only dashboard.view shows any content
        if (! auth('web')->user()->can('dashboard.view')) {
            return view('admin.dashboard-blank');
        }

        $memberQuery = Member::query();
        $memberCount = (clone $memberQuery)->count();
        $memberStatuses = (clone $memberQuery)
            ->select('status')
            ->selectRaw('count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn (mixed $count): int => (int) $count);

        $applicationQuery = MembershipApplication::query()
            ->whereIn('member_id', Member::query()->select('id'))
            ->whereIn('organization_id', Organization::query()->select('id'));
        $applicationStatuses = (clone $applicationQuery)
            ->select('application_status')
            ->selectRaw('count(*) as total')
            ->groupBy('application_status')
            ->pluck('total', 'application_status')
            ->map(fn (mixed $count): int => (int) $count);

        $organizationCount = Organization::query()->count();
        $unitCount = OrganizationUnit::query()->where('status', 'active')->count();
        $activeMemberCount = (int) $memberStatuses->get('active', 0);
        $pendingApplicationCount = (int) $applicationStatuses->get('pending', 0)
            + (int) $applicationStatuses->get('under-review', 0)
            + (int) $applicationStatuses->get('correction', 0);
        $inactiveMemberCount = (int) $memberStatuses->get('inactive', 0)
            + (int) $memberStatuses->get('suspended', 0)
            + (int) $memberStatuses->get('cancelled', 0)
            + (int) $memberStatuses->get('rejected', 0);
        $activeMemberPercent = $memberCount > 0 ? round($activeMemberCount / $memberCount * 100, 1) : 0;

        $monthStart = now()->startOfMonth()->subMonths(11);
        $monthExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";
        $monthlyTotals = (clone $memberQuery)
            ->where('created_at', '>=', $monthStart)
            ->selectRaw($monthExpression.' as month, count(*) as total')
            ->groupBy('month')
            ->pluck('total', 'month');
        $growthLabels = [];
        $growthValues = [];
        for ($month = 0; $month < 12; $month++) {
            $date = $monthStart->copy()->addMonths($month);
            $growthLabels[] = $date->format('Y-m-01');
            $growthValues[] = (int) $monthlyTotals->get($date->format('Y-m'), 0);
        }

        $statusChart = [
            'active' => $activeMemberCount,
            'pending' => (int) $memberStatuses->get('pending', 0) + (int) $memberStatuses->get('correction', 0),
            'inactive' => (int) $memberStatuses->get('inactive', 0) + (int) $memberStatuses->get('suspended', 0),
            'closed' => (int) $memberStatuses->get('cancelled', 0) + (int) $memberStatuses->get('rejected', 0),
        ];

        $organizations = Organization::query()
            ->withCount(['members as active_members_count' => fn ($query) => $query->where('members.status', 'active')])
            ->orderByDesc('active_members_count')
            ->orderBy('id')
            ->limit(5)
            ->get();
        $maxOrganizationMembers = max(1, (int) $organizations->max('active_members_count'));

        $recentApplications = (clone $applicationQuery)
            ->with(['member', 'organization'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $recentActivities = collect();
        foreach ((clone $applicationQuery)->with(['member', 'organization'])->latest()->limit(5)->get() as $application) {
            $memberName = app()->getLocale() === 'en' ? $application->member?->name_en : $application->member?->name_bn;
            $recentActivities->push([
                'icon' => 'fa-users',
                'title' => ui('Membership application :status - :member', [
                    'status' => ui($application->application_status),
                    'member' => $memberName ?: '-',
                ]),
                'created_at' => $application->created_at,
            ]);
        }
        foreach (Committee::query()->where('is_active', true)->with('organization')->latest()->limit(3)->get() as $committee) {
            $recentActivities->push([
                'icon' => 'fa-sitemap',
                'title' => ui('Committee added: :name (:organization)', [
                    'name' => app()->getLocale() === 'en' ? $committee->name_en : $committee->name_bn,
                    'organization' => $committee->organization?->acronym ?? $committee->organization?->displayName() ?? 'Ã¢â‚¬â€',
                ]),
                'created_at' => $committee->created_at,
            ]);
        }
        foreach (Notice::query()->published()->latest('published_date')->limit(3)->get() as $notice) {
            $recentActivities->push([
                'icon' => 'fa-bullhorn',
                'title' => ui('Notice published: :title', ['title' => $notice->localized('title')]),
                'created_at' => $notice->created_at,
            ]);
        }
        foreach (Event::query()->published()->latest('event_date')->limit(3)->get() as $event) {
            $recentActivities->push([
                'icon' => 'fa-calendar-days',
                'title' => ui('Event published: :title', ['title' => $event->localized('title')]),
                'created_at' => $event->created_at,
            ]);
        }
        $recentActivities = $recentActivities
            ->sortByDesc(fn (array $activity): int => $activity['created_at']?->getTimestamp() ?? 0)
            ->take(5)
            ->values();

        return view('admin.dashboard', compact(
            'organizationCount',
            'unitCount',
            'memberCount',
            'activeMemberCount',
            'pendingApplicationCount',
            'inactiveMemberCount',
            'activeMemberPercent',
            'statusChart',
            'growthLabels',
            'growthValues',
            'organizations',
            'maxOrganizationMembers',
            'recentApplications',
            'recentActivities',
        ));
    }
}
