@extends('layouts.admin')
@section('title', ui('Membership types'))
@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Membership types',
            'section' => 'System settings',
            'subtitle' => 'Manage membership types in Bangla and English',
            'icon' => 'fa-id-card',
        ])
        <form class="design-toolbar" method="GET" action="{{ route('admin.membership-types.index') }}"><input type="hidden"
                name="per_page" value="{{ pagination_per_page() }}">
            <input type="search" name="search" value="{{ $search }}" maxlength="100"
                placeholder="{{ ui('Search name') }}" aria-label="{{ ui('Search') }}">
            <select name="status" aria-label="{{ ui('Status') }}">
                <option value="">{{ ui('All status') }}</option>
                <option value="active" @selected($status === 'active')>{{ ui('Active') }}</option>
                <option value="inactive" @selected($status === 'inactive')>{{ ui('Inactive') }}</option>
            </select>
            <button class="design-button">{{ ui('Search') }}</button>
            <a class="design-button light" href="{{ route('admin.membership-types.index') }}">{{ ui('Reset') }}</a>
            @can('membership-types.create')
                <a class="design-button green" href="{{ route('admin.membership-types.create') }}">+
                    {{ ui('Add membership type') }}</a>
            @endcan
        </form>
        <section class="panel">
            <div class="design-table-wrap">
                <table class="design-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ ui('Icon') }}</th>
                            <th>{{ ui('Code') }}</th>
                            <th>{{ ui('Name (Bangla)') }}</th>
                            <th>{{ ui('Name (English)') }}</th>
                            <th>{{ ui('Sort order') }}</th>
                            <th>{{ ui('Status') }}</th>
                            <th>{{ ui('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($membershipTypes as $membershipType)
                            <tr>
                                <td>{{ system_number($membershipTypes->firstItem() + $loop->index) }}</td>
                                <td><i class="{{ $membershipType->icon ?: 'fa-solid fa-circle-check' }}"></i></td>
                                <td><code>{{ $membershipType->code }}</code></td>
                                <td>{{ $membershipType->name_bn }}</td>
                                <td>{{ $membershipType->name_en }}</td>
                                <td>{{ system_number($membershipType->sort_order) }}</td>
                                <td>{{ $membershipType->is_active ? ui('Active') : ui('Inactive') }}</td>
                                <td>
                                    <div class="design-actions">
                                        @can('membership-types.edit')
                                            <a href="{{ route('admin.membership-types.edit', $membershipType) }}"
                                                title="{{ ui('Edit') }}"><i class="fa-solid fa-pen-to-square"></i></a>
                                        @endcan
                                        @can('membership-types.delete')
                                            <form method="POST"
                                                action="{{ route('admin.membership-types.destroy', $membershipType) }}"
                                                data-confirm="{{ ui('Delete this record?') }}">@csrf @method('DELETE')<button
                                                    class="danger" title="{{ ui('Delete') }}"><i
                                                        class="fa-solid fa-trash-can"></i></button></form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty<tr>
                                <td colspan="8" class="design-empty">{{ ui('No records found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="design-pagination">{{ pagination_links($membershipTypes) }}</div>
        </section>
    </div>
    @include('admin.design.assets')
@endsection
