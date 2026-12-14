@extends('layouts.admin')
@section('title', ui('Language keywords'))
@section('content')
<div class="design-page" data-no-translate>
@include('admin.design.hero', ['title'=>'Language keywords','section'=>'System settings','icon'=>'fa-language','subtitle'=>'Edit every keyword in Bangla and English'])
<form class="design-toolbar" method="GET"><input type="hidden" name="per_page" value="{{ pagination_per_page() }}"><input name="search" value="{{ $search }}" placeholder="{{ ui('Search keywords') }}"><button class="design-button">{{ ui('Search') }}</button><a class="design-button light" href="{{ route('admin.translations.index') }}">{{ ui('Reset') }}</a></form>
<section class="panel"><div class="design-table-wrap"><table class="design-table"><thead><tr><th>{{ ui('Keyword') }}</th><th>{{ ui('Bangla') }}</th><th>{{ ui('English') }}</th><th>{{ ui('Actions') }}</th></tr></thead><tbody>
@foreach($translations as $translation)
<tr><td><code>{{ $translation->keyword }}</code><small>{{ $translation->group }}</small></td><td><textarea form="translation-{{ $translation->id }}" name="bn" lang="bn" required maxlength="10000">{{ (int) old('translation_id') === $translation->id ? old('bn') : $translation->bn }}</textarea></td><td><textarea form="translation-{{ $translation->id }}" name="en" lang="en" required maxlength="10000">{{ (int) old('translation_id') === $translation->id ? old('en') : $translation->en }}</textarea></td><td>@can('translations.edit')<form id="translation-{{ $translation->id }}" action="{{ route('admin.translations.update', $translation) }}" method="POST">@csrf @method('PUT')<input type="hidden" name="translation_id" value="{{ $translation->id }}"><button class="design-button">{{ ui('Save') }}</button></form>@endcan</td></tr>
@endforeach
</tbody></table></div><div class="design-pagination">{{ pagination_links($translations) }}</div></section></div>
@include('admin.design.assets')
@endsection
