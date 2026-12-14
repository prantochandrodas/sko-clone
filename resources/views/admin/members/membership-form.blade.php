<section class="md-panel" id="member-memberships">
<div class="md-panel-heading"><h2><i class="fa-solid fa-users" aria-hidden="true"></i>{{ ui('Organization & membership') }} <small>({{ ui('Optional') }})</small></h2><button type="button" class="md-button md-primary" data-add-membership><i class="fa-solid fa-plus" aria-hidden="true"></i>{{ ui('Add more') }}</button></div>
<p class="md-muted">{{ ui('Add each organization with its own membership type') }}</p>
<input type="hidden" name="memberships_present" value="1">
@php($membershipRows=old('memberships',isset($member)?$member->organizations->map(fn($organization)=>['organization_id'=>$organization->id,'member_type'=>$organization->pivot->member_type])->all():[['organization_id'=>old('organization_id'),'member_type'=>old('member_type')]]))
@php($membershipRows=is_array($membershipRows)&&count($membershipRows)>0?$membershipRows:[['organization_id'=>null,'member_type'=>null]])
<div data-membership-rows aria-live="polite">
@foreach($membershipRows as $index=>$row)
@include('admin.members.membership-row',['index'=>$index,'row'=>is_array($row)?$row:[]])
@endforeach
</div>
@error('memberships')<small class="md-error">{{ $message }}</small>@enderror
<template id="member-membership-template">@include('admin.members.membership-row',['index'=>'__INDEX__','row'=>[]])</template>
</section>
