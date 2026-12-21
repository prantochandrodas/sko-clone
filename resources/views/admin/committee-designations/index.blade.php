@extends('layouts.admin')
@section('title', 'কমিটির পদবি')

@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'কমিটির পদবি (Committee Designations)',
            'section' => 'Committee Management',
            'subtitle' => 'সভাপতি, সাধারণ সম্পাদক, সহ-সভাপতি, কোষাধ্যক্ষসহ সকল কমিটির পদবি পরিচালনা করুন',
            'icon' => 'fa-id-badge',
        ])

        <form method="GET" action="{{ route('admin.committee-designations.index') }}" class="design-toolbar">
            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
            <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}">

            <select name="category" class="js-select2">
                <option value="">সব ধরন</option>
                @foreach ($categories as $key => $info)
                    <option value="{{ $key }}" @selected($category === $key)>{{ $info['bn'] }} ({{ $info['en'] }})</option>
                @endforeach
            </select>

            <select name="status" class="js-select2">
                <option value="">{{ ui('All statuses') }}</option>
                <option value="active" @selected($status === 'active')>{{ ui('Active') }}</option>
                <option value="inactive" @selected($status === 'inactive')>{{ ui('Inactive') }}</option>
            </select>

            <button class="design-button" type="submit">{{ ui('Search') }}</button>
            <a class="design-button light" href="{{ route('admin.committee-designations.index') }}">{{ ui('Reset') }}</a>

            @can('committee-designations.create')
                <a class="design-button green" href="{{ route('admin.committee-designations.create') }}">+ নতুন পদবি যোগ করুন</a>
            @endcan
        </form>

        <section class="panel">
            <div class="design-table-wrap">
                <table class="design-table">
                    <thead>
                        <tr>
                            <th>ক্রম</th>
                            <th>পদবির নাম (বাংলা)</th>
                            <th>পদবির নাম (English)</th>
                            <th>ধরন</th>
                            <th>ব্যবহার সংখ্যা</th>
                            <th>অবস্থা</th>
                            <th>কার্যক্রম</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td>{{ system_number($item->sort_order) }}</td>
                                <td><strong>{{ $item->name_bn }}</strong></td>
                                <td>{{ $item->name_en ?: '—' }}</td>
                                <td>{{ $item->categoryLabel() }}</td>
                                <td>{{ system_number($item->members_count) }}</td>
                                <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                                <td>
                                    <div class="design-actions">
                                        @can('committee-designations.edit')
                                            <a href="{{ route('admin.committee-designations.edit', $item) }}" title="{{ ui('Edit') }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        @endcan
                                        @can('committee-designations.delete')
                                            <form method="POST" action="{{ route('admin.committee-designations.destroy', $item) }}" data-confirm="{{ ui('Delete this record?') }}">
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
                            <tr><td colspan="7" class="design-empty">{{ ui('No records found') }}</td></tr>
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
