@extends('layouts.admin')
@section('title', 'সাংগঠনিক স্তর')

@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'সাংগঠনিক স্তর (Committee Levels)',
            'section' => 'Committee Management',
            'subtitle' => 'কমিটি তৈরির জন্য কেন্দ্রীয়, বিভাগীয়, জেলা, মহানগর ও উপজেলা স্তর পরিচালনা করুন',
            'icon' => 'fa-layer-group',
        ])

        <form method="GET" action="{{ route('admin.committee-levels.index') }}" class="design-toolbar">
            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
            <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}">

            <select name="status" class="js-select2">
                <option value="">{{ ui('All statuses') }}</option>
                <option value="active" @selected($status === 'active')>{{ ui('Active') }}</option>
                <option value="inactive" @selected($status === 'inactive')>{{ ui('Inactive') }}</option>
            </select>

            <button class="design-button" type="submit">{{ ui('Search') }}</button>
            <a class="design-button light" href="{{ route('admin.committee-levels.index') }}">{{ ui('Reset') }}</a>

            @can('committee-levels.create')
                <a class="design-button green" href="{{ route('admin.committee-levels.create') }}">+ নতুন স্তর যোগ করুন</a>
            @endcan
        </form>

        <section class="panel">
            <div class="design-table-wrap">
                <table class="design-table">
                    <thead>
                        <tr>
                            <th>ক্রম</th>
                            <th>নাম (বাংলা)</th>
                            <th>নাম (English)</th>
                            <th>কোড</th>
                            <th>ঊর্ধ্বতন স্তর</th>
                            <th>সদস্যপদ চার্জ (৳)</th>
                            <th>কমিটি সংখ্যা</th>
                            <th>অবস্থা</th>
                            <th>কার্যক্রম</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td>{{ system_number($item->sort_order) }}</td>
                                <td><strong>{{ $item->name_bn }}</strong></td>
                                <td>{{ $item->name_en }}</td>
                                <td><code>{{ $item->code }}</code></td>
                                <td>{{ $item->heads->map->localizedName()->join(', ') ?: '—' }}</td>
                                <td class="fw-semibold text-nowrap">{{ system_number((float) $item->membership_charge, 2) }} ৳</td>
                                <td>{{ system_number($item->committees_count) }}</td>
                                <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                                <td>
                                    <div class="design-actions">
                                        @can('committee-levels.edit')
                                            <a href="{{ route('admin.committee-levels.edit', $item) }}" title="{{ ui('Edit') }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        @endcan
                                        @can('committee-levels.delete')
                                            <form method="POST" action="{{ route('admin.committee-levels.destroy', $item) }}" data-confirm="{{ ui('Delete this record?') }}">
                                                @csrf @method('DELETE')
                                                <button class="danger" type="submit" title="{{ ui('Delete') }}">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="design-empty">{{ ui('No records found') }}</td></tr>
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
                $('.js-select2').select2({ width: '180px', language: document.documentElement.lang === 'bn' ? 'bn' : 'en' });
            });
        </script>
    @endpush
@endsection
