@extends('layouts.admin')
@section('title', ui('Publications'))

@section('content')
<div class="design-page" data-no-translate>
    @include('admin.design.hero', [
        'title' => 'Publications',
        'section' => 'Website',
        'subtitle' => 'Manage newspapers, magazines, special issues and research publications',
        'icon' => 'fa-globe',
    ])

    <form method="GET" action="{{ route('admin.publications.index') }}" class="design-toolbar">
        <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
        <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}" aria-label="{{ ui('Search') }}">

        <select name="publication_category_id" class="js-select2" aria-label="{{ ui('Publication category') }}">
            <option value="">{{ ui('All categories') }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>{{ $category->localized('name') }}</option>
            @endforeach
        </select>

        <select name="status" class="js-select2" aria-label="{{ ui('Status') }}">
            <option value="">{{ ui('All statuses') }}</option>
            <option value="active" @selected($status === 'active')>{{ ui('Active') }}</option>
            <option value="inactive" @selected($status === 'inactive')>{{ ui('Inactive') }}</option>
        </select>

        <button class="design-button" type="submit">{{ ui('Search') }}</button>
        <a class="design-button light" href="{{ route('admin.publications.index') }}">{{ ui('Reset') }}</a>

        @can('publications.create')
            <a class="design-button green" href="{{ route('admin.publications.create') }}">+ {{ ui('Add publication') }}</a>
        @endcan
    </form>

    <section class="panel">
        <div class="design-table-wrap">
            <table class="design-table">
                <thead>
                    <tr>
                        <th>{{ ui('Sort order') }}</th>
                        <th>{{ ui('Preview') }}</th>
                        <th>{{ ui('Title (Bangla)') }}</th>
                        <th>{{ ui('Category') }}</th>
                        <th>{{ ui('Publication date') }}</th>
                        <th>{{ ui('Downloads') }}</th>
                        <th>{{ ui('Status') }}</th>
                        <th>{{ ui('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($publications as $item)
                        <tr>
                            <td>{{ system_number($item->sort_order) }}</td>
                            <td>
                                @if($item->cover_image_path)
                                    <img src="{{ asset($item->cover_image_path) }}" alt="{{ $item->title_en }}" width="45" height="60" style="object-fit:cover;border-radius:6px">
                                @else
                                    <i class="fa-regular fa-newspaper"></i>
                                @endif
                            </td>
                            <td>
                                {{ $item->title_bn }}
                                @if($item->is_featured)
                                    <span class="badge bg-danger ms-1">{{ ui('Featured') }}</span>
                                @endif
                            </td>
                            <td>{{ $item->category?->localized('name') ?? '-' }}</td>
                            <td>{{ system_date($item->published_date) }}</td>
                            <td>{{ system_number($item->download_count) }}</td>
                            <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                            <td>
                                <div class="design-actions">
                                    @if($item->is_active && $item->published_date && $item->published_date->lte(today()))
                                        <a href="{{ route('frontend.publications.show', $item) }}" target="_blank" rel="noopener" title="{{ ui('View') }}">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    @endif
                                    @can('publications.edit')
                                        <a href="{{ route('admin.publications.edit', $item) }}" title="{{ ui('Edit') }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endcan
                                    @can('publications.delete')
                                        <form method="POST" action="{{ route('admin.publications.destroy', $item) }}" data-confirm="{{ ui('Delete this record?') }}">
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
                            <td colspan="8" class="design-empty">{{ ui('No records found') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ pagination_links($publications) }}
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
