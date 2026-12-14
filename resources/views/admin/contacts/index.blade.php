@extends('layouts.admin')
@section('title', ui('Contacts'))

@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Contacts',
            'section' => 'Website',
            'subtitle' => 'Manage office contact details, hours, and locations in Bangla and English',
            'icon' => 'fa-globe',
        ])

        {{-- <form method="GET" action="{{ route('admin.contacts.index') }}" class="design-toolbar">
            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
            <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}"
                aria-label="{{ ui('Search') }}">

            <select name="status" class="js-select2" aria-label="{{ ui('Status') }}">
                <option value="">{{ ui('All statuses') }}</option>
                <option value="active" @selected($status === 'active')>{{ ui('Active') }}</option>
                <option value="inactive" @selected($status === 'inactive')>{{ ui('Inactive') }}</option>
            </select>

            <button class="design-button" type="submit">{{ ui('Search') }}</button>
            <a class="design-button light" href="{{ route('admin.contacts.index') }}">{{ ui('Reset') }}</a>

            @can('contacts.create')
                <a class="design-button green" href="{{ route('admin.contacts.create') }}">+ {{ ui('Add contact') }}</a>
            @endcan
        </form> --}}

        <section class="panel">
            <div class="design-table-wrap">
                <table class="design-table">
                    <thead>
                        <tr>
                            <th>{{ ui('#') }}</th>
                            <th>{{ ui('Office title (Bangla)') }}</th>
                            <th>{{ ui('Office title (English)') }}</th>
                            <th>{{ ui('Contact number') }}</th>
                            <th>{{ ui('Email') }}</th>
                            <th>{{ ui('Status') }}</th>
                            <th>{{ ui('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contacts as $item)
                            <tr>
                                <td>{{ system_number($item->id) }}</td>
                                <td>{{ $item->office_title_bn ?: '—' }}</td>
                                <td>{{ $item->office_title_en ?: '—' }}</td>
                                <td>{{ $item->contact_number ?: '—' }}</td>
                                <td>{{ $item->email ?: '—' }}</td>
                                <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                                <td>
                                    <div class="design-actions">
                                        @can('contacts.edit')
                                            <a href="{{ route('admin.contacts.edit', $item) }}" title="{{ ui('Edit') }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        @endcan
                                        {{-- @can('contacts.delete')
                                            <form method="POST" action="{{ route('admin.contacts.destroy', $item) }}"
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
                                <td colspan="7" class="design-empty">{{ ui('No records found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ pagination_links($contacts) }}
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
