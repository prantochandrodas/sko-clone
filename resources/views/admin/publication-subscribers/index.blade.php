@extends('layouts.admin')
@section('title', ui('Publication subscribers'))

@section('content')
<div class="design-page" data-no-translate>
    @include('admin.design.hero', [
        'title' => 'Publication subscribers',
        'section' => 'Website',
        'subtitle' => 'Manage email subscribers for publication updates',
        'icon' => 'fa-globe',
    ])

    <form method="GET" action="{{ route('admin.publication-subscribers.index') }}" class="design-toolbar">
        <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
        <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}" aria-label="{{ ui('Search') }}">

        <button class="design-button" type="submit">{{ ui('Search') }}</button>
        <a class="design-button light" href="{{ route('admin.publication-subscribers.index') }}">{{ ui('Reset') }}</a>
    </form>

    <section class="panel">
        <div class="design-table-wrap">
            <table class="design-table">
                <thead>
                    <tr>
                        <th>{{ ui('Sl.') }}</th>
                        <th>{{ ui('Email') }}</th>
                        <th>{{ ui('Subscribed date') }}</th>
                        <th>{{ ui('Status') }}</th>
                        <th>{{ ui('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscribers as $item)
                        <tr>
                            <td>{{ system_number(($subscribers->firstItem() ?? 1) + $loop->index) }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ system_date($item->created_at) }}</td>
                            <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                            <td>
                                <div class="design-actions">
                                    @can('publication-subscribers.delete')
                                        <form method="POST" action="{{ route('admin.publication-subscribers.destroy', $item) }}" data-confirm="{{ ui('Delete this record?') }}">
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
        {{ pagination_links($subscribers) }}
    </section>
</div>

@include('admin.design.assets')
@endsection
