@extends('layouts.admin')
@section('title', ui('Central instructions'))

@section('content')
<div class="design-page" data-no-translate>
    @include('admin.design.hero', [
        'title' => 'Central instructions',
        'section' => 'Website',
        'subtitle' => 'Manage official policies, circulars, directives and attachments in Bangla and English',
        'icon' => 'fa-globe',
    ])

    <form method="GET" action="{{ route('admin.central-instructions.index') }}" class="design-toolbar">
        <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
        <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}" aria-label="{{ ui('Search') }}">

        <select name="central_instruction_category_id" class="js-select2" aria-label="{{ ui('Category') }}">
            <option value="">{{ ui('All categories') }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>{{ $category->localized('name') }}</option>
            @endforeach
        </select>

        <select name="target_scope" class="js-select2" aria-label="{{ ui('Target organization') }}">
            <option value="">{{ ui('All organizations') }}</option>
            @foreach ($targetScopes as $scope => $label)
                <option value="{{ $scope }}" @selected($targetScope === $scope)>{{ ui($label) }}</option>
            @endforeach
        </select>

        <select name="instruction_status" class="js-select2" aria-label="{{ ui('Instruction status') }}">
            <option value="">{{ ui('All directive statuses') }}</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected($instructionStatus === $value)>{{ ui($label) }}</option>
            @endforeach
        </select>

        <select name="status" class="js-select2" aria-label="{{ ui('Visibility') }}">
            <option value="">{{ ui('All statuses') }}</option>
            <option value="active" @selected($status === 'active')>{{ ui('Active') }}</option>
            <option value="inactive" @selected($status === 'inactive')>{{ ui('Inactive') }}</option>
        </select>

        <button class="design-button" type="submit">{{ ui('Search') }}</button>
        <a class="design-button light" href="{{ route('admin.central-instructions.index') }}">{{ ui('Reset') }}</a>

        @can('central-instruction-categories.view')
            <a class="design-button light" href="{{ route('admin.central-instruction-categories.index') }}">{{ ui('Central instruction categories') }}</a>
        @endcan

        @can('website-central-inst.view')
            <a class="design-button light" href="{{ route('admin.website-items.index', ['type' => 'central-inst']) }}">{{ ui('Page banner & package') }}</a>
        @endcan

        @can('central-instructions.create')
            <a class="design-button green" href="{{ route('admin.central-instructions.create') }}">+ {{ ui('Add central instruction') }}</a>
        @endcan
    </form>

    <section class="panel">
        <div class="design-table-wrap">
            <table class="design-table">
                <thead>
                    <tr>
                        <th>{{ ui('Sort order') }}</th>
                        <th>{{ ui('Reference number') }}</th>
                        <th>{{ ui('Title (Bangla)') }}</th>
                        <th>{{ ui('Category') }}</th>
                        <th>{{ ui('Organization') }}</th>
                        <th>{{ ui('Issued date') }}</th>
                        <th>{{ ui('File') }}</th>
                        <th>{{ ui('Instruction status') }}</th>
                        <th>{{ ui('Status') }}</th>
                        <th>{{ ui('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instructions as $item)
                        <tr>
                            <td>{{ system_number($item->sort_order) }}</td>
                            <td>{{ $item->reference_no }}</td>
                            <td>
                                {{ $item->title_bn }}
                                @if ($item->is_important)
                                    <span class="badge bg-danger ms-1">{{ ui('Important') }}</span>
                                @endif
                                @if ($item->is_new)
                                    <span class="badge bg-primary ms-1">{{ ui('New') }}</span>
                                @endif
                            </td>
                            <td>{{ $item->category?->localized('name') ?? '-' }}</td>
                            <td>{{ $item->targetLabel() }}</td>
                            <td>{{ system_date($item->issued_date) }}</td>
                            <td>
                                @if ($item->file_path)
                                    <a href="{{ asset($item->file_path) }}" target="_blank" rel="noopener" title="{{ ui('Download') }}">
                                        <i class="fa-solid fa-file-pdf text-danger"></i>
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ ui($statuses[$item->instruction_status] ?? 'Active') }}</td>
                            <td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td>
                            <td>
                                <div class="design-actions">
                                    @if ($item->is_active && $item->issued_date && $item->issued_date->lte(today()))
                                        <a href="{{ route('frontend.central-instructions.show', $item) }}" target="_blank" rel="noopener" title="{{ ui('View') }}">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    @endif
                                    @can('central-instructions.edit')
                                        <a href="{{ route('admin.central-instructions.edit', $item) }}" title="{{ ui('Edit') }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endcan
                                    @can('central-instructions.delete')
                                        <form method="POST" action="{{ route('admin.central-instructions.destroy', $item) }}" data-confirm="{{ ui('Delete this record?') }}">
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
        {{ pagination_links($instructions) }}
    </section>
</div>

@include('admin.design.assets')
@push('scripts')
<script>
jQuery(function ($) {
    $('.js-select2').select2({
        width: '180px',
        language: document.documentElement.lang === 'bn' ? 'bn' : 'en'
    });
});
</script>
@endpush
@endsection
