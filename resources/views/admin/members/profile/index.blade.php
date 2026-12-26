{{-- Person profile page. Variables come from MemberController::personProfile() --}}
@include('admin.members.profile.toolbar')
@include('admin.members.profile.summary-card', ['showMembership' => false])
@include('admin.membership-design.profile-tabs')

<div class="md-profile-grid" id="profile-content">
    {{-- Left: personal information (always visible) --}}
    @include('admin.members.profile.personal-facts')

    {{-- Middle: changes with the selected tab --}}
    <div class="md-stack">
        @if ($tab === 'documents')
            @include('admin.members.profile.documents-tab')
        @elseif ($tab === 'history')
            @include('admin.members.profile.activity-history')
        @elseif ($tab === 'personal')
            @include('admin.members.profile.address')
        @elseif ($tab === 'education')
            <div class="md-two">
                @include('admin.members.profile.education')
                @include('admin.members.profile.profession', ['compact' => false])
            </div>
        @endif

        @if (in_array($tab, ['overview', 'memberships', 'committee'], true))
            @include('admin.members.profile.memberships')
        @endif

        @if (in_array($tab, ['overview', 'committee'], true))
            @include('admin.members.profile.committee')
        @endif

        @if ($tab === 'overview')
            <div class="md-two">
                @include('admin.members.profile.education')
                @include('admin.members.profile.profession', ['compact' => true])
            </div>
        @endif
    </div>

    {{-- Right: documents and history (always visible) --}}
    <aside class="md-stack">
        @include('admin.members.profile.documents-list')
        @include('admin.members.profile.activity-history')
    </aside>
</div>
