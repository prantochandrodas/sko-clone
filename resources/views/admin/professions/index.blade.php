@extends('layouts.admin')
@section('title', ui('Professions'))
@section('content')
<div class="design-page" data-no-translate>
@include('admin.design.hero', ['title'=>'Professions','section'=>'Members and personal information','subtitle'=>'Manage professions in Bangla and English','icon'=>'fa-briefcase'])
<form class="design-toolbar" method="GET" action="{{ route('admin.professions.index') }}"><input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
<input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search name') }}" aria-label="{{ ui('Search') }}">
<button class="design-button">{{ ui('Search') }}</button>
<a class="design-button light" href="{{ route('admin.professions.index') }}">{{ ui('Reset') }}</a>
@can('professions.create')
<a class="design-button green" href="{{ route('admin.professions.create') }}">+ {{ ui('Add profession') }}</a>
@endcan
</form>
<section class="panel"><div class="design-table-wrap"><table class="design-table">
<thead><tr><th>#</th><th>{{ ui('Name (Bangla)') }}</th><th>{{ ui('Name (English)') }}</th><th>{{ ui('Actions') }}</th></tr></thead>
<tbody>@forelse($professions as $profession)
<tr><td>{{ system_number($professions->firstItem()+$loop->index) }}</td><td>{{ $profession->name_bn }}</td><td>{{ $profession->name_en }}</td><td><div class="design-actions">
@can('professions.edit')
<a href="{{ route('admin.professions.edit',$profession) }}" title="{{ ui('Edit') }}"><i class="fa-solid fa-pen-to-square"></i></a>
@endcan
@can('professions.delete')
<form method="POST" action="{{ route('admin.professions.destroy',$profession) }}" data-confirm="{{ ui('Delete this record?') }}">@csrf @method('DELETE')<button class="danger" title="{{ ui('Delete') }}"><i class="fa-solid fa-trash-can"></i></button></form>
@endcan
</div></td></tr>
@empty<tr><td colspan="4" class="design-empty">{{ ui('No records found') }}</td></tr>@endforelse
</tbody></table></div><div class="design-pagination">{{ pagination_links($professions) }}</div></section>
</div>
@include('admin.design.assets')
@endsection
