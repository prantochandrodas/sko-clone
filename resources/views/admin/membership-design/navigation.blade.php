@php($approvalSection = in_array($screen, ['applications', 'application-review', 'payments', 'approval', 'membership-status']))
<nav class="md-tabs md-top-tabs" aria-label="{{ ui('Membership sections') }}">
    @foreach ($approvalSection ? ['membership-applications.index' => ['Application list', 'fa-list'], 'membership-applications.decision' => ['Approval', 'fa-circle-check'], 'memberships.status' => ['Membership status', 'fa-calendar-check'], 'membership-payments.index' => ['Payment verification', 'fa-wallet'], 'membership-applications.show' => ['Application review', 'fa-clipboard-check'], 'memberships.index' => ['Membership list', 'fa-users']] : ['member.index' => ['Central Person Directory', 'fa-users'], 'member.create' => ['Add Member', 'fa-user-plus'], 'memberships.index' => ['Member Management', 'fa-user-group'], 'membership-applications.index' => ['Membership Approval', 'fa-id-card'], 'memberships.verification' => ['Member Verification', 'fa-user-check'], 'memberships.documents' => ['Member documents', 'fa-folder-open']] as $routeName => [$label, $icon])
        @php($target = collect($screens)->firstWhere('route', $routeName))
        @can($target['permission'])
            <a class="{{ request()->routeIs('admin.' . $routeName) ? 'active' : '' }}"
                href="{{ route('admin.' . $routeName, str_contains($target['path'], '{person}') ? $selected['id'] : []) }}"
                @if (request()->routeIs('admin.' . $routeName)) aria-current="page" @endif><i
                    class="fa-solid {{ $icon }}"></i>{{ ui($label) }}</a>
        @endcan
    @endforeach
</nav>
