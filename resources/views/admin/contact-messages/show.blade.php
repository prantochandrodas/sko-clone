@extends('layouts.admin')
@section('title', ui('Contact message'))
@section('content')
<div class="design-page" data-no-translate>
@include('admin.design.hero',['title'=>'Contact message','section'=>'Website','subtitle'=>'Messages submitted through the Contact page','icon'=>'fa-envelope'])
<section class="panel"><h2>{{ app()->getLocale()==='bn' ? $message->subject_bn : $message->subject_en }}</h2><p>{{ $message->name }} · {{ $message->phone }} @if($message->email) · {{ $message->email }} @endif</p><p>{{ system_datetime($message->created_at) }} · {{ ui(ucfirst($message->status)) }}</p><div style="white-space:pre-line">{{ $message->message }}</div>
<div class="design-toolbar">@can('contact-messages.edit')<form method="POST" action="{{ route('admin.contact-messages.update',$message) }}">@csrf @method('PATCH')<label>{{ ui('Status') }} <select name="status" class="js-select2">@foreach(\App\Models\ContactMessage::STATUSES as $status)<option value="{{ $status }}" @selected($message->status===$status)>{{ ui(ucfirst($status)) }}</option>@endforeach</select></label><button class="design-button green">{{ ui('Save') }}</button></form>@endcan @can('contact-messages.view')<a class="design-button light" href="{{ route('admin.contact-messages.index') }}">{{ ui('Back to list') }}</a>@endcan</div>
</section></div>
@include('admin.design.assets')
@push('scripts')<script>jQuery(function($){$('.js-select2').select2({width:'180px',language:document.documentElement.lang==='bn'?'bn':'en'});});</script>@endpush
@endsection
