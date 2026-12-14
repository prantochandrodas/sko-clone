@extends('layouts.admin')
@section('title', ui($profession->exists ? 'Edit profession' : 'Add profession'))
@section('content')
<div class="design-page" data-no-translate>
@include('admin.design.hero', ['title'=>$profession->exists ? 'Edit profession' : 'Add profession','section'=>'Professions','subtitle'=>'Manage professions in Bangla and English','icon'=>'fa-briefcase'])
<section class="panel">
<form method="POST" action="{{ $profession->exists ? route('admin.professions.update',$profession) : route('admin.professions.store') }}">
@csrf
@if($profession->exists) @method('PUT') @endif
<div class="md-form-grid">
@foreach(['name_bn'=>'Name (Bangla)','name_en'=>'Name (English)'] as $field=>$label)
<label class="md-field" for="{{ $field }}">{{ ui($label) }} <em>*</em><input id="{{ $field }}" name="{{ $field }}" value="{{ old($field,$profession->$field) }}" maxlength="150" required>@error($field)<small class="md-error">{{ $message }}</small>@enderror</label>
@endforeach
</div>
<div class="design-toolbar"><button class="design-button green">{{ ui('Save') }}</button>
@can('professions.view')<a class="design-button light" href="{{ route('admin.professions.index') }}">{{ ui('Back to list') }}</a>@endcan
</div>
</form>
</section>
</div>
@include('admin.design.assets')
@push('styles')<link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">@endpush
@endsection
