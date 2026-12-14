@extends('layouts.admin')
@section('title', ui('Notices'))

@section('content')
<div class="design-page" data-no-translate>
    @include('admin.design.hero', [
        'title' => 'Notices',
        'section' => 'Website',
        'subtitle' => 'Manage official notices, circulars and attachments in Bangla and English',
        'icon' => 'fa-globe',
    ])

    <form method="GET" action="{{ route('admin.notices.index') }}" class="design-toolbar">
        <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
        <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}" aria-label="{{ ui('Search') }}">

        <select name="notice_category_id" class="js-select2" aria-label="{{ ui('Notice category') }}">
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
        <a class="design-button light" href="{{ route('admin.notices.index') }}">{{ ui('Reset') }}</a>

        @can('notices.create')
            <a class="design-button green" href="{{ route('admin.notices.create') }}">+ {{ ui('Add notice') }}</a>
        @endcan
    </form>

    <section class="panel">
        <div class="design-table-wrap">
            <table class="design-table">
                <thead>
                    <tr>
                        <th>{{ ui('Sort order') }}</th>
                        <th>{{ ui('Circular number') }}</th>
                        <th>{{ ui('Title (Bangla)') }}</th>
                        <th>{{ ui('Category') }}</th>
                        <th>{{ ui('Publication date') }}</th>
                        <th>{{ ui('File') }}</th>
                        <th>{{ ui('Status') }}</th>
                        <th>{{ ui('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notices as $item)
                        <tr>
                            <td>{{ system_number($item->sort_order) }}</td>
                            <td>{{ $item->circular_no }}</td>
                            <td>
                                {{ $item->title_bn }}
                                @if($item->is_important)
                                    <span class="badge bg-danger ms-1">{{ ui('Important') }}</span>
                                @endif
                                @if($item->is_new)
                                    <span class="badge bg-primary ms-1">{{ ui('New') }}</span>
                                @endif
                            </td>
                            <td>{{ $item->category?->localized('name') ?? '-' }}</td>
                            <td>{{ system_date($item->published_date) }}</td>
                            <td>
                                @if($item->file_path)
                                    <a href="{{ asset($item->file_path) }}" target="_blank" rel="noopener" title="{{ ui('Download') }}">
                                        <i class="fa-solid fa-file-pdf text-danger"></i>
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                            <td>
                                <div class="design-actions">
                                    @if($item->is_active && $item->published_date && $item->published_date->lte(today()))
                                        <a href="{{ route('frontend.notices.show', $item) }}" target="_blank" rel="noopener" title="{{ ui('View') }}">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    @endif
                                    @can('notices.edit')
                                        <a href="{{ route('admin.notices.edit', $item) }}" title="{{ ui('Edit') }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endcan
                                    @can('notices.delete')
                                        <form method="POST" action="{{ route('admin.notices.destroy', $item) }}" data-confirm="{{ ui('Delete this record?') }}">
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
        {{ pagination_links($notices) }}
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
