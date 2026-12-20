@extends('layouts.admin')
@section('title', ui('Member service requests'))

@section('content')
<div class="md-page ma-page" data-no-translate data-design-reference="28">
    @include('admin.design.hero', [
        'title' => 'Member service requests',
        'section' => 'Member Services',
        'subtitle' => 'Review and update member service, complaint and welfare requests',
        'icon' => 'fa-hand-holding-heart',
    ])

    @if (session('success'))
        <div class="md-success-box" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" style="margin: 10px 0;">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <nav class="ma-tabs" aria-label="{{ ui('Request status') }}">
        @foreach ([
            '' => ['All requests', 'fa-list'],
            'pending' => ['Pending', 'fa-hourglass-half'],
            'under-review' => ['Under review', 'fa-magnifying-glass'],
            'in-progress' => ['In progress', 'fa-spinner'],
            'completed' => ['Completed', 'fa-circle-check'],
            'rejected' => ['Rejected', 'fa-circle-xmark'],
        ] as $value => [$label, $icon])
            <a href="{{ route('admin.member-requests.index', [...request()->except(['page', 'status', 'selected']), ...($value !== '' ? ['status' => $value] : [])]) }}"
               class="{{ (request('status') ?? '') === $value ? 'active' : '' }}">
                <i class="fa-solid {{ $icon }}"></i>
                <span>{{ ui($label) }}</span>
            </a>
        @endforeach
    </nav>

    <div class="ma-stats">
        @foreach ([
            ['Total requests', $counts->sum(), 'fa-inbox', 'blue'],
            ['Pending', $counts->get('pending', 0), 'fa-hourglass-half', 'orange'],
            ['Under review', $counts->get('under-review', 0), 'fa-magnifying-glass', 'purple'],
            ['In progress', $counts->get('in-progress', 0), 'fa-spinner', 'blue'],
            ['Completed', $counts->get('completed', 0), 'fa-circle-check', 'green'],
            ['Rejected', $counts->get('rejected', 0), 'fa-circle-xmark', 'red'],
        ] as [$label, $total, $icon, $tone])
            <div class="ma-stat ma-tone-{{ $tone }}">
                <i class="fa-solid {{ $icon }}"></i>
                <div>
                    <span>{{ ui($label) }}</span>
                    <strong>{{ system_number($total) }}</strong>
                </div>
            </div>
        @endforeach
    </div>

    <form class="md-person-form ma-filter" method="GET" action="{{ route('admin.member-requests.index') }}">
        <label class="md-field ma-search">
            <span>{{ ui('Search') }}</span>
            <div class="ma-search-input">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input name="search" value="{{ request('search') }}" maxlength="100" placeholder="{{ ui('Search member, subject or details') }}">
            </div>
        </label>

        <label class="md-field">
            <span>{{ ui('Organization') }}</span>
            <select class="js-select2" name="organization_id">
                <option value="">{{ ui('All organizations') }}</option>
                @foreach ($organizations as $organization)
                    <option value="{{ $organization->id }}" @selected((string) request('organization_id') === (string) $organization->id)>
                        {{ $organization->displayName() }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="md-field">
            <span>{{ ui('Request type') }}</span>
            <select class="js-select2" name="type">
                <option value="">{{ ui('All types') }}</option>
                @foreach ($types as $type)
                    <option value="{{ $type }}" @selected(request('type') === $type)>
                        {{ ui(ucfirst($type)) }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="md-field">
            <span>{{ ui('Status') }}</span>
            <select class="js-select2" name="status">
                <option value="">{{ ui('All statuses') }}</option>
                @foreach (\App\Models\MemberServiceRequest::STATUSES as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ ui(ucfirst(str_replace('-', ' ', $status))) }}
                    </option>
                @endforeach
            </select>
        </label>

        <div class="md-field">
            <label for="request-from">{{ ui('Submitted date') }}</label>
            <div class="ma-date-range">
                <input id="request-from" type="date" name="from_date" value="{{ request('from_date') }}" aria-label="{{ ui('Submitted from') }}">
                <input type="date" name="to_date" value="{{ request('to_date') }}" aria-label="{{ ui('Submitted to') }}">
            </div>
        </div>

        <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">

        <div class="ma-filter-actions">
            <button class="md-button md-primary" type="submit">
                <i class="fa-solid fa-magnifying-glass"></i> {{ ui('Search') }}
            </button>
            <a class="md-button" href="{{ route('admin.member-requests.index') }}">
                <i class="fa-solid fa-arrows-rotate"></i> {{ ui('Reset') }}
            </a>
        </div>
    </form>

    <div class="md-queue-layout">
        <section class="md-panel ma-list">
            <div class="ma-panel-title">
                <h2>
                    <i class="fa-solid fa-hand-holding-heart"></i>
                    {{ ui('Member requests') }}
                    <small>({{ system_number($requests->total()) }})</small>
                </h2>
                <div class="md-actions">
                    <button type="button" class="md-button" onclick="window.print()">
                        <i class="fa-solid fa-print"></i> {{ ui('Print') }}
                    </button>
                </div>
            </div>

            <div class="md-table-wrap" id="request-results">
                <table class="md-table ma-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ ui('Member') }}</th>
                            <th>{{ ui('Request') }}</th>
                            <th>{{ ui('Organization') }}</th>
                            <th>{{ ui('Submitted') }}</th>
                            <th>{{ ui('Status') }}</th>
                            <th>{{ ui('Review') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $requestItem)
                            <tr class="{{ $selected?->id === $requestItem->id ? 'md-selected' : '' }}">
                                <td>{{ system_number($requests->firstItem() + $loop->index) }}</td>
                                <td>
                                    <div class="ma-applicant">
                                        @include('admin.membership-applications.avatar', ['person' => $requestItem->member])
                                        <div>
                                            <b>{{ $requestItem->member->displayName() }}</b>
                                            <small>{{ $requestItem->member->member_code }}</small>
                                            <small>{{ $requestItem->member->phone }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td style="white-space: normal; min-width: 220px;">
                                    <b>{{ $requestItem->subject }}</b>
                                    <span class="ma-member-type" style="margin-top:4px;">{{ ui(ucfirst($requestItem->type)) }}</span>
                                    <small style="display:block;margin-top:4px;">{{ \Illuminate\Support\Str::limit($requestItem->details, 90) }}</small>
                                </td>
                                <td>{{ $requestItem->organization?->displayName() ?? ui('Central SKO') }}</td>
                                <td>
                                    <span class="ma-date">
                                        <i class="fa-regular fa-calendar-days"></i>
                                        {{ system_datetime($requestItem->created_at) }}
                                    </span>
                                </td>
                                <td>
                                    @include('admin.membership-design.badge', ['state' => $requestItem->status])
                                </td>
                                <td>
                                    <div class="ma-row-actions">
                                        <a class="md-icon-button"
                                           href="{{ request()->fullUrlWithQuery(['selected' => $requestItem->id]) }}#request-review"
                                           title="{{ ui('Review') }}"
                                           aria-label="{{ ui('Review') }}">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="md-empty">{{ ui('No member requests found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="md-pagination">
                {{ pagination_links($requests, 'request-results') }}
            </div>
        </section>

        <aside class="md-stack" id="request-review">
            @if ($selected)
                <section class="md-panel">
                    <h2><i class="fa-regular fa-user"></i> {{ ui('Applicant details') }}</h2>
                    <div class="md-name-cell">
                        @include('admin.membership-applications.avatar', ['person' => $selected->member, 'large' => true])
                        <div>
                            <b>{{ $selected->member->displayName() }}</b>
                            <small>{{ $selected->member->member_code }}</small>
                            <small>{{ $selected->member->phone }}</small>
                            @if ($selected->member->email)
                                <small>{{ $selected->member->email }}</small>
                            @endif
                        </div>
                    </div>
                </section>

                <section class="md-panel">
                    <h2><i class="fa-solid fa-file-lines"></i> {{ ui('Request details') }}</h2>
                    <dl class="md-facts">
                        <div>
                            <dt>{{ ui('Subject') }}</dt>
                            <dd>{{ $selected->subject }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Request type') }}</dt>
                            <dd><span class="md-type">{{ ui(ucfirst($selected->type)) }}</span></dd>
                        </div>
                        <div>
                            <dt>{{ ui('Organization') }}</dt>
                            <dd>{{ $selected->organization?->displayName() ?? ui('Central SKO') }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Submitted') }}</dt>
                            <dd>{{ system_datetime($selected->created_at) }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Status') }}</dt>
                            <dd>@include('admin.membership-design.badge', ['state' => $selected->status])</dd>
                        </div>
                        @if ($selected->reviewed_at)
                            <div>
                                <dt>{{ ui('Reviewed at') }}</dt>
                                <dd>{{ system_datetime($selected->reviewed_at) }}</dd>
                            </div>
                        @endif
                        @if ($selected->reviewer)
                            <div>
                                <dt>{{ ui('Reviewed by') }}</dt>
                                <dd>{{ $selected->reviewer->name }}</dd>
                            </div>
                        @endif
                    </dl>
                    <div style="margin-top: 12px; padding: 10px 12px; border-radius: 8px; background: #f4f7ff; border: 1px solid #dbe6fa;">
                        <strong style="display:block;font-size:12px;color:#112054;margin-bottom:4px;">{{ ui('Details') }}</strong>
                        <p style="margin:0;font-size:12px;line-height:1.6;color:#344766;white-space:pre-line;">{{ $selected->details }}</p>
                    </div>
                </section>

                @can('member-requests.update')
                    <section class="md-panel">
                        <h2><i class="fa-solid fa-clipboard-check"></i> {{ ui('Review and response') }}</h2>
                        <form method="POST" action="{{ route('admin.member-requests.update', $selected) }}" class="md-person-form">
                            @csrf
                            @method('PUT')

                            <label class="md-field">
                                <span>{{ ui('Status') }}</span>
                                <select name="status" class="js-select2" required>
                                    @foreach (\App\Models\MemberServiceRequest::STATUSES as $status)
                                        <option value="{{ $status }}" @selected(old('status', $selected->status) === $status)>
                                            {{ ui(ucfirst(str_replace('-', ' ', $status))) }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>

                            <label class="md-field">
                                <span>{{ ui('Admin note') }}</span>
                                <textarea name="admin_note" rows="4" maxlength="2000" placeholder="{{ ui('Reply or review note') }}">{{ old('admin_note', $selected->admin_note) }}</textarea>
                            </label>

                            <button class="md-button md-primary md-block" type="submit">
                                <i class="fa-solid fa-check"></i> {{ ui('Save review') }}
                            </button>
                        </form>
                    </section>
                @endcan
            @else
                <section class="md-panel md-center">
                    <h2><i class="fa-regular fa-inbox"></i> {{ ui('Request details') }}</h2>
                    <p class="md-muted">{{ ui('No member requests found') }}</p>
                </section>
            @endif
        </aside>
    </div>
</div>

@include('admin.membership-applications.assets')
@push('styles')
<style>
.md-state-completed{background:#dff7df;color:#118a23}
.md-state-in-progress{background:#e5eaff;color:#1546e5}
</style>
@endpush
@push('scripts')
<script>
jQuery(function ($) {
    $('.js-select2').select2({
        width: '100%',
        minimumResultsForSearch: 6,
        language: document.documentElement.lang === 'bn' ? 'bn' : 'en'
    });
});
</script>
@endpush
@endsection
