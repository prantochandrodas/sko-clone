@extends('layouts.admin')
@section('title',ui('Edit Member').' | '.$member->member_code)
@section('content')
<div class="md-page" data-no-translate>
@include('admin.design.hero',['title'=>'Edit Member','section'=>'Members and personal information','subtitle'=>'Update saved member details and organization memberships','icon'=>'fa-user-pen'])
@include('admin.membership-design.person-form',['screen'=>'member-edit'])
</div>
@include('admin.members.assets')
@endsection
