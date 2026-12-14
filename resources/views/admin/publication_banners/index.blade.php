@extends('layouts.admin')
@section('title', ui('Publication banners'))

@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Publication banners',
            'section' => 'Website',
            'subtitle' => 'Manage publication banner content in Bangla and English',
            'icon' => 'fa-globe',
        ])

        {{-- <form method="GET" action="{{ route('admin.publication-banners.index') }}" class="design-toolbar">
            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
            <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}"
                aria-label="{{ ui('Search') }}">

            <select name="status" class="js-select2" aria-label="{{ ui('Status') }}">
                <option value="">{{ ui('All statuses') }}</option>
                <option value="active" @selected($status === 'active')>{{ ui('Active') }}</option>
                <option value="inactive" @selected($status === 'inactive')>{{ ui('Inactive') }}</option>
            </select>

            <button class="design-button" type="submit">{{ ui('Search') }}</button>
            <a class="design-button light" href="{{ route('admin.publication-banners.index') }}">{{ ui('Reset') }}</a>

            @can('publication-banners.create')
                <a class="design-button green" href="{{ route('admin.publication-banners.create') }}">+
                    {{ ui('Add publication banner') }}</a>
            @endcan
        </form> --}}

        <section class="panel">
            <div class="design-table-wrap">
                <table class="design-table">
                    <thead>
                        <tr>
                            <th>{{ ui('#') }}</th>
                            <th>{{ ui('Preview') }}</th>
                            <th>{{ ui('Title (Bangla)') }}</th>
                            <th>{{ ui('Title (English)') }}</th>
                            <th>{{ ui('Status') }}</th>
                            <th>{{ ui('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($banners as $item)
                            <tr>
                                <td>{{ system_number($item->id) }}</td>
                                <td>
                                    @if ($item->banner_image)
                                        <img src="{{ asset($item->banner_image) }}" alt="{{ $item->title_en }}" width="120"
                                            height="50" style="object-fit:cover;border-radius:8px">
                                    @else
                                        <i class="fa-regular fa-image"></i>
                                    @endif
                                </td>
                                <td>{{ $item->title_bn }}</td>
                                <td>{{ $item->title_en }}</td>
                                <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                                <td>
                                    <div class="design-actions">
                                        @can('publication-banners.edit')
                                            <a href="{{ route('admin.publication-banners.edit', $item) }}"
                                                title="{{ ui('Edit') }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        @endcan
                                        {{-- @can('publication-banners.delete')
                                            <form method="POST"
                                                action="{{ route('admin.publication-banners.destroy', $item) }}"
                                                data-confirm="{{ ui('Delete this record?') }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="danger" type="submit" title="{{ ui('Delete') }}">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        @endcan --}}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="design-empty">{{ ui('No records found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ pagination_links($banners) }}
        </section>
    </div>

    @include('admin.design.assets')
    @push('scripts')
        <script>
            jQuery(function($) {
                $('.js-select2').select2({
                    width: '180px',
                    language: document.documentElement.lang === 'bn' ? 'bn' : 'en'
                });
            });
        </script>
    @endpush
@endsection
