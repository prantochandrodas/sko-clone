@extends('layouts.admin')
@section('title', ui('প্রত্যুষের আলো'))

@section('content')
<div class="design-page" data-no-translate>
    @include('admin.design.hero', [
        'title' => 'প্রত্যুষের আলো',
        'section' => 'Website',
        'subtitle' => 'তারিখ অনুযায়ী পিডিএফ প্রকাশনা ব্যবস্থাপনা',
        'icon' => 'fa-file-pdf',
    ])

    <form method="GET" action="{{ route('admin.pratyusher-alo.index') }}" class="design-toolbar">
        <input type="date" name="date" value="{{ $date }}" aria-label="{{ ui('তারিখ') }}">
        <button class="design-button" type="submit">{{ ui('Search') }}</button>
        <a class="design-button light" href="{{ route('admin.pratyusher-alo.index') }}">{{ ui('Reset') }}</a>
        @can('pratyusher-alo.create')
            <a class="design-button green" href="{{ route('admin.pratyusher-alo.create') }}">+ {{ ui('পিডিএফ আপলোড') }}</a>
        @endcan
    </form>

    <section class="panel">
        <div class="design-table-wrap">
            <table class="design-table">
                <thead>
                    <tr>
                        <th>{{ ui('তারিখ') }}</th>
                        <th>{{ ui('প্রকাশনার শিরোনাম') }}</th>
                        <th>{{ ui('সাইজ') }}</th>
                        <th>{{ ui('Status') }}</th>
                        <th>{{ ui('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($documents as $item)
                        <tr>
                            <td>{{ system_date($item->publish_date->toDateString()) }}</td>
                            <td>{{ $item->displayTitle() }}</td>
                            <td>{{ $item->sizeLabel() }}</td>
                            <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                            <td>
                                <div class="design-actions">
                                    <a href="{{ asset($item->file_path) }}" target="_blank" rel="noopener" title="{{ ui('View') }}">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    @can('pratyusher-alo.edit')
                                        <a href="{{ route('admin.pratyusher-alo.edit', $item) }}" title="{{ ui('Edit') }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endcan
                                    @can('pratyusher-alo.delete')
                                        <form method="POST" action="{{ route('admin.pratyusher-alo.destroy', $item) }}" data-confirm="{{ ui('Delete this record?') }}">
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
                            <td colspan="5" class="design-empty">{{ ui('No records found') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ pagination_links($documents) }}
    </section>
</div>

@include('admin.design.assets')
@endsection
