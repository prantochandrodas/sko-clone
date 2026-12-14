@extends('layouts.admin')
@section('title', ui('Organization types'))
@section('content')
<div class="design-page" data-no-translate>
    @include('admin.design.hero', ['title'=>'Organization types','section'=>'Organization management','subtitle'=>'Manage organization types in Bangla and English'])
    <form class="design-toolbar" method="GET" action="{{ route('admin.organization-types.index') }}"><input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
        @can('organization-types.view')
            <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search name or code') }}">
            <button class="design-button">{{ ui('Search') }}</button>
            <a class="design-button light" href="{{ route('admin.organization-types.index') }}">{{ ui('Reset') }}</a>
        @endcan
        @can('organization-types.create')
            <button type="button" class="design-button green" data-bs-toggle="modal" data-bs-target="#organizationTypeModal" data-type-create>+ {{ ui('Add organization type') }}</button>
        @endcan
    </form>
    @can('organization-types.view')
        <section class="panel">
            <div class="design-table-wrap">
                <table class="design-table">
                    <thead><tr><th>#</th><th>{{ ui('Name (Bangla)') }}</th><th>{{ ui('Name (English)') }}</th><th>{{ ui('Code') }}</th><th>{{ ui('Organizations') }}</th><th>{{ ui('Actions') }}</th></tr></thead>
                    <tbody>
                    @forelse($organizationTypes as $organizationType)
                        <tr>
                            <td>{{ $organizationTypes->firstItem()+$loop->index }}</td>
                            <td><b>{{ $organizationType->name_bn }}</b></td><td>{{ $organizationType->name_en }}</td>
                            <td><span class="design-code">{{ $organizationType->code }}</span></td><td>{{ $organizationType->organizations_count }}</td>
                            <td><div class="design-actions">
                                @can('organization-types.edit')
                                    <button type="button" data-bs-toggle="modal" data-bs-target="#organizationTypeModal"
                                        data-type-record="{{ json_encode($organizationType->only(['name_bn','name_en','code','description_bn','description_en'])) }}"
                                        data-type-update-url="{{ route('admin.organization-types.update', $organizationType) }}"
                                        title="{{ ui('Edit') }}"><i class="fa-solid fa-pen-to-square"></i></button>
                                @endcan
                                @can('organization-types.delete')
                                    <form method="POST" action="{{ route('admin.organization-types.destroy', $organizationType) }}" data-confirm="{{ ui('Delete this record?') }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="danger" title="{{ ui('Delete') }}" @disabled($organizationType->organizations_count>0)><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                @endcan
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="design-empty">{{ ui('No records found') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="design-pagination">{{ pagination_links($organizationTypes) }}</div>
        </section>
    @endcan
    @canany(['organization-types.create', 'organization-types.edit'])
        @include('admin.organization-types.form')
    @endcanany
</div>
@include('admin.design.assets')
@push('scripts')
    <script src="{{ asset('assets/admin/organization-types.js') }}"></script>
@endpush
@endsection
