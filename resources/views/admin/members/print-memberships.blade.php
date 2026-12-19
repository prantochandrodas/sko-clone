@php($reportTitle = $tab === 'renewal' ? 'Renewal' : 'Organization Membership List')
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ ui($reportTitle) }}</title>
@include('admin.members.print-styles')
</head>
<body class="list-report">
@if(!($pdf??false))
<div class="print-toolbar"><div><b>{{ ui('Print preview') }}</b><span>{{ ui('A4 landscape') }}</span></div><div><a href="{{ route('admin.memberships.index', request()->except(['page','format'])) }}">{{ ui('Back') }}</a><button type="button" onclick="window.print()">{{ ui('Print') }}</button></div></div>
@endif
<main class="report-sheet">
<header class="report-letterhead">
@php($logo=\App\Helpers\MemberPdf::imageData($systemSettings['logo_path']??null))
<div class="report-logo">@if($logo)<img src="{{ $logo }}" alt="{{ $systemSettings['short_name'] }}">@else<span>{{ $systemSettings['short_name'] }}</span>@endif</div>
<div class="report-brand"><h1>{{ $systemSettings['system_name'] }}</h1><p>{{ $systemSettings[app()->getLocale()==='en'?'slogan_en':'slogan_bn']??'শিক্ষক-কর্মচারীর ঐক্য, অধিকার ও কল্যাণ' }}</p></div>
<div class="report-issue"><span>{{ ui('Generated at') }}</span><b>{{ system_date(system_now()) }}</b><small>{{ system_datetime(system_now()) }}</small></div>
</header>
<div class="report-title"><div><span class="report-eyebrow">{{ ui('Members and personal information') }}</span><h2>{{ ui($reportTitle) }}</h2></div><div class="report-reference">{{ ui('Total records') }}: {{ system_number($memberships->count()) }}</div></div>
<div class="report-summary"><div><span>{{ ui('Total records') }}</span><strong>{{ system_number($memberships->count()) }}</strong></div><div><span>{{ ui('Prepared by') }}</span><b>{{ auth()->user()?->name }}</b></div><div><span>{{ ui('Report scope') }}</span><b>{{ ui(empty($filterSummary)?'All accessible members':'Filtered members') }}</b></div></div>
@if(!empty($filterSummary))<div class="report-filters"><strong>{{ ui('Applied filters') }}</strong>@foreach($filterSummary as $label=>$value)<span>{{ ui($label) }}: <b>{{ $value }}</b></span>@endforeach</div>@endif
<table class="report-table"><colgroup><col style="width:4%"><col style="width:11%"><col style="width:19%"><col style="width:10%"><col style="width:14%"><col style="width:12%"><col style="width:13%"><col style="width:9%"><col style="width:8%"></colgroup><thead><tr><th>#</th><th>{{ ui('Member ID') }}</th><th>{{ ui('Member') }}</th><th>{{ ui('Phone') }}</th><th>{{ ui('Organization') }}</th><th>{{ ui('Membership type') }}</th><th>{{ ui('Validity period') }}</th><th>{{ ui('Status') }}</th><th>{{ ui('Fee') }}</th></tr></thead><tbody>
@forelse($memberships as $membership)
@php($member = $membership->member)
@php($payment = $payments->get($membership->member_id.'-'.$membership->organization_id))
<tr>
<td class="row-number">{{ system_number($loop->iteration) }}</td>
<td class="report-code">{{ $member?->member_code }}</td>
<td><b>{{ $member?->name_bn }}</b><small>{{ $member?->name_en }}</small></td>
<td class="report-phone">{{ $member?->phone ?: ui('Not provided') }}</td>
<td>{{ $membership->organization?->acronym ?: $membership->organization?->displayName() }}</td>
<td>{{ $membership->member_type ? membership_type_name($membership->member_type) : ui('Not provided') }}</td>
<td>@if($membership->starts_at || $membership->expires_at){{ $membership->starts_at ? system_date($membership->starts_at) : '—' }}<small>{{ $membership->expires_at ? system_date($membership->expires_at) : '—' }}</small>@else{{ ui('Not provided') }}@endif</td>
<td>{{ ui(ucfirst(str_replace('-', ' ', $membership->application_status))) }}@if($membership->application_status === 'approved' && $membership->expires_at && $membership->expires_at->toDateString() < $today)<small>{{ ui('Expired') }}</small>@endif</td>
<td>@if($payment)৳ {{ system_number($payment->amount) }}<small>{{ ui($payment->payment_status === 'verified' ? 'Paid' : ucfirst(str_replace('-', ' ', $payment->payment_status))) }}</small>@else&mdash;@endif</td>
</tr>
@empty
<tr><td colspan="9" class="report-empty">{{ ui('No records found') }}</td></tr>
@endforelse
</tbody></table>
<div class="report-end">{{ ui('End of report') }} &middot; {{ ui('Total records') }}: {{ system_number($memberships->count()) }}</div>
<footer class="report-footer"><span>{{ $systemSettings['system_name'] }}</span><span>{{ ui($reportTitle) }}</span></footer>
</main>
</body></html>
