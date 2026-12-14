@extends('layouts.admin')
@section('title', ui('Guideline - Registration steps'))

@section('content')
<div class="design-page" data-no-translate>
    @include('admin.design.hero', [
        'title' => 'Guideline - Registration steps',
        'section' => 'Website',
        'subtitle' => 'Manage membership guidelines in Bangla and English',
        'icon' => 'fa-globe',
    ])

    <form method="GET" action="{{ route('admin.guideline-steps.index') }}" class="design-toolbar">
        <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
        <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}" aria-label="{{ ui('Search') }}">

        <select name="status" class="js-select2" aria-label="{{ ui('Status') }}">
            <option value="">{{ ui('All statuses') }}</option>
            <option value="active" @selected($status === 'active')>{{ ui('Active') }}</option>
            <option value="inactive" @selected($status === 'inactive')>{{ ui('Inactive') }}</option>
        </select>

        <button class="design-button" type="submit">{{ ui('Search') }}</button>
        <a class="design-button light" href="{{ route('admin.guideline-steps.index') }}">{{ ui('Reset') }}</a>

        @can('membership-guidelines.create')
            <a class="design-button green" href="{{ route('admin.guideline-steps.create') }}">+ {{ ui('Add guideline') }}</a>
        @endcan
    </form>

    <section class="panel">
        <div class="design-table-wrap">
            <table class="design-table">
                <thead>
                    <tr>
                        <th>{{ ui('Sort order') }}</th>
                        <th>{{ ui('Title (Bangla)') }}</th>
                        <th>{{ ui('Title (English)') }}</th>
                        <th>{{ ui('Subtitle') }}</th>
                        <th>{{ ui('Icon') }}</th>
                        <th>{{ ui('Status') }}</th>
                        <th>{{ ui('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>{{ system_number($item->sort_order) }}</td>
                            <td>{{ $item->title_bn }}</td>
                            <td>{{ $item->title_en }}</td>
                            <td>{{ $item->localized('subtitle') ?: '—' }}</td>
                            <td>
                                @if($item->icon)
                                    <i class="{{ $item->icon }}"></i>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                            <td>
                                <div class="design-actions">
                                    @can('membership-guidelines.edit')
                                        <a href="{{ route('admin.guideline-steps.edit', $item->id) }}" title="{{ ui('Edit') }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endcan
                                    @can('membership-guidelines.delete')
                                        <form method="POST" action="{{ route('admin.guideline-steps.destroy', $item->id) }}" data-confirm="{{ ui('Delete this record?') }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="danger" type="submit" title="{{ ui('Delete') }}">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="design-empty">{{ ui('No records found') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ pagination_links($items) }}
    </section>
</div>

@include('admin.design.assets')
@push('scripts')
<script>
jQuery(function ($) {
    $('.js-select2').select2({
        width: '180px',
        language: document.documentElement.lang === 'bn' ? 'bn' : 'en'
    });
});
</script>
@endpush
@endsection
