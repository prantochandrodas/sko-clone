@extends('layouts.admin')
@section('title', ui('Committees'))

@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Committees',
            'section' => 'Organization',
            'subtitle' => 'Manage committees in Bangla and English',
            'icon' => 'fa-users-rectangle',
        ])

        <form method="GET" action="{{ route('admin.committees.index') }}" class="design-toolbar">
            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
            <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}"
                aria-label="{{ ui('Search') }}">

            <select name="organization_id" class="js-select2" aria-label="{{ ui('Organization') }}">
                <option value="">{{ ui('All organizations') }}</option>
                @foreach ($organizations as $org)
                    <option value="{{ $org->id }}" @selected((string) $organizationId === (string) $org->id)>
                        {{ $org->displayName() }}
                    </option>
                @endforeach
            </select>

            <select name="committee_type_id" class="js-select2" aria-label="{{ ui('Committee type') }}">
                <option value="">{{ ui('All committee types') }}</option>
                @foreach ($committeeTypes as $type)
                    <option value="{{ $type->id }}" @selected((string) $committeeTypeId === (string) $type->id)>
                        {{ $type->localizedName() }}
                    </option>
                @endforeach
            </select>

            <select name="division_id" class="js-select2" aria-label="{{ ui('Division') }}">
                <option value="">{{ ui('All divisions') }}</option>
                @foreach ($divisions as $division)
                    <option value="{{ $division->id }}" @selected((string) $divisionId === (string) $division->id)>
                        {{ $division->displayName() }}
                    </option>
                @endforeach
            </select>

            <select name="district_id" class="js-select2" aria-label="{{ ui('District') }}">
                <option value="">{{ ui('All districts') }}</option>
                @foreach ($districts as $district)
                    <option value="{{ $district->id }}" @selected((string) $districtId === (string) $district->id)>
                        {{ $district->displayName() }}
                    </option>
                @endforeach
            </select>

            <select name="committee_status" class="js-select2" aria-label="{{ ui('Committee state') }}">
                <option value="">{{ ui('All states') }}</option>
                @foreach ($committeeStatuses as $value => $label)
                    <option value="{{ $value }}" @selected($committeeStatus === $value)>{{ ui($label) }}</option>
                @endforeach
            </select>

            <select name="status" class="js-select2" aria-label="{{ ui('Status') }}">
                <option value="">{{ ui('All statuses') }}</option>
                <option value="active" @selected($status === 'active')>{{ ui('Active') }}</option>
                <option value="inactive" @selected($status === 'inactive')>{{ ui('Inactive') }}</option>
            </select>

            <button class="design-button" type="submit">{{ ui('Search') }}</button>
            <a class="design-button light" href="{{ route('admin.committees.index') }}">{{ ui('Reset') }}</a>

            @can('committees.create')
                <a class="design-button green" href="{{ route('admin.committees.create') }}">+
                    {{ ui('Add committee') }}</a>
            @endcan
        </form>

        <section class="panel">
            <div class="design-table-wrap">
                <table class="design-table">
                    <thead>
                        <tr>
                            <th>{{ ui('Sort order') }}</th>
                            <th>{{ ui('Name (Bangla)') }}</th>
                            <th>{{ ui('Organization') }}</th>
                            <th>{{ ui('Committee type') }}</th>
                            <th>{{ ui('Division / District') }}</th>
                            <th>{{ ui('Tenure period') }}</th>
                            <th>{{ ui('Expiry date') }}</th>
                            <th>{{ ui('Committee state') }}</th>
                            <th>{{ ui('Status') }}</th>
                            <th>{{ ui('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ system_number($item->sort_order) }}</td>
                                <td>
                                    <strong>{{ $item->name_bn }}</strong>
                                    @if ($item->name_en)
                                        <br><small>{{ $item->name_en }}</small>
                                    @endif
                                </td>
                                <td>{{ $item->organization?->displayName() ?? '#' . $item->organization_id }}</td>
                                <td>{{ $item->committeeType?->localizedName() ?? '—' }}</td>
                                <td>
                                    {{ $item->locationLabel() }}
                                    @if ($item->division && $item->district)
                                        <br><small>{{ $item->division->displayName() }}</small>
                                    @endif
                                </td>
                                <td>{{ $item->localizedTenure() }}</td>
                                <td>{{ $item->end_date ? system_date($item->end_date) : '—' }}</td>
                                <td>{{ $item->statusLabel() }}</td>
                                <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                                <td>
                                    <div class="design-actions">
                                        @if ($item->is_active)
                                            <a href="{{ route('frontend.committee-details', $item) }}" target="_blank" rel="noopener"
                                                title="{{ ui('View') }}">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                        @endif
                                        @can('committees.edit')
                                            <a href="{{ route('admin.committees.edit', $item->id) }}"
                                                title="{{ ui('Edit') }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        @endcan
                                        @can('committees.delete')
                                            <form method="POST" action="{{ route('admin.committees.destroy', $item->id) }}"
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
                                <td colspan="10" class="design-empty">{{ ui('No records found') }}</td>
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
                    width: '180px',
                    language: document.documentElement.lang === 'bn' ? 'bn' : 'en'
                });
            });
        </script>
    @endpush
@endsection
