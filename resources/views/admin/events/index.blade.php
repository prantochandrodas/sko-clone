@extends('layouts.admin')
@section('title', ui('Events'))

@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Events',
            'section' => 'Website',
            'subtitle' => 'Manage events in Bangla and English',
            'icon' => 'fa-globe',
        ])

        <form method="GET" action="{{ route('admin.events.index') }}" class="design-toolbar">
            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
            <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}"
                aria-label="{{ ui('Search') }}">

            <select name="status" class="js-select2" aria-label="{{ ui('Status') }}">
                <option value="">{{ ui('All statuses') }}</option>
                <option value="active" @selected($status === 'active')>{{ ui('Active') }}</option>
                <option value="inactive" @selected($status === 'inactive')>{{ ui('Inactive') }}</option>
            </select>

            <select name="timing" class="js-select2" aria-label="{{ ui('Event status') }}">
                <option value="">{{ ui('All events') }}</option>
                @foreach (['upcoming' => 'Upcoming', 'ongoing' => 'Ongoing', 'completed' => 'Completed'] as $key => $label)
                    <option value="{{ $key }}" @selected($timing === $key)>{{ ui($label) }}</option>
                @endforeach
            </select>

            <button class="design-button" type="submit">{{ ui('Search') }}</button>
            <a class="design-button light" href="{{ route('admin.events.index') }}">{{ ui('Reset') }}</a>

            @can('events.create')
                <a class="design-button green" href="{{ route('admin.events.create') }}">+ {{ ui('Add event') }}</a>
            @endcan
        </form>

        <section class="panel">
            <div class="design-table-wrap">
                <table class="design-table">
                    <thead>
                        <tr>
                            <th>{{ ui('Sort order') }}</th>
                            <th>{{ ui('Preview') }}</th>
                            <th>{{ ui('Name (Bangla)') }}</th>
                            <th>{{ ui('Name (English)') }}</th>
                            <th>{{ ui('Event date') }}</th>
                            <th>{{ ui('Location') }}</th>
                            <th>{{ ui('Event status') }}</th>
                            <th>{{ ui('Status') }}</th>
                            <th>{{ ui('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($eventList as $item)
                            <tr>
                                <td>{{ system_number($item->sort_order) }}</td>
                                <td>
                                    @if ($item->image_path)
                                        <img src="{{ asset($item->image_path) }}" alt="{{ $item->title_en }}"
                                            width="120" height="50" style="object-fit:cover;border-radius:8px">
                                    @else
                                        <i class="fa-regular fa-calendar-check"></i>
                                    @endif
                                </td>
                                <td>{{ $item->title_bn }}</td>
                                <td>{{ $item->title_en }}</td>
                                <td>{{ system_date($item->event_date) }}</td>
                                <td>{{ $item->localized('location') ?: '—' }}</td>
                                <td>{{ $item->statusLabel() }}</td>
                                <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                                <td>
                                    <div class="design-actions">
                                        @if ($item->is_active)
                                            <a href="{{ route('frontend.events.show', $item) }}" target="_blank"
                                                rel="noopener" title="{{ ui('View') }}">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                        @endif
                                        @can('events.edit')
                                            <a href="{{ route('admin.events.edit', $item) }}" title="{{ ui('Edit') }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        @endcan
                                        @can('events.delete')
                                            <form method="POST" action="{{ route('admin.events.destroy', $item) }}"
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
                                <td colspan="9" class="design-empty">{{ ui('No records found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ pagination_links($eventList) }}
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
