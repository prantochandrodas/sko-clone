@extends('layouts.admin')
@section('title',$member->displayName())
@section('content')
<div class="md-page" data-no-translate>
@include('admin.design.hero',['title'=>'Registered member details','section'=>'Members and personal information','subtitle'=>'শিক্ষক-কর্মচারীর ঐক্য, অধিকার ও কল্যাণ','icon'=>'fa-user'])
<div class="md-toolbar"><a class="md-button" href="{{ route('admin.members.index') }}">{{ ui('Back to list') }}</a><div class="md-actions">
@can('members.print')<a class="md-button" target="_blank" href="{{ route('admin.members.show.print',$member) }}">{{ ui('Print') }}</a>@endcan
@can('members.pdf')<a class="md-button" href="{{ route('admin.members.show.pdf',$member) }}">{{ ui('Download PDF') }}</a>@endcan
</div></div>
@include('admin.members.profile')
</div>
@include('admin.members.assets')
@endsection
