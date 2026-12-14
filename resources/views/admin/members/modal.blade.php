<div class="modal fade member-view-modal md-page" id="memberViewModal" tabindex="-1" aria-labelledby="memberViewModalTitle" aria-hidden="true" data-no-translate data-auto-open="true" data-close-url="{{ route('admin.members.index',request()->except('view_member')) }}">
<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"><div class="modal-content">
<div class="modal-header"><div><small>{{ ui('Members and personal information') }}</small><h2 class="modal-title" id="memberViewModalTitle">{{ ui('Registered member details') }}</h2></div><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="{{ ui('Close') }}"></button></div>
<div class="modal-body">@include('admin.members.profile')</div>
<div class="modal-footer"><span class="member-modal-code">{{ $member->member_code }}</span><div class="md-actions">
@can('members.print')<a class="md-button" target="_blank" href="{{ route('admin.members.show.print',$member) }}"><i class="fa-solid fa-print" aria-hidden="true"></i>{{ ui('Print') }}</a>@endcan
@can('members.pdf')<a class="md-button md-primary" href="{{ route('admin.members.show.pdf',$member) }}"><i class="fa-regular fa-file-pdf" aria-hidden="true"></i>{{ ui('Download PDF') }}</a>@endcan
<button class="md-button" type="button" data-bs-dismiss="modal">{{ ui('Close') }}</button>
</div></div>
</div></div>
</div>
