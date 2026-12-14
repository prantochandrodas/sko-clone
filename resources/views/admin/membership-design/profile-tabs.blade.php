<nav class="md-tabs" aria-label="{{ ui('Profile sections') }}">
    @foreach (['overview' => ['Overview', 'fa-user'], 'personal' => ['Personal information', 'fa-address-card'], 'memberships' => ['Memberships', 'fa-users'], 'education' => ['Education & profession', 'fa-graduation-cap'], 'committee' => ['Committee & responsibilities', 'fa-sitemap'], 'documents' => ['Documents', 'fa-folder-open'], 'history' => ['Activity history', 'fa-clock-rotate-left']] as $key => [$label, $icon])
        <a class="{{ request('tab', 'overview') === $key ? 'active' : '' }}"
            href="{{ request()->fullUrlWithQuery(['tab' => $key]) }}#profile-content"><i
                class="fa-solid {{ $icon }}"></i>{{ ui($label) }}</a>
    @endforeach
</nav>
