@extends('layouts.admin')

@section('title', ui('Dashboard & Analytics'))

@section('content')
    <section class="hero">
        <div class="breadcrumbs"><i class="fa-solid fa-house"></i> <span>/</span> {{ ui('Dashboard & Analytics') }} <span>&gt;</span> {{ ui('Central dashboard') }}</div>
        <div class="hero-text"><i class="fa-solid fa-chart-simple"></i><div>
            <h1>{{ ui('Dashboard & Analytics') }}</h1>
            <p>{{ ui('Organization, membership, committee and administration overview') }}</p>
        </div></div>
        <div class="hero-art"><div class="hero-building"><i class="fa-solid fa-landmark"></i><span>{{ ui('SKO') }}</span></div></div>
    </section>
    <section class="stats-grid">
        <div class="stat-card blue"><i class="fa-solid fa-users"></i><div><h3>{{ ui('Associate organizations') }}</h3><strong>{{ system_number($organizationCount) }}</strong></div></div>
        {{-- <div class="stat-card green"><i class="fa-solid fa-sitemap"></i><div><h3>{{ ui('Active units') }}</h3><strong>{{ system_number($unitCount) }}</strong></div></div> --}}
        <div class="stat-card purple"><i class="fa-solid fa-people-group"></i><div><h3>{{ ui('Total members') }}</h3><strong>{{ system_number($memberCount) }} <small>{{ ui('people') }}</small></strong></div></div>
        <div class="stat-card green"><i class="fa-regular fa-circle-check"></i><div><h3>{{ ui('Active members') }}</h3><strong>{{ system_number($activeMemberCount) }} <small>{{ ui('people') }}</small></strong><span>({{ system_number($activeMemberPercent, 1) }}%)</span></div></div>
        <div class="stat-card orange"><i class="fa-regular fa-hourglass-half"></i><div><h3>{{ ui('Pending applications') }}</h3><strong>{{ system_number($pendingApplicationCount) }} <small>{{ ui('applications') }}</small></strong></div></div>
        <div class="stat-card pink"><i class="fa-regular fa-circle-xmark"></i><div><h3>{{ ui('Inactive or cancelled members') }}</h3><strong>{{ system_number($inactiveMemberCount) }} <small>{{ ui('people') }}</small></strong></div></div>
    </section>
    <nav class="tab-strip" id="dashboardTabs" aria-label="{{ ui('Dashboard sections') }}"><a class="tab active" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-users"></i> {{ ui('Membership analysis') }}</a>@can('dashboard.analytics')<a class="tab" href="{{ route('admin.dashboard.analytics') }}"><i class="fa-solid fa-coins"></i> {{ ui('Financial analysis') }}</a>@endcan @can('dashboard.organization')<a class="tab" href="{{ route('admin.dashboard.organization') }}"><i class="fa-solid fa-sitemap"></i> {{ ui('Organization analysis') }}</a>@endcan @can('committees.view')<a class="tab" href="{{ route('admin.committees.index') }}"><i class="fa-solid fa-people-group"></i> {{ ui('Committee analysis') }}</a>@endcan @can('contact-messages.view')<a class="tab" href="{{ route('admin.contact-messages.index') }}"><i class="fa-solid fa-headset"></i> {{ ui('Services and messages') }}</a>@endcan @can('events.view')<a class="tab" href="{{ route('admin.events.index') }}"><i class="fa-regular fa-calendar-days"></i> {{ ui('Activity analysis') }}</a>@endcan</nav>
    <section class="charts-grid">
        <article class="panel growth"><h2><i class="fa-solid fa-arrow-trend-up"></i> {{ ui('Membership growth over :months months', ['months' => system_number(12)]) }}</h2><div class="chart-wrap"><canvas id="growthChart" data-labels="{{ json_encode($growthLabels) }}" data-values="{{ json_encode($growthValues) }}"></canvas></div></article>
        <article class="panel status"><h2><i class="fa-regular fa-clipboard"></i> {{ ui('Membership status') }}</h2><div class="status-inner"><div class="donut-wrap"><canvas id="statusChart" data-labels="{{ json_encode([ui('Active'), ui('Pending or correction'), ui('Inactive or suspended'), ui('Cancelled or rejected')]) }}" data-values="{{ json_encode(array_values($statusChart)) }}"></canvas><div class="donut-center"><strong>{{ system_number($memberCount) }}</strong><small>{{ ui('Total members') }}</small></div></div><div class="legend">
            <div><i class="dot green-dot"></i> {{ ui('Active') }} <b>{{ system_number($statusChart['active']) }} ({{ system_number($activeMemberPercent, 1) }}%)</b></div>
            <div><i class="dot blue-dot"></i> {{ ui('Pending or correction') }} <b>{{ system_number($statusChart['pending']) }}</b></div>
            <div><i class="dot orange-dot"></i> {{ ui('Inactive or suspended') }} <b>{{ system_number($statusChart['inactive']) }}</b></div>
            <div><i class="dot red-dot"></i> {{ ui('Cancelled or rejected') }} <b>{{ system_number($statusChart['closed']) }}</b></div>
        </div></div></article>
        <article class="panel organizations"><h2><i class="fa-regular fa-clipboard"></i> {{ ui('Members by organization (top :count)', ['count' => system_number($organizations->count())]) }}</h2><div class="bar-chart">
            @forelse ($organizations as $organization)
                @php($barColors = ['bluebar', 'greenbar', 'purplebar', 'orangebar', 'tealbar'])
                <div><span>{{ $organization->acronym ?: $organization->displayName() }}</span><div class="bar-track"><div class="bar {{ $barColors[$loop->index] }}" style="width: {{ round($organization->active_members_count / $maxOrganizationMembers * 100) }}%"></div></div><b>{{ system_number($organization->active_members_count) }}</b></div>
            @empty
                <p class="text-muted">{{ ui('No organization records yet') }}</p>
            @endforelse
        </div></article>
    </section>
    <section class="bottom-grid">
        <article class="panel applications"><div class="panel-head"><h2><i class="fa-regular fa-clipboard"></i> {{ ui('Recent membership applications') }}</h2><a href="{{ route('admin.membership-applications.index') }}">{{ ui('View all') }} <i class="fa-solid fa-arrow-right"></i></a></div>
            <div class="table-responsive"><table class="table table-sm"><thead><tr><th>#</th><th>{{ ui('Application number') }}</th><th>{{ ui('Name') }}</th><th>{{ ui('Organization') }}</th><th>{{ ui('Membership type') }}</th><th>{{ ui('Date') }}</th><th>{{ ui('Status') }}</th></tr></thead><tbody>
                @forelse ($recentApplications as $application)
                    <tr><td>{{ $loop->iteration }}</td><td>{{ $application->code() }}</td><td>{{ app()->getLocale() === 'en' ? $application->member?->name_en : $application->member?->name_bn }}</td><td>{{ $application->organization?->acronym ?: $application->organization?->displayName() }}</td><td>{{ ui($application->member_type ?: 'Membership') }}</td><td>{{ $application->created_at ? system_date($application->created_at) : '-' }}</td><td><span class="pill {{ $application->application_status === 'approved' ? 'approved' : ($application->application_status === 'rejected' ? 'processing' : 'pending') }}">{{ ui($application->application_status) }}</span></td></tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">{{ ui('No membership applications yet') }}</td></tr>
                @endforelse
            </tbody></table></div>
        </article>
        <article class="panel quick-actions"><h2><i class="fa-solid fa-wand-magic-sparkles"></i> {{ ui('Quick actions') }}</h2><div class="quick-grid">
            @can('members.view')<a href="{{ route('admin.members.index') }}"><i class="fa-solid fa-user-plus"></i>{{ ui('Members') }}<br>{{ ui('Directory') }}</a>@endcan
            @can('membership-applications.view')<a href="{{ route('admin.membership-applications.index') }}"><i class="fa-regular fa-pen-to-square"></i>{{ ui('Membership') }}<br>{{ ui('Applications') }}</a>@endcan
            @can('committees.create')<a href="{{ route('admin.committees.create') }}"><i class="fa-solid fa-sitemap"></i>{{ ui('New committee') }}<br>{{ ui('Create') }}</a>@endcan
            @can('notices.create')<a href="{{ route('admin.notices.create') }}"><i class="fa-solid fa-bullhorn"></i>{{ ui('New notice') }}<br>{{ ui('Publish') }}</a>@endcan
            @can('events.create')<a href="{{ route('admin.events.create') }}"><i class="fa-regular fa-calendar-days"></i>{{ ui('New event') }}<br>{{ ui('Create') }}</a>@endcan
            @can('dashboard.analytics')<a href="{{ route('admin.dashboard.analytics') }}"><i class="fa-solid fa-chart-simple"></i>{{ ui('Analytics') }}<br>{{ ui('View') }}</a>@endcan
        </div></article>
        <article class="panel activity"><div class="panel-head"><h2><i class="fa-regular fa-calendar-check"></i> {{ ui('Recent activity') }}</h2></div><div class="timeline">
            @forelse ($recentActivities as $activity)
                <div class="event"><i class="fa-solid {{ $activity['icon'] }}"></i><div><b>{{ $activity['title'] }}</b><small>{{ $activity['created_at'] ? system_datetime($activity['created_at']) : '-' }}</small></div></div>
            @empty
                <p class="text-muted">{{ ui('No recent activity yet') }}</p>
            @endforelse
        </div></article>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script src="{{ asset('assets/admin/dashboard.js') }}"></script>
@endpush