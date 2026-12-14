@extends('layouts.admin')
@section('title', ui('Oath content'))

@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Oath content',
            'section' => 'Website',
            'subtitle' => 'Manage the member oath in Bangla and English',
            'icon' => 'fa-handshake-angle',
        ])

        <form method="GET" action="{{ route('admin.oath-contents.index') }}" class="design-toolbar">
            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
            <input type="search" name="search" value="{{ $search }}" placeholder="{{ ui('Search') }}" aria-label="{{ ui('Search') }}">
            <select name="group" class="js-select2" aria-label="{{ ui('Group') }}">
                <option value="">{{ ui('All groups') }}</option>
                @foreach ($groups as $option)
                    <option value="{{ $option }}" @selected($group === $option)>{{ ui($option) }}</option>
                @endforeach
            </select>
            <select name="status" class="js-select2" aria-label="{{ ui('Status') }}">
                <option value="">{{ ui('All statuses') }}</option>
                <option value="active" @selected($status === 'active')>{{ ui('Active') }}</option>
                <option value="inactive" @selected($status === 'inactive')>{{ ui('Inactive') }}</option>
            </select>
            <button class="design-button" type="submit">{{ ui('Search') }}</button>
            <a class="design-button light" href="{{ route('admin.oath-contents.index') }}">{{ ui('Reset') }}</a>
            @can('oath-contents.create')
                <a class="design-button green" href="{{ route('admin.oath-contents.create') }}">+ {{ ui('Add content') }}</a>
            @endcan
        </form>

        <section class="panel">
            <div class="design-table-wrap">
                <table class="design-table">
                    <thead><tr><th>{{ ui('Group') }}</th><th>{{ ui('Content key') }}</th><th>{{ ui('Bangla content') }}</th><th>{{ ui('English content') }}</th><th>{{ ui('Status') }}</th><th>{{ ui('Actions') }}</th></tr></thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td>{{ ui($item->group_name) }}</td><td><code>{{ $item->content_key }}</code></td>
                                <td>{{ \Illuminate\Support\Str::limit($item->content_bn, 100) }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($item->content_en, 100) }}</td>
                                <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                                <td><div class="design-actions">
                                    @can('oath-contents.edit')
                                        <a href="{{ route('admin.oath-contents.edit', $item) }}" title="{{ ui('Edit') }}"><i class="fa-solid fa-pen-to-square"></i></a>
                                    @endcan
                                    @can('oath-contents.delete')
                                        <form method="POST" action="{{ route('admin.oath-contents.destroy', $item) }}" data-confirm="{{ ui('Delete this record?') }}">@csrf @method('DELETE')<button class="danger" type="submit" title="{{ ui('Delete') }}"><i class="fa-solid fa-trash-can"></i></button></form>
                                    @endcan
                                </div></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="design-empty">{{ ui('No records found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ pagination_links($items) }}
        </section>
    </div>
    @include('admin.design.assets')
    @push('scripts')
        <script>jQuery(function ($) { $('.js-select2').select2({ width: '180px', language: document.documentElement.lang === 'bn' ? 'bn' : 'en' }); });</script>
    @endpush
@endsection
