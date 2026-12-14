<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
        ]);
        $organizationId = isset($filters['organization_id']) ? (int) $filters['organization_id'] : null;
        $organization = $organizationId !== null ? Organization::query()->findOrFail($organizationId) : null;

        $memberQuery = Member::query()
            ->when($organizationId !== null, function (Builder $query) use ($organizationId): void {
                $query->where(function (Builder $members) use ($organizationId): void {
                    $members->where('organization_id', $organizationId)
                        ->orWhereHas('organizations', fn (Builder $organizations) => $organizations->whereKey($organizationId));
                });
            });
        $memberCount = (clone $memberQuery)->count();
        $memberStatuses = (clone $memberQuery)
            ->select('status')
            ->selectRaw('count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn (mixed $count): int => (int) $count);

        $applicationQuery = MembershipApplication::query()
            ->whereIn('member_id', (clone $memberQuery)->select('id'))
            ->whereIn('organization_id', Organization::query()->select('id'))
            ->when($organizationId !== null, fn (Builder $query) => $query->where('organization_id', $organizationId));
        $applicationStatuses = (clone $applicationQuery)
            ->select('application_status')
            ->selectRaw('count(*) as total')
            ->groupBy('application_status')
            ->pluck('total', 'application_status')
            ->map(fn (mixed $count): int => (int) $count);

        $activeMemberCount = (int) $memberStatuses->get('active', 0);
        $pendingApplicationCount = (int) $applicationStatuses->get('pending', 0)
            + (int) $applicationStatuses->get('under-review', 0)
            + (int) $applicationStatuses->get('correction', 0);
        $unitCount = OrganizationUnit::query()
            ->where('status', 'active')
            ->when($organizationId !== null, fn (Builder $query) => $query->where('organization_id', $organizationId))
            ->count();
        $organizationCount = Organization::query()->count();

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
            ->withCount(['members as active_members_count' => fn (Builder $query) => $query->where('members.status', 'active')])
            ->orderByDesc('active_members_count')
            ->orderBy('id')
            ->limit(5)
            ->get();
        $recentApplications = (clone $applicationQuery)
            ->with(['member', 'organization'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.analytics.index', [
            'mode' => $request->routeIs('admin.dashboard.organization') ? 'organization' : ($request->routeIs('admin.dashboard.analytics') ? 'analytics' : 'central'),
            'organizations' => Organization::query()->orderBy('acronym')->orderBy('id')->get(),
            'organization' => $organization,
            'organizationId' => $organizationId,
            'organizationCount' => $organizationCount,
            'unitCount' => $unitCount,
            'memberCount' => $memberCount,
            'activeMemberCount' => $activeMemberCount,
            'pendingApplicationCount' => $pendingApplicationCount,
            'activeMemberPercent' => $memberCount > 0 ? round($activeMemberCount / $memberCount * 100, 1) : 0,
            'growthLabels' => $growthLabels,
            'growthValues' => $growthValues,
            'statusChart' => $statusChart,
            'organizationsByMembers' => $organizations,
            'recentApplications' => $recentApplications,
            'hasFinancialTransactions' => false,
        ]);
    }
}
