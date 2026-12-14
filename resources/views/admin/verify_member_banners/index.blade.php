@extends('layouts.admin')
@section('title', ui('Verify member banners'))

@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Verify member banners',
            'section' => 'Website',
            'subtitle' => 'Manage verify member banner content in Bangla and English',
            'icon' => 'fa-globe',
        ])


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
                                        @can('verify-member-banners.edit')
                                            <a href="{{ route('admin.verify-member-banners.edit', $item) }}"
                                                title="{{ ui('Edit') }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        @endcan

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
