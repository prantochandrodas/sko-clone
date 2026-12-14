<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ ui($single?'Registered member details':'Registered member list') }}</title>
@include('admin.members.print-styles')
</head>
<body class="{{ $single?'profile-report':'list-report' }}">
@if(!($pdf??false))
<div class="print-toolbar"><div><b>{{ ui('Print preview') }}</b><span>{{ ui($single?'A4 portrait':'A4 landscape') }}</span></div><div><a href="{{ $single?route('admin.members.index',['view_member'=>$members->first()?->id]):route('admin.members.index',request()->except(['page','view_member'])) }}">{{ ui('Back') }}</a><button type="button" onclick="window.print()">{{ ui('Print') }}</button></div></div>
@endif
<main class="report-sheet">
<header class="report-letterhead">
@php($logo=\App\Helpers\MemberPdf::imageData($systemSettings['logo_path']??null))
<div class="report-logo">@if($logo)<img src="{{ $logo }}" alt="{{ $systemSettings['short_name'] }}">@else<span>{{ $systemSettings['short_name'] }}</span>@endif</div>
<div class="report-brand"><h1>{{ $systemSettings['system_name'] }}</h1><p>{{ $systemSettings[app()->getLocale()==='en'?'slogan_en':'slogan_bn']??'শিক্ষক-কর্মচারীর ঐক্য, অধিকার ও কল্যাণ' }}</p></div>
<div class="report-issue"><span>{{ ui('Generated at') }}</span><b>{{ system_date(system_now()) }}</b><small>{{ system_datetime(system_now()) }}</small></div>
</header>
<div class="report-title"><div><span class="report-eyebrow">{{ ui('Members and personal information') }}</span><h2>{{ ui($single?'Registered member details':'Registered member list') }}</h2></div><div class="report-reference">{{ $single?$members->first()?->member_code:ui('Total records').': '.system_number($members->count()) }}</div></div>
@if($single)
@foreach($members as $member)
@include('admin.members.print-profile')
@endforeach
@else
<div class="report-summary"><div><span>{{ ui('Total records') }}</span><strong>{{ system_number($members->count()) }}</strong></div><div><span>{{ ui('Prepared by') }}</span><b>{{ auth()->user()?->name }}</b></div><div><span>{{ ui('Report scope') }}</span><b>{{ ui(empty($filterSummary)?'All accessible members':'Filtered members') }}</b></div></div>
@if(!empty($filterSummary))<div class="report-filters"><strong>{{ ui('Applied filters') }}</strong>@foreach($filterSummary as $label=>$value)<span>{{ ui($label) }}: <b>{{ $value }}</b></span>@endforeach</div>@endif
<table class="report-table"><colgroup><col style="width:4%"><col style="width:11%"><col style="width:18%"><col style="width:10%"><col style="width:11%"><col style="width:11%"><col style="width:16%"><col style="width:11%"><col style="width:8%"></colgroup><thead><tr><th>#</th><th>{{ ui('Member code') }}</th><th>{{ ui('Name') }}</th><th>{{ ui('Phone') }}</th><th>{{ ui('Profession') }}</th><th>{{ ui('Designation') }}</th><th>{{ ui('Workplace') }}</th><th>{{ ui('Organization') }}</th><th>{{ ui('District') }}</th></tr></thead><tbody>
@forelse($members as $member)<tr><td class="row-number">{{ system_number($loop->iteration) }}</td><td class="report-code">{{ $member->member_code }}</td><td><b>{{ $member->name_bn }}</b><small>{{ $member->name_en }}</small></td><td class="report-phone">{{ $member->phone?:ui('Not provided') }}</td><td>{{ $member->profession?->displayName()??ui('Not provided') }}</td><td>{{ $member->designation?->displayName()??ui('Not provided') }}</td><td>{{ $member->workplace?:ui('Not provided') }}</td><td>{{ $member->organizationNames()?:ui('Not provided') }}</td><td>{{ $member->district?->displayName()??ui('Not provided') }}</td></tr>@empty<tr><td colspan="9" class="report-empty">{{ ui('No records found') }}</td></tr>@endforelse
</tbody></table>
<div class="report-end">{{ ui('End of report') }} &middot; {{ ui('Total records') }}: {{ system_number($members->count()) }}</div>
@endif
<footer class="report-footer"><span>{{ $systemSettings['system_name'] }}</span><span>{{ ui($single?'Registered member details':'Registered member list') }}</span></footer>
</main>
</body></html>
