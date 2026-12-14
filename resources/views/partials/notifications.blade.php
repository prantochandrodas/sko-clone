@php
    if ($errors->any()) {
        notify()->error()->title(ui('তথ্য যাচাই করুন'))->message(implode("\n", $errors->all()))->duration(12000)->send();
    } elseif (!session()->has('notify')) {
        foreach (['error' => 'error', 'warning' => 'warning', 'info' => 'info', 'success' => 'success', 'status' => 'success'] as $key => $type) {
            $message = session($key);
            if (is_string($message) && $message !== '') {
                notify()->{$type}()->title(ui(ucfirst($type)))->message(ui($message))->send();
                break;
            }
        }
    }
    foreach (['title', 'message'] as $field) {
        if (is_string(session('notify.'.$field))) {
            session()->put('notify.'.$field, ui(session('notify.'.$field)));
        }
    }
@endphp
<div class="app-notifications" id="appNotifications" data-no-translate
    data-validation-message="{{ ui('Please check the highlighted field') }}"
    data-title-success="{{ ui('Success') }}" data-title-error="{{ ui('Error') }}"
    data-title-warning="{{ ui('Warning') }}" data-title-info="{{ ui('Information') }}"
    data-confirm-title="{{ ui('Please confirm') }}" data-confirm-label="{{ ui('Confirm') }}"
    data-cancel-label="{{ ui('Cancel') }}" data-close-label="{{ ui('Close') }}">
    <x-notify::notify />
</div>
@php(session()->forget(['notify', 'status', 'success', 'error', 'warning', 'info']))
@foreach(['success', 'error', 'warning', 'info'] as $notificationType)
    @php(notify()->{$notificationType}()->title('__APP_NOTIFY_TITLE__')->message('__APP_NOTIFY_MESSAGE__')->send())
    <template id="appNotifyTemplate-{{ $notificationType }}">
        @include('notify::notifications.toast')
    </template>
    @php(session()->forget('notify'))
@endforeach
<script type="module" src="{{ asset('vendor/mckenziearts/laravel-notify/dist/notify.js') }}"></script>
<script src="{{ asset('assets/admin/notifications.js').'?v='.filemtime(public_path('assets/admin/notifications.js')) }}"></script>
