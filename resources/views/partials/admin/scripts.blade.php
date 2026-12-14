@include('partials.localization')
<script>window.systemSettings = {{ $systemSettingsJson }};</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
@if(app()->getLocale() === 'bn')<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/i18n/bn.js"></script>@endif
<script src="{{ asset('assets/admin/pagination.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/admin/script.js') }}"></script>
