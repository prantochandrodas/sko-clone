<div class="md-toolbar">
    <a class="md-button"
        href="{{ $backUrl ?? route(auth()->user()?->can('members.view') ? 'admin.members.index' : 'admin.member.index') }}">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>{{ ui($backLabel ?? 'Back to list') }}
    </a>
    <div class="md-actions">
        <a class="md-button md-small md-green-text" href="{{ request()->fullUrlWithQuery(['format' => 'csv']) }}">
            <i class="fa-solid fa-file-excel" aria-hidden="true"></i>{{ ui('Export CSV') }}
        </a>
        @can('members.print')
            <a class="md-button md-small" target="_blank" href="{{ route('admin.members.show.print', $member) }}">
                <i class="fa-solid fa-print" aria-hidden="true"></i>{{ ui('Print') }}
            </a>
        @endcan
        @can('members.pdf')
            <a class="md-button md-small" href="{{ route('admin.members.show.pdf', $member) }}">
                <i class="fa-regular fa-file-pdf" aria-hidden="true"></i>{{ ui('Download PDF') }}
            </a>
        @endcan
        @can('persons.edit')
            <a class="md-button md-success" href="{{ route('admin.members.edit', $member) }}">
                <i class="fa-solid fa-pen" aria-hidden="true"></i>{{ ui('Edit profile') }}
            </a>
        @endcan
    </div>
</div>
