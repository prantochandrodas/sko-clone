{{-- Section links: every link scrolls to a panel on this page --}}
<nav class="md-tabs" aria-label="{{ ui('Profile sections') }}">
    @foreach ([
        ['id' => 'details-top', 'label' => 'Overview', 'icon' => 'fa-user', 'count' => null],
        ['id' => 'details-memberships', 'label' => 'Memberships', 'icon' => 'fa-users', 'count' => $applications->count()],
        ['id' => 'details-payments', 'label' => 'Fee & payment history', 'icon' => 'fa-wallet', 'count' => null],
        ['id' => 'details-committee', 'label' => 'Committee & responsibilities', 'icon' => 'fa-sitemap', 'count' => null],
        ['id' => 'details-applications', 'label' => 'Application & approval', 'icon' => 'fa-circle-check', 'count' => null],
        ['id' => 'details-documents', 'label' => 'Documents', 'icon' => 'fa-folder-open', 'count' => $documentRows->count()],
        ['id' => 'details-activity', 'label' => 'Activity history', 'icon' => 'fa-clock-rotate-left', 'count' => null],
    ] as $tab)
        <a class="{{ $loop->first ? 'active' : '' }}" href="#{{ $tab['id'] }}">
            <i class="fa-solid {{ $tab['icon'] }}" aria-hidden="true"></i>{{ ui($tab['label']) }}@if ($tab['count'] !== null) ({{ system_number($tab['count']) }})@endif
        </a>
    @endforeach
</nav>
