<aside class="sidebar" id="sidebar">
    <div class="sidebar-heading"><i class="fa-solid fa-shield-halved"></i> {{ ui('Central Admin') }}</div>
    <nav id="sideNav">
        {{-- Shown to everyone: the page itself is blank without dashboard.view --}}
            <a class="side-link {{ request()->routeIs('admin.dashboard') ? 'selected' : '' }}"
                href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif><i
                    class="fa-solid fa-house"></i> {{ ui('Dashboard') }}</a>
        @canany(['dashboard.central', 'dashboard.organization', 'dashboard.analytics'])
            <button class="side-link has-sub {{ request()->routeIs('admin.dashboard*') ? 'expanded selected' : '' }}"
                data-target="subDashboard" aria-controls="subDashboard"
                aria-expanded="{{ request()->routeIs('admin.dashboard*') ? 'true' : 'false' }}"><i
                    class="fa-solid fa-chart-line"></i> {{ ui('Dashboard and analytics') }} <i
                    class="fa-solid fa-chevron-down arrow"></i></button>
            <div class="submenu {{ request()->routeIs('admin.dashboard*') ? '' : 'hidden' }}" id="subDashboard">
                @can('dashboard.central')
                    <a class="{{ request()->routeIs('admin.dashboard.central') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard.central') }}"
                    @if (request()->routeIs('admin.dashboard.central')) aria-current="page" @endif>{{ ui('Central dashboard') }}</a>
                @endcan
                @can('dashboard.organization')
                    <a
                    class="{{ request()->routeIs('admin.dashboard.organization') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard.organization') }}"
                    @if (request()->routeIs('admin.dashboard.organization')) aria-current="page" @endif>{{ ui('Organization dashboard') }}</a>
                @endcan
                @can('dashboard.analytics')
                    <a
                    class="{{ request()->routeIs('admin.dashboard.analytics') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard.analytics') }}"
                    @if (request()->routeIs('admin.dashboard.analytics')) aria-current="page" @endif>{{ ui('Membership and financial analytics') }}</a>
                @endcan
                
            </div>
        @endcanany
        @canany(['pratyusher-alo.view', 'pratyusher-alo.create'])
            <a class="side-link {{ request()->routeIs('admin.pratyusher-alo.*') ? 'selected' : '' }}"
                href="{{ auth('web')->user()->can('pratyusher-alo.view') ? route('admin.pratyusher-alo.index') : route('admin.pratyusher-alo.create') }}"><i
                    class="fa-solid fa-file-pdf"></i> {{ ui('প্রত্যুষের আলো') }}</a>
        @endcanany
        @canany(['organization-types.view', 'organizations.view', 'organizations.create', 'organizations.status', 'organization-banners.view', 'organization-objectives.view'])
            <button
                class="side-link has-sub {{ request()->routeIs(['admin.organizations.*', 'admin.organization-stats.*', 'admin.organization-banners.*', 'admin.organization-objectives.*', 'admin.organization-types.*']) ? 'expanded selected' : '' }}"
                data-target="org" aria-controls="org"
                aria-expanded="{{ request()->routeIs(['admin.organizations.*', 'admin.organization-stats.*', 'admin.organization-banners.*', 'admin.organization-objectives.*', 'admin.organization-types.*']) ? 'true' : 'false' }}"><i
                    class="fa-solid fa-sitemap"></i> {{ ui('Organization management') }} <i
                    class="fa-solid fa-chevron-down arrow"></i></button>
            <div class="submenu {{ request()->routeIs(['admin.organizations.*', 'admin.organization-stats.*', 'admin.organization-banners.*', 'admin.organization-objectives.*', 'admin.organization-types.*']) ? '' : 'hidden' }}"
                id="org">
                @can('organization-types.view')
                    <a class="{{ request()->routeIs('admin.organization-types.*') ? 'active' : '' }}"
                        href="{{ route('admin.organization-types.index') }}"
                        @if (request()->routeIs('admin.organization-types.*')) aria-current="page" @endif>{{ ui('Organization types') }}</a>
                @endcan
                @can('organizations.view')
                    <a class="{{ request()->routeIs(['admin.organizations.index', 'admin.organizations.show', 'admin.organizations.edit']) ? 'active' : '' }}"
                        href="{{ route('admin.organizations.index') }}"
                        @if (request()->routeIs(['admin.organizations.index', 'admin.organizations.show', 'admin.organizations.edit'])) aria-current="page" @endif>{{ ui('Organization list') }}</a>
                @endcan
                @can('organizations.create')
                    <a class="{{ request()->routeIs('admin.organizations.create') ? 'active' : '' }}"
                        href="{{ route('admin.organizations.create') }}"
                        @if (request()->routeIs('admin.organizations.create')) aria-current="page" @endif>{{ ui('Add organization') }}</a>
                @endcan
                @can('organizations.status')
                    <a class="{{ request()->routeIs('admin.organizations.activation') ? 'active' : '' }}"
                        href="{{ route('admin.organizations.activation') }}"
                        @if (request()->routeIs('admin.organizations.activation')) aria-current="page" @endif>{{ ui('Organization activation and status') }}</a>
                @endcan
                @can('organization-banners.view')
                    <a class="{{ request()->routeIs('admin.organization-banners.*') ? 'active' : '' }}"
                        href="{{ route('admin.organization-banners.index') }}">{{ ui('Organization banners') }}</a>
                @endcan

                @can('organization-objectives.view')
                    <a class="{{ request()->routeIs('admin.organization-objectives.*') ? 'active' : '' }}"
                        href="{{ route('admin.organization-objectives.index') }}">{{ ui('Organization objectives') }}</a>
                @endcan
            </div>
        @endcanany
        @canany(['geography-division.view', 'geography-district.view', 'geography-upazila.view', 'geography-metropolitan.view'])
            <button
                class="side-link has-sub {{ request()->routeIs(['admin.geography.*']) ? 'expanded selected' : '' }}"
                data-target="geo" aria-controls="geo"
                aria-expanded="{{ request()->routeIs(['admin.geography.*']) ? 'true' : 'false' }}"><i
                    class="fa-solid fa-location-dot"></i> {{ ui('Geography and units') }} <i
                    class="fa-solid fa-chevron-down arrow"></i></button>
            <div class="submenu {{ request()->routeIs(['admin.geography.*']) ? '' : 'hidden' }}"
                id="geo">
                @foreach (['division' => 'Division management', 'district' => 'District management', 'upazila' => 'Upazila management', 'metropolitan' => 'Metropolitan management'] as $areaType => $label)
                        @can("geography-{$areaType}.view")
                            <a class="{{ request()->routeIs('admin.geography.*') && request()->route('type') === $areaType ? 'active' : '' }}"
                            href="{{ route('admin.geography.index', $areaType) }}"
                            @if (request()->routeIs('admin.geography.*') && request()->route('type') === $areaType) aria-current="page" @endif>{{ ui($label) }}</a>
                        @endcan
                    @endforeach
                {{-- Temporarily hidden: Organization unit management & Unit hierarchy and parent mapping
                @can('units.view')
                    <a class="{{ request()->routeIs('admin.units.index') ? 'active' : '' }}"
                        href="{{ route('admin.units.index') }}"
                        @if (request()->routeIs('admin.units.index')) aria-current="page" @endif>{{ ui('Organization unit management') }}</a><a
                        class="{{ request()->routeIs('admin.units.hierarchy') ? 'active' : '' }}"
                        href="{{ route('admin.units.hierarchy') }}"
                        @if (request()->routeIs('admin.units.hierarchy')) aria-current="page" @endif>{{ ui('Unit hierarchy and parent mapping') }}</a>
                @endcan
                --}}
            </div>
        @endcanany
        @canany(['users.view', 'users.create', 'users.assign-roles', 'roles.view', 'permissions.view'])
        <button
            class="side-link has-sub {{ request()->routeIs(['admin.users.*', 'admin.roles.*', 'admin.permissions.*', 'admin.user-roles.*']) ? 'expanded selected' : '' }}"
            data-target="users" aria-controls="users"
            aria-expanded="{{ request()->routeIs(['admin.users.*', 'admin.roles.*', 'admin.permissions.*', 'admin.user-roles.*']) ? 'true' : 'false' }}"><i
                class="fa-solid fa-user-group"></i> {{ ui('ব্যবহারকারী ও ভূমিকা') }} <i
                class="fa-solid fa-chevron-down arrow"></i></button>
        <div class="submenu {{ request()->routeIs(['admin.users.*', 'admin.roles.*', 'admin.permissions.*', 'admin.user-roles.*']) ? '' : 'hidden' }}"
            id="users">
            @can('users.view')
                <a class="{{ request()->routeIs('admin.users.index') ? 'active' : '' }}"
                    href="{{ route('admin.users.index') }}"
                    @if (request()->routeIs('admin.users.index')) aria-current="page" @endif>{{ ui('User List — ব্যবহারকারী তালিকা') }}</a>
            @endcan
            @can('users.create')
                <a class="{{ request()->routeIs('admin.users.create') ? 'active' : '' }}"
                    href="{{ route('admin.users.create') }}"
                    @if (request()->routeIs('admin.users.create')) aria-current="page" @endif>{{ ui('Create User — নতুন ব্যবহারকারী') }}</a>
            @endcan
            @can('users.assign-roles')
                <a class="{{ request()->routeIs('admin.user-roles.*') ? 'active' : '' }}"
                    href="{{ route('admin.user-roles.index') }}"
                    @if (request()->routeIs('admin.user-roles.*')) aria-current="page" @endif>{{ ui('Edit User & Assign Role') }}</a>
            @endcan
            @can('roles.view')
                <a class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"
                    href="{{ route('admin.roles.index') }}"
                    @if (request()->routeIs('admin.roles.*')) aria-current="page" @endif>{{ ui('Role Management') }}</a>
            @endcan
            @can('permissions.view')
                <a class="{{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}"
                    href="{{ route('admin.permissions.index') }}"
                    @if (request()->routeIs('admin.permissions.*')) aria-current="page" @endif>{{ ui('Permission Management') }}</a>
            @endcan
        </div>
        @endcanany

        @if (system_feature_enabled('membership'))
            @php
                $menuScreens = collect(\App\Http\Controllers\Admin\MemberController::SCREENS)->only([
                    // 'directory', // কেন্দ্রীয় ব্যক্তি তালিকা (মেনু বন্ধ রাখা হয়েছে)
                    'person-create',
                    // 'person-profile', // ব্যক্তির প্রোফাইলের বিস্তারিত
                    // 'person-edit', // ব্যক্তির প্রোফাইল সম্পাদনা
                    'memberships',
                    // 'member-details', // সদস্যের তথ্য ও ইতিহাস (সদস্য নির্বাচন ছাড়া খোলা যায় না, তাই এখন বন্ধ)
                    // 'documents', // সদস্যের নথি ব্যবস্থাপনা (মেনু বন্ধ; তালিকার ফোল্ডার আইকন থেকে খোলে)
                    // 'verification', // সদস্য অনুসন্ধান ও যাচাই (মেনু বন্ধ রাখা হয়েছে)
                ]);
                // member.show (profile) belongs to this group, so it stays open there
                $memberMenuRoutes = ['admin.member.*', 'admin.members.*', 'admin.memberships.index', 'admin.memberships.show', 'admin.memberships.documents', 'admin.memberships.verification'];
            @endphp
            @canany([...$menuScreens->pluck('permission')->all(), 'members.view'])
                <button
                    class="side-link has-sub {{ request()->routeIs($memberMenuRoutes) ? 'expanded selected' : '' }}"
                    data-target="member" aria-controls="member"
                    aria-expanded="{{ request()->routeIs($memberMenuRoutes) ? 'true' : 'false' }}"><i
                        class="fa-regular fa-address-card"></i> {{ ui('সদস্য ও ব্যক্তিগত তথ্য') }} <i
                        class="fa-solid fa-chevron-down arrow"></i></button>
                <div class="submenu {{ request()->routeIs($memberMenuRoutes) ? '' : 'hidden' }}"
                    id="member">
                    @can('members.view')
                        <a class="{{ request()->routeIs(['admin.members.*', 'admin.member.show']) ? 'active' : '' }}"
                            href="{{ route('admin.members.index') }}"
                            @if (request()->routeIs(['admin.members.*', 'admin.member.show'])) aria-current="page" @endif>{{ ui('Registered member list') }}</a>
                    @endcan
                    @foreach ($menuScreens as $menuScreen)
                        @can($menuScreen['permission'])
                            @php($isActiveScreen = request()->routeIs('admin.' . $menuScreen['route']) || ($menuScreen['route'] === 'memberships.index' && request()->routeIs(['admin.memberships.show', 'admin.memberships.documents'])))
                            <a class="{{ $isActiveScreen ? 'active' : '' }}"
                                href="{{ route('admin.' . $menuScreen['route'], str_contains($menuScreen['path'], '{person}') ? ['person' => 1] : []) }}"
                                @if ($isActiveScreen) aria-current="page" @endif>{{ ui($menuScreen['title']) }}</a>
                        @endcan
                    @endforeach
                </div>
            @endcanany
        @endif
        @if (system_feature_enabled('membership'))
            {{-- the review page (membership-applications.show) belongs to the approval list item --}}
            @php($approvalMenuRoutes = ['admin.membership-applications.index', 'admin.membership-applications.show', 'admin.membership-applications.decision', 'admin.membership-applications.bulk', 'admin.membership-applications.update', 'admin.membership-payments.*', 'admin.memberships.status', 'admin.member-requests.*'])
            @php($menuScreens = collect(\App\Http\Controllers\Admin\MemberController::SCREENS)->only(['applications', 'payments', /* 'approval', */ /* 'membership-status' */]))
            @canany([...$menuScreens->pluck('permission')->all(), 'member-requests.view'])
                <button
                    class="side-link has-sub {{ request()->routeIs($approvalMenuRoutes) ? 'expanded selected' : '' }}"
                    data-target="approval" aria-controls="approval"
                    aria-expanded="{{ request()->routeIs($approvalMenuRoutes) ? 'true' : 'false' }}"><i
                        class="fa-regular fa-address-card"></i> {{ ui('সদস্যপদ অনুমোদন') }} <i
                        class="fa-solid fa-chevron-down arrow"></i></button>
                <div class="submenu {{ request()->routeIs($approvalMenuRoutes) ? '' : 'hidden' }}"
                    id="approval">
                    @foreach ($menuScreens as $menuScreen)
                        @can($menuScreen['permission'])
                            @php($isActiveScreen = request()->routeIs('admin.' . $menuScreen['route']) || ($menuScreen['route'] === 'membership-applications.index' && request()->routeIs(['admin.membership-applications.show', 'admin.membership-applications.decision'])))
                            <a class="{{ $isActiveScreen ? 'active' : '' }}"
                                href="{{ route('admin.' . $menuScreen['route'], str_contains($menuScreen['path'], '{person}') ? ['person' => 1] : []) }}"
                                @if ($isActiveScreen) aria-current="page" @endif>{{ ui($menuScreen['title']) }}</a>
                        @endcan
                    @endforeach
                    @can('member-requests.view')
                        <a class="{{ request()->routeIs('admin.member-requests.*') ? 'active' : '' }}"
                            href="{{ route('admin.member-requests.index') }}"
                            @if (request()->routeIs('admin.member-requests.*')) aria-current="page" @endif>{{ ui('Member service requests') }}</a>
                    @endcan
                </div>
            @endcanany
        @endif

        @if (system_feature_enabled('committee'))
            @canany(['committee-members.view', 'committee-applications.view', 'committees.view', 'committees.create', 'committee-types.view', 'committee-levels.view', 'committee-designations.view'])
                @php($committeeRoutes = ['admin.committee-types.*', 'admin.committee-levels.*', 'admin.committee-designations.*', 'admin.committees.*'])
                <button class="side-link has-sub {{ request()->routeIs($committeeRoutes) ? 'expanded selected' : '' }}"
                    data-target="committee" aria-controls="committee"
                    aria-expanded="{{ request()->routeIs($committeeRoutes) ? 'true' : 'false' }}"><i
                        class="fa-regular fa-clipboard"></i>
                    {{ ui('কমিটি ব্যবস্থাপনা') }} <i class="fa-solid fa-chevron-down arrow"></i></button>
                <div class="submenu {{ request()->routeIs($committeeRoutes) ? '' : 'hidden' }}" id="committee">
                    @can('committees.view')
                        <a class="{{ request()->routeIs(['admin.committees.index', 'admin.committees.show', 'admin.committees.edit']) ? 'active' : '' }}"
                            href="{{ route('admin.committees.index') }}"
                            @if (request()->routeIs(['admin.committees.index', 'admin.committees.show', 'admin.committees.edit'])) aria-current="page" @endif>কমিটির তালিকা</a>
                    @endcan
                    @can('committees.create')
                        <a class="{{ request()->routeIs('admin.committees.create') ? 'active' : '' }}"
                            href="{{ route('admin.committees.create') }}"
                            @if (request()->routeIs('admin.committees.create')) aria-current="page" @endif>নতুন কমিটি তৈরি</a>
                    @endcan
                    @can('committees.view')
                        <a class="{{ request()->routeIs('admin.committees.approvals') ? 'active' : '' }}"
                            href="{{ route('admin.committees.approvals') }}"
                            @if (request()->routeIs('admin.committees.approvals')) aria-current="page" @endif>কমিটির অনুমোদন</a>
                    @endcan
                    @can('committee-members.view')
                        <a class="{{ request()->routeIs('admin.committees.members.index') ? 'active' : '' }}"
                            href="{{ route('admin.committees.members.index') }}"
                            @if (request()->routeIs('admin.committees.members.index')) aria-current="page" @endif>কমিটির সদস্য তালিকা</a>
                    @endcan
                    @can('committee-applications.view')
                        <a class="{{ request()->routeIs('admin.committees.member-applications.*') ? 'active' : '' }}"
                            href="{{ route('admin.committees.member-applications.index') }}"
                            @if (request()->routeIs('admin.committees.member-applications.*')) aria-current="page" @endif>সদস্য আবেদন তালিকা</a>
                    @endcan
                    @can('committee-types.view')
                        <a class="{{ request()->routeIs('admin.committee-types.*') ? 'active' : '' }}"
                            href="{{ route('admin.committee-types.index') }}"
                            @if (request()->routeIs('admin.committee-types.*')) aria-current="page" @endif>{{ ui('Committee types') }}</a>
                    @endcan
                    @can('committee-levels.view')
                        <a class="{{ request()->routeIs('admin.committee-levels.*') ? 'active' : '' }}"
                            href="{{ route('admin.committee-levels.index') }}"
                            @if (request()->routeIs('admin.committee-levels.*')) aria-current="page" @endif>সাংগঠনিক স্তর</a>
                    @endcan
                    @can('committee-designations.view')
                        <a class="{{ request()->routeIs('admin.committee-designations.*') ? 'active' : '' }}"
                            href="{{ route('admin.committee-designations.index') }}"
                            @if (request()->routeIs('admin.committee-designations.*')) aria-current="page" @endif>কমিটির পদবি</a>
                    @endcan
                </div>
            @endcanany
        @endif

        {{-- STATIC MENU (placeholder link "#", no page yet) - hidden for now. Remove this comment to show it again: fees
        @if (system_feature_enabled('accounting'))
            <button class="side-link has-sub" data-target="fees"><i class="fa-regular fa-credit-card"></i>
                {{ ui('ফি ও পেমেন্ট ব্যবস্থাপনা') }} <i class="fa-solid fa-chevron-down arrow"></i></button>
            <div class="submenu hidden" id="fees"><a href="#">{{ ui('পেমেন্ট তালিকা') }}</a></div>
        @endif
        --}}

        {{-- STATIC MENU (placeholder link "#", no page yet) - hidden for now. Remove this comment to show it again: accounts
        @if (system_feature_enabled('accounting'))
            <button class="side-link has-sub" data-target="accounts"><i class="fa-solid fa-file-invoice-dollar"></i>
                {{ ui('কেন্দ্রীয় হিসাব ও তহবিল') }} <i class="fa-solid fa-chevron-down arrow"></i></button>
            <div class="submenu hidden" id="accounts"><a href="#">{{ ui('আর্থিক বিবরণী') }}</a></div>
        @endif
        --}}

        {{-- STATIC MENU (placeholder link "#", no page yet) - hidden for now. Remove this comment to show it again: services
        @if (system_feature_enabled('services') || system_feature_enabled('complaints'))
            <button class="side-link has-sub" data-target="services"><i class="fa-regular fa-file-lines"></i>
                {{ ui('সেবা ও অভিযোগ') }} <i class="fa-solid fa-chevron-down arrow"></i></button>
            <div class="submenu hidden" id="services">
                @if (system_feature_enabled('complaints'))
                    <a href="#">{{ ui('অভিযোগ তালিকা') }}</a>
                @endif
            </div>
        @endif
        --}}

        {{-- STATIC MENU (placeholder link "#", no page yet) - hidden for now. Remove this comment to show it again: events
        @if (system_feature_enabled('events'))
            <button class="side-link has-sub" data-target="events"><i class="fa-regular fa-calendar-days"></i>
                {{ ui('ইভেন্ট ব্যবস্থাপনা') }} <i class="fa-solid fa-chevron-down arrow"></i></button>
            <div class="submenu hidden" id="events"><a href="#">{{ ui('ইভেন্ট তালিকা') }}</a></div>
        @endif
        --}}

        @if (system_feature_enabled('public_website'))
            @php($websiteTypes = \App\Models\WebsiteItem::viewableTypes())
            @canany([...array_map(\App\Models\WebsiteItem::viewPermission(...), array_keys(\App\Models\WebsiteItem::TYPES)), 'oath-contents.view', 'news.view', 'notices.view', 'notice-banners.view', 'notice-categories.view', 'publications-link.view', 'events.view', 'membership-guideline-banners.view', 'membership-types.view', 'membership-steps.view', 'membership-eligibilities.view', 'membership-documents.view', 'membership-fees.view', 'membership-responsibilities.view', 'membership-instructions.view', 'verify-member-banners.view', 'verification-ways.view', 'verification-importances.view', 'verify-steps.view', 'contact-banners.view', 'contacts.view', 'contact-messages.view'])
                <button
                    class="side-link has-sub {{ request()->routeIs('admin.website-items.*', 'admin.contact-messages.*', 'admin.contacts.*', 'admin.contact-banners.*', 'admin.verify-member-banners.*', 'admin.verify-steps.*', 'admin.verification-importances.*', 'admin.news.*', 'admin.verification-ways.*', 'admin.notices.*', 'admin.notice-banners.*', 'admin.notice-categories.*', 'admin.publications-link.*', 'admin.publication-banners.*', 'admin.publications.*', 'admin.publication-categories.*', 'admin.publication-subscribers.*', 'admin.events.*', 'admin.membership-guideline-banners.*', 'admin.membership-guidelines.*', 'admin.membership-types.*', 'admin.guideline-steps.*', 'admin.guideline-eligibilities.*', 'admin.guideline-documents.*', 'admin.guideline-fees.*', 'admin.guideline-responsibilities.*', 'admin.guideline-instructions.*') ? 'expanded selected' : '' }}"
                    data-target="website" aria-controls="website"
                    aria-expanded="{{ request()->routeIs('admin.website-items.*', 'admin.contact-messages.*', 'admin.contacts.*', 'admin.contact-banners.*', 'admin.news.*', 'admin.verify-member-banners.*', 'admin.verify-steps.*', 'admin.verification-importances.*', 'admin.verification-ways.*', 'admin.notices.*', 'admin.notice-banners.*', 'admin.notice-categories.*', 'admin.publications-link.*', 'admin.publication-banners.*', 'admin.publications.*', 'admin.publication-categories.*', 'admin.publication-subscribers.*', 'admin.events.*', 'admin.membership-guideline-banners.*', 'admin.membership-guidelines.*', 'admin.membership-types.*', 'admin.guideline-steps.*', 'admin.guideline-eligibilities.*', 'admin.guideline-documents.*', 'admin.guideline-fees.*', 'admin.guideline-responsibilities.*', 'admin.guideline-instructions.*') ? 'true' : 'false' }}"><i
                        class="fa-solid fa-globe"></i> {{ ui('Website') }} <i
                        class="fa-solid fa-chevron-down arrow"></i></button>
                <div class="submenu {{ request()->routeIs('admin.website-items.*', 'admin.contact-messages.*', 'admin.contacts.*', 'admin.contact-banners.*', 'admin.news.*', 'admin.notices.*', 'admin.notice-banners.*', 'admin.notice-categories.*', 'admin.publication-banners.*', 'admin.publications.*', 'admin.publication-categories.*', 'admin.publication-subscribers.*', 'admin.publications-link.*', 'admin.events.*', 'admin.membership-guideline-banners.*', 'admin.membership-guidelines.*', 'admin.membership-types.*', 'admin.guideline-steps.*', 'admin.guideline-eligibilities.*', 'admin.guideline-documents.*', 'admin.guideline-fees.*', 'admin.guideline-responsibilities.*', 'admin.guideline-instructions.*', 'admin.oath-contents.*') ? '' : 'hidden' }}"
                    id="website">
                    @foreach ($websiteTypes as $kind => $label)
                        <a class="{{ request()->routeIs('admin.website-items.*') && request('type', 'banner') === $kind ? 'active' : '' }}"
                            href="{{ route('admin.website-items.index', ['type' => $kind]) }}">{{ ui($label) }}</a>
                    @endforeach

                    @can('oath-contents.view')
                        <a class="{{ request()->routeIs('admin.oath-contents.*') ? 'active' : '' }}"
                            href="{{ route('admin.oath-contents.index') }}">{{ ui('Oath content') }}</a>
                    @endcan
                    @can('news.view')
                        <a class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}"
                            href="{{ route('admin.news.index') }}">{{ ui('News') }}</a>
                    @endcan
                    {{-- নোটিশ বোর্ড (nested submenu) --}}
                    @canany(['notices.view', 'notice-banners.view', 'notice-categories.view'])
                        @php($noticeRoutes = ['admin.notices.*', 'admin.notice-banners.*', 'admin.notice-categories.*'])
                        <button class="side-link has-sub {{ request()->routeIs($noticeRoutes) ? 'expanded selected' : '' }}"
                            data-target="noticeBoard" aria-controls="noticeBoard"
                            aria-expanded="{{ request()->routeIs($noticeRoutes) ? 'true' : 'false' }}"><i
                                class="fa-regular fa-clipboard"></i> {{ ui('নোটিশ বোর্ড') }} <i
                                class="fa-solid fa-chevron-down arrow"></i></button>
                        <div class="submenu {{ request()->routeIs($noticeRoutes) ? '' : 'hidden' }}" id="noticeBoard">
                            @can('notices.view')
                                <a class="{{ request()->routeIs('admin.notices.*') ? 'active' : '' }}"
                                    href="{{ route('admin.notices.index') }}">{{ ui('Notices') }}</a>
                            @endcan
                            @can('notice-banners.view')
                                <a class="{{ request()->routeIs('admin.notice-banners.*') ? 'active' : '' }}"
                                    href="{{ route('admin.notice-banners.index') }}">{{ ui('Notice banners') }}</a>
                            @endcan
                            @can('notice-categories.view')
                                <a class="{{ request()->routeIs('admin.notice-categories.*') ? 'active' : '' }}"
                                    href="{{ route('admin.notice-categories.index') }}">{{ ui('Notice categories') }}</a>
                            @endcan
                        </div>
                    @endcanany
                    {{-- পত্রিকা ও প্রকাশনা (nested submenu) --}}
                    {{-- @canany(['publication-banners.view', 'publications.view', 'publication-categories.view', 'publication-subscribers.view'])
                        @php($publicationRoutes = ['admin.publication-banners.*', 'admin.publications.*', 'admin.publication-categories.*', 'admin.publication-subscribers.*'])
                        <button
                            class="side-link has-sub {{ request()->routeIs($publicationRoutes) ? 'expanded selected' : '' }}"
                            data-target="publicationMenu" aria-controls="publicationMenu"
                            aria-expanded="{{ request()->routeIs($publicationRoutes) ? 'true' : 'false' }}"><i
                                class="fa-regular fa-newspaper"></i> {{ ui('পত্রিকা ও প্রকাশনা') }} <i
                                class="fa-solid fa-chevron-down arrow"></i></button>
                        <div class="submenu {{ request()->routeIs($publicationRoutes) ? '' : 'hidden' }}"
                            id="publicationMenu">
                            @can('publication-banners.view')
                                <a class="{{ request()->routeIs('admin.publication-banners.*') ? 'active' : '' }}"
                                    href="{{ route('admin.publication-banners.index') }}">{{ ui('Publication banners') }}</a>
                            @endcan
                            @can('publications.view')
                                <a class="{{ request()->routeIs('admin.publications.*') ? 'active' : '' }}"
                                    href="{{ route('admin.publications.index') }}">{{ ui('Publications') }}</a>
                            @endcan
                            @can('publication-categories.view')
                                <a class="{{ request()->routeIs('admin.publication-categories.*') ? 'active' : '' }}"
                                    href="{{ route('admin.publication-categories.index') }}">{{ ui('Publication categories') }}</a>
                            @endcan
                            @can('publication-subscribers.view')
                                <a class="{{ request()->routeIs('admin.publication-subscribers.*') ? 'active' : '' }}"
                                    href="{{ route('admin.publication-subscribers.index') }}">{{ ui('Publication subscribers') }}</a>
                            @endcan
                        </div>
                    @endcanany --}}
                    @can('publications-link.view')
                        <a class="{{ request()->routeIs('admin.publications-link.*') ? 'active' : '' }}"
                            href="{{ route('admin.publications-link.index') }}">{{ ui('Publication link') }}</a>
                    @endcan
                    @can('events.view')
                        <a class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}"
                            href="{{ route('admin.events.index') }}">{{ ui('Events') }}</a>
                    @endcan



                    @canany(['membership-guideline-banners.view', 'membership-types.view', 'membership-steps.view',
                        'membership-eligibilities.view', 'membership-documents.view', 'membership-fees.view',
                        'membership-responsibilities.view', 'membership-instructions.view'])
                        @php($guidelineRoutes = ['admin.membership-guideline-banners.*', 'admin.membership-types.*', 'admin.guideline-steps.*', 'admin.guideline-eligibilities.*', 'admin.guideline-documents.*', 'admin.guideline-fees.*', 'admin.guideline-responsibilities.*', 'admin.guideline-instructions.*'])
                        <button
                            class="side-link has-sub {{ request()->routeIs($guidelineRoutes) ? 'expanded selected' : '' }}"
                            data-target="membershipGuideline" aria-controls="membershipGuideline"
                            aria-expanded="{{ request()->routeIs($guidelineRoutes) ? 'true' : 'false' }}"><i
                                class="fa-solid fa-list-check"></i> {{ ui('সদস্য হওয়ার নিয়মাবলি') }} <i
                                class="fa-solid fa-chevron-down arrow"></i></button>
                        <div class="submenu {{ request()->routeIs($guidelineRoutes) ? '' : 'hidden' }}"
                            id="membershipGuideline">
                            @can('membership-guideline-banners.view')
                                <a class="{{ request()->routeIs('admin.membership-guideline-banners.*') ? 'active' : '' }}"
                                    href="{{ route('admin.membership-guideline-banners.index') }}">{{ ui('Membership guideline banners') }}</a>
                            @endcan
                            @can('membership-types.view')
                                <a class="{{ request()->routeIs('admin.membership-types.*') ? 'active' : '' }}"
                                    href="{{ route('admin.membership-types.index') }}">{{ ui('Membership types') }}</a>
                            @endcan
                            @can('membership-steps.view')
                                <a class="{{ request()->routeIs('admin.guideline-steps.*') ? 'active' : '' }}"
                                    href="{{ route('admin.guideline-steps.index') }}">{{ ui('Membership steps') }}</a>
                            @endcan
                            @can('membership-eligibilities.view')
                                <a class="{{ request()->routeIs('admin.guideline-eligibilities.*') ? 'active' : '' }}"
                                    href="{{ route('admin.guideline-eligibilities.index') }}">{{ ui('Membership eligibilities') }}</a>
                            @endcan
                            @can('membership-documents.view')
                                <a class="{{ request()->routeIs('admin.guideline-documents.*') ? 'active' : '' }}"
                                    href="{{ route('admin.guideline-documents.index') }}">{{ ui('Membership documents') }}</a>
                            @endcan
                            @can('membership-fees.view')
                                <a class="{{ request()->routeIs('admin.guideline-fees.*') ? 'active' : '' }}"
                                    href="{{ route('admin.guideline-fees.index') }}">{{ ui('Membership fees') }}</a>
                            @endcan
                            @can('membership-responsibilities.view')
                                <a class="{{ request()->routeIs('admin.guideline-responsibilities.*') ? 'active' : '' }}"
                                    href="{{ route('admin.guideline-responsibilities.index') }}">{{ ui('Membership responsibilities') }}</a>
                            @endcan
                            @can('membership-instructions.view')
                                <a class="{{ request()->routeIs('admin.guideline-instructions.*') ? 'active' : '' }}"
                                    href="{{ route('admin.guideline-instructions.index') }}">{{ ui('Membership instructions') }}</a>
                            @endcan
                        </div>
                    @endcanany
                    @canany(['verify-member-banners.view', 'verification-ways.view', 'verification-importances.view',
                        'verify-steps.view'])
                        @php($verificationRoutes = ['admin.verify-member-banners.*', 'admin.verification-ways.*', 'admin.verification-importances.*', 'admin.verify-steps.*'])

                        <button
                            class="side-link has-sub {{ request()->routeIs($verificationRoutes) ? 'expanded selected' : '' }}"
                            data-target="verificationMenu" aria-controls="verificationMenu"
                            aria-expanded="{{ request()->routeIs($verificationRoutes) ? 'true' : 'false' }}">
                            <i class="fa-solid fa-user-check"></i> {{ ui('সদস্য যাচাই') }}
                            <i class="fa-solid fa-chevron-down arrow"></i>
                        </button>

                        <div class="submenu {{ request()->routeIs($verificationRoutes) ? '' : 'hidden' }}"
                            id="verificationMenu">

                            @can('verify-member-banners.view')
                                <a class="{{ request()->routeIs('admin.verify-member-banners.*') ? 'active' : '' }}"
                                    href="{{ route('admin.verify-member-banners.index') }}">
                                    {{ ui('Verify member banners') }}
                                </a>
                            @endcan

                            @can('verification-ways.view')
                                <a class="{{ request()->routeIs('admin.verification-ways.*') ? 'active' : '' }}"
                                    href="{{ route('admin.verification-ways.index') }}">
                                    {{ ui('Verification ways') }}
                                </a>
                            @endcan
                            @can('verify-steps.view')
                                <a class="{{ request()->routeIs('admin.verify-steps.*') ? 'active' : '' }}"
                                    href="{{ route('admin.verify-steps.index') }}">
                                    {{ ui('Verify steps') }}
                                </a>
                            @endcan
                            @can('verification-importances.view')
                                <a class="{{ request()->routeIs('admin.verification-importances.*') ? 'active' : '' }}"
                                    href="{{ route('admin.verification-importances.index') }}">
                                    {{ ui('Verification importance') }}
                                </a>
                            @endcan

                        </div>
                    @endcanany






                    {{-- যোগাযোগ (nested submenu) --}}
                    @canany(['contact-banners.view', 'contacts.view', 'contact-messages.view'])
                        @php($contactRoutes = ['admin.contact-banners.*', 'admin.contacts.*', 'admin.contact-messages.*'])
                        <button class="side-link has-sub {{ request()->routeIs($contactRoutes) ? 'expanded selected' : '' }}"
                            data-target="contactMenu" aria-controls="contactMenu"
                            aria-expanded="{{ request()->routeIs($contactRoutes) ? 'true' : 'false' }}"><i
                                class="fa-regular fa-envelope"></i> {{ ui('যোগাযোগ') }} <i
                                class="fa-solid fa-chevron-down arrow"></i></button>
                        <div class="submenu {{ request()->routeIs($contactRoutes) ? '' : 'hidden' }}" id="contactMenu">
                            @can('contact-banners.view')
                                <a class="{{ request()->routeIs('admin.contact-banners.*') ? 'active' : '' }}"
                                    href="{{ route('admin.contact-banners.index') }}">{{ ui('Contact banners') }}</a>
                            @endcan
                            @can('contacts.view')
                                <a class="{{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}"
                                    href="{{ route('admin.contacts.index') }}">{{ ui('Contacts') }}</a>
                            @endcan
                            @can('contact-messages.view')
                                <a class="{{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}"
                                    href="{{ route('admin.contact-messages.index') }}">{{ ui('Contact messages') }}</a>
                            @endcan
                        </div>
                    @endcanany
                    @can('website.create')
                        @if ($websiteTypes)
                            <a href="{{ route('admin.website-items.create', ['type' => array_key_first($websiteTypes)]) }}">{{ ui('Add website content') }}</a>
                        @endif
                    @endcan
                </div>
            @endcanany
        @endif
        {{-- STATIC MENU (placeholder link "#", no page yet) - hidden for now. Remove this comment to show it again: reports
        <button class="side-link has-sub" data-target="reports"><i class="fa-solid fa-book-open"></i>
            {{ ui('রিপোর্ট ও বিশ্লেষণ') }} <i class="fa-solid fa-chevron-down arrow"></i></button>
        <div class="submenu hidden" id="reports"><a href="#">{{ ui('রিপোর্ট তালিকা') }}</a></div>
        --}}
        @canany(['settings.view', 'settings.edit', 'translations.view', 'professions.view', 'designations.view'])
            <button
                class="side-link has-sub {{ request()->routeIs(['admin.settings.*', 'admin.translations.*', 'admin.professions.*', 'admin.designations.*']) ? 'expanded selected' : '' }}"
                data-target="settings" aria-controls="settings"
                aria-expanded="{{ request()->routeIs(['admin.settings.*', 'admin.translations.*', 'admin.professions.*', 'admin.designations.*']) ? 'true' : 'false' }}"><i
                    class="fa-solid fa-gear"></i> {{ ui('সিস্টেম সেটিংস') }} <i
                    class="fa-solid fa-chevron-down arrow"></i></button>
            <div class="submenu {{ request()->routeIs(['admin.settings.*', 'admin.translations.*', 'admin.professions.*', 'admin.designations.*']) ? '' : 'hidden' }}"
                id="settings">
                @can('settings.view')
                    <a href="{{ route('admin.settings.index') }}"
                        @if (request()->routeIs('admin.settings.index')) aria-current="page" @endif
                        class="{{ request()->routeIs('admin.settings.index') ? 'active' : '' }}">সাধারণ সেটিংস</a>
                @endcan
                @can('settings.edit')
                    <a href="{{ route('admin.settings.edit') }}"
                        @if (request()->routeIs('admin.settings.edit')) aria-current="page" @endif
                        class="{{ request()->routeIs('admin.settings.edit') ? 'active' : '' }}">সেটিংস সম্পাদনা</a>
                @endcan
                @can('professions.view')
                    <a class="{{ request()->routeIs('admin.professions.*') ? 'active' : '' }}"
                        href="{{ route('admin.professions.index') }}"
                        @if (request()->routeIs('admin.professions.*')) aria-current="page" @endif>{{ ui('Professions') }}</a>
                @endcan
                @can('designations.view')
                    <a class="{{ request()->routeIs('admin.designations.*') ? 'active' : '' }}"
                        href="{{ route('admin.designations.index') }}"
                        @if (request()->routeIs('admin.designations.*')) aria-current="page" @endif>{{ ui('Designations') }}</a>
                @endcan

                @can('translations.view')
                    <a class="{{ request()->routeIs('admin.translations.*') ? 'active' : '' }}"
                        href="{{ route('admin.translations.index') }}"
                        @if (request()->routeIs('admin.translations.*')) aria-current="page" @endif>{{ ui('Language keywords') }}</a>
                @endcan
            </div>
        @endcanany
    </nav>
    <div class="sidebar-bottom"><i class="fa-solid fa-book-open"></i>
        <div>{{ $systemSettings['system_name'] }}<br>v1.0.0 (Laravel 13)</div>
    </div>
</aside>
<style>
    .sidebar .submenu a::before {
        content: "\2022" !important;
    }
</style>
