@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/organization.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
@endpush
@pushOnce('scripts','member-form-script')
<script src="{{ asset('assets/admin/member-form.js') }}"></script>
@endPushOnce
@pushOnce('scripts','member-view-script')
<script src="{{ asset('assets/admin/member-view.js') }}"></script>
@endPushOnce
