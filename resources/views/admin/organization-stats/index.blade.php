@extends('layouts.admin')
@section('title', ui('Organization stats'))

@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Organization stats',
            'section' => 'Website',
            'subtitle' => 'Manage organization statistics in Bangla and English',
            'icon' => 'fa-chart-simple',
        ])

        <form method="GET" action="{{ route('admin.organization-stats.index') }}" class="design-toolbar">
            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
            <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}"
                aria-label="{{ ui('Search') }}">

            <select name="organization_id" class="js-select2" aria-label="{{ ui('Organization') }}">
                <option value="">{{ ui('All organizations') }}</option>
                @foreach ($organizations as $org)
                    <option value="{{ $org->id }}" @selected((string) $organizationId === (string) $org->id)>
                        {{ $org->name_bn ?? ($org->name_en ?? '#' . $org->id) }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="js-select2" aria-label="{{ ui('Status') }}">
                <option value="">{{ ui('All statuses') }}</option>
                <option value="active" @selected($status === 'active')>{{ ui('Active') }}</option>
                <option value="inactive" @selected($status === 'inactive')>{{ ui('Inactive') }}</option>
            </select>

            <button class="design-button" type="submit">{{ ui('Search') }}</button>
            <a class="design-button light" href="{{ route('admin.organization-stats.index') }}">{{ ui('Reset') }}</a>

            @can('organization-stats.create')
                <a class="design-button green" href="{{ route('admin.organization-stats.create') }}">+
                    {{ ui('Add stat') }}</a>
            @endcan
        </form>

        <section class="panel">
            <div class="design-table-wrap">
                <table class="design-table">
                    <thead>
                        <tr>
                            <th>{{ ui('Sort order') }}</th>
                            <th>{{ ui('Organization') }}</th>
                            <th>{{ ui('Title (Bangla)') }}</th>
                            <th>{{ ui('Title (English)') }}</th>
                            <th>{{ ui('Count') }}</th>
                            <th>{{ ui('Icon') }}</th>
                            <th>{{ ui('Status') }}</th>
                            <th>{{ ui('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ system_number($item->sort_order) }}</td>
                                <td>{{ $item->organization?->name_bn ?? ($item->organization?->name_en ?? '#' . $item->organization_id) }}
                                </td>
                                <td>{{ $item->title_bn }}</td>
                                <td>{{ $item->title_en }}</td>
                                <td>{{ system_number($item->value) }}</td>
                                <td>
                                    @if ($item->icon)
                                        <i class="{{ $item->icon }}"></i>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                                <td>
                                    <div class="design-actions">
                                        @can('organization-stats.edit')
                                            <a href="{{ route('admin.organization-stats.edit', $item->id) }}"
                                                title="{{ ui('Edit') }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        @endcan
                                        @can('organization-stats.delete')
                                            <form method="POST"
                                                action="{{ route('admin.organization-stats.destroy', $item->id) }}"
                                                data-confirm="{{ ui('Delete this record?') }}">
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
            {{ pagination_links($items) }}
        </section>
    </div>

    @include('admin.design.assets')
    @push('scripts')
        <script>
            jQuery(function($) {
                $('.js-select2').select2({
                    width: '200px',
                    language: document.documentElement.lang === 'bn' ? 'bn' : 'en'
                });
            });
        </script>
    @endpush
@endsection
