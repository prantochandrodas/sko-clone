@extends('layouts.admin')
@section('title', ui('Contact messages'))
@section('content')
<div class="design-page" data-no-translate>
@include('admin.design.hero',['title'=>'Contact messages','section'=>'Website','subtitle'=>'Messages submitted through the Contact page','icon'=>'fa-envelope'])
<form method="GET" class="design-toolbar"><input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}"><select name="status" class="js-select2"><option value="">{{ ui('All statuses') }}</option>@foreach(\App\Models\ContactMessage::STATUSES as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '')===$status)>{{ ui(ucfirst($status)) }}</option>@endforeach</select><input type="hidden" name="per_page" value="{{ pagination_per_page() }}"><button class="design-button">{{ ui('Search') }}</button><a class="design-button light" href="{{ route('admin.contact-messages.index') }}">{{ ui('Reset') }}</a></form>
<section class="panel"><div class="design-table-wrap"><table class="design-table"><thead><tr><th>{{ ui('Name') }}</th><th>{{ ui('Phone') }}</th><th>{{ ui('Subject') }}</th><th>{{ ui('Status') }}</th><th>{{ ui('Received at') }}</th><th>{{ ui('Actions') }}</th></tr></thead><tbody>
@forelse($messages as $message)<tr><td>{{ $message->name }}</td><td>{{ $message->phone }}</td><td>{{ app()->getLocale()==='bn' ? $message->subject_bn : $message->subject_en }}</td><td>{{ ui(ucfirst($message->status)) }}</td><td>{{ system_datetime($message->created_at) }}</td><td><div class="design-actions"><a href="{{ route('admin.contact-messages.show',$message) }}" title="{{ ui('View') }}"><i class="fa-solid fa-eye"></i></a>@can('contact-messages.delete')<form method="POST" action="{{ route('admin.contact-messages.destroy',$message) }}" data-confirm="{{ ui('Delete this record?') }}">@csrf @method('DELETE')<button class="danger" title="{{ ui('Delete') }}"><i class="fa-solid fa-trash"></i></button></form>@endcan</div></td></tr>
@empty<tr><td colspan="6" class="design-empty">{{ ui('No records found') }}</td></tr>@endforelse
</tbody></table></div>{{ pagination_links($messages) }}</section></div>
@include('admin.design.assets')
@push('scripts')<script>jQuery(function($){$('.js-select2').select2({width:'180px',language:document.documentElement.lang==='bn'?'bn':'en'});});</script>@endpush
@endsection
