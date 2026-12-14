@extends('layouts.admin')
@section('title', ui('Publication categories'))

@section('content')
<div class="design-page" data-no-translate>
    @include('admin.design.hero', [
        'title' => 'Publication categories',
        'section' => 'Website',
        'subtitle' => 'Manage publication categories and icons in Bangla and English',
        'icon' => 'fa-globe',
    ])

    <form method="GET" action="{{ route('admin.publication-categories.index') }}" class="design-toolbar">
        <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
        <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}" aria-label="{{ ui('Search') }}">

        <select name="status" class="js-select2" aria-label="{{ ui('Status') }}">
            <option value="">{{ ui('All statuses') }}</option>
            <option value="active" @selected($status === 'active')>{{ ui('Active') }}</option>
            <option value="inactive" @selected($status === 'inactive')>{{ ui('Inactive') }}</option>
        </select>

        <button class="design-button" type="submit">{{ ui('Search') }}</button>
        <a class="design-button light" href="{{ route('admin.publication-categories.index') }}">{{ ui('Reset') }}</a>

        @can('publication-categories.create')
            <a class="design-button green" href="{{ route('admin.publication-categories.create') }}">+ {{ ui('Add publication category') }}</a>
        @endcan
    </form>

    <section class="panel">
        <div class="design-table-wrap">
            <table class="design-table">
                <thead>
                    <tr>
                        <th>{{ ui('Sort order') }}</th>
                        <th>{{ ui('Icon') }}</th>
                        <th>{{ ui('Name (Bangla)') }}</th>
                        <th>{{ ui('Name (English)') }}</th>
                        <th>{{ ui('Publications') }}</th>
                        <th>{{ ui('Status') }}</th>
                        <th>{{ ui('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $item)
                        <tr>
                            <td>{{ system_number($item->sort_order) }}</td>
                            <td><i class="{{ $item->icon ?: 'fa-regular fa-newspaper' }}"></i></td>
                            <td>{{ $item->name_bn }}</td>
                            <td>{{ $item->name_en }}</td>
                            <td>{{ system_number($item->publications_count) }}</td>
                            <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                            <td>
                                <div class="design-actions">
                                    @can('publication-categories.edit')
                                        <a href="{{ route('admin.publication-categories.edit', $item) }}" title="{{ ui('Edit') }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endcan
                                    @can('publication-categories.delete')
                                        <form method="POST" action="{{ route('admin.publication-categories.destroy', $item) }}" data-confirm="{{ ui('Delete this record?') }}">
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
        {{ pagination_links($categories) }}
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
