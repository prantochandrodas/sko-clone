@php($activeTab = $activeTab ?? 'list')
<div class="cm-tabs-strip">
    @can('committees.view')
        <a class="cm-tab-btn {{ $activeTab === 'list' ? 'active' : '' }}" href="{{ route('admin.committees.index') }}">
            <i class="fa-solid fa-list-ul"></i>
            <span>কমিটির তালিকা<small>(Committee List)</small></span>
        </a>
    @endcan
    @can('committees.create')
        <a class="cm-tab-btn {{ $activeTab === 'create' ? 'active' : '' }}" href="{{ route('admin.committees.create') }}">
            <i class="fa-solid fa-circle-plus"></i>
            <span>নতুন কমিটি তৈরি<small>(Create Committee)</small></span>
        </a>
    @endcan
    @can('committees.view')
        <a class="cm-tab-btn {{ $activeTab === 'approvals' ? 'active' : '' }}" href="{{ route('admin.committees.approvals') }}">
            <i class="fa-regular fa-circle-check"></i>
            <span>কমিটির অনুমোদন<small>(Approval)</small></span>
        </a>
    @endcan
    @can('committee-members.view')
        <a class="cm-tab-btn {{ $activeTab === 'members' ? 'active' : '' }}" href="{{ route('admin.committees.members.index') }}">
            <i class="fa-solid fa-users"></i>
            <span>সদস্য তালিকা<small>(All Members)</small></span>
        </a>
    @endcan
    @can('committee-applications.view')
        <a class="cm-tab-btn {{ $activeTab === 'member-applications' ? 'active' : '' }}" href="{{ route('admin.committees.member-applications.index') }}">
            <i class="fa-solid fa-file-signature"></i>
            <span>সদস্য আবেদন<small>(Applications)</small></span>
        </a>
    @endcan
    @can('committee-types.view')
        <a class="cm-tab-btn" href="{{ route('admin.committee-types.index') }}">
            <i class="fa-solid fa-sitemap"></i>
            <span>কমিটির ধরন<small>(Committee Types)</small></span>
        </a>
    @endcan
    @can('committee-levels.view')
        <a class="cm-tab-btn" href="{{ route('admin.committee-levels.index') }}">
            <i class="fa-solid fa-layer-group"></i>
            <span>সাংগঠনিক স্তর<small>(Levels)</small></span>
        </a>
    @endcan
    @can('committee-designations.view')
        <a class="cm-tab-btn" href="{{ route('admin.committee-designations.index') }}">
            <i class="fa-solid fa-id-badge"></i>
            <span>কমিটির পদবি<small>(Designations)</small></span>
        </a>
    @endcan
</div>
