<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ ui('Membership application list') }} | SKO</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        @page { size: A4 landscape; margin: 10mm; }
        body { font-family: 'Hind Siliguri', Arial, sans-serif; color: #111827; margin: 20px; font-size: 12px; }
        .head { border-bottom: 2px solid #061d68; padding-bottom: 10px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: flex-end; }
        .head h1 { margin: 0; font-size: 20px; color: #061d68; }
        .head p { margin: 3px 0 0; color: #475569; }
        .filters { margin-bottom: 8px; color: #475569; }
        .filters span { margin-right: 16px; }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { break-inside: avoid; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: left; vertical-align: top; }
        th { background: #e8f0ff; font-weight: 700; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        @media print { .no-print { display: none; } body { margin: 0; font-size: 10px; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom:12px;">
        <button onclick="window.print()" style="padding:7px 14px;background:#0037d8;color:#fff;border:0;border-radius:6px;cursor:pointer;">{{ ui('Print') }}</button>
    </div>

    <div class="head">
        <div>
            <h1>{{ $systemSettings['system_name'] ?? 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)' }}</h1>
            <p>{{ ui('Membership application list') }} ({{ system_number($rows->count()) }})</p>
        </div>
        <div>{{ system_date(now()) }}</div>
    </div>

    @if ($filterSummary)
        <div class="filters">
            @foreach ($filterSummary as $label => $value)
                <span><b>{{ ui($label) }}:</b> {{ $value }}</span>
            @endforeach
        </div>
    @endif

    <table>
        <thead>
            <tr><th>#</th><th>{{ ui('Application ID') }}</th><th>{{ ui('Applicant') }}</th><th>{{ ui('Organization') }}</th><th>{{ ui('Membership type') }}</th><th>{{ ui('Submitted at') }}</th><th>{{ ui('Validity period') }}</th><th>{{ ui('Payment') }}</th><th>{{ ui('Status') }}</th></tr>
        </thead>
        <tbody>
            @forelse ($rows as $application)
                @php($payment = $payments->get($application->member_id.'-'.$application->organization_id))
                <tr>
                    <td>{{ system_number($loop->iteration) }}</td>
                    <td>{{ $application->code() }}</td>
                    <td>{{ $application->member->name_bn }}<br><small>{{ $application->member->name_en }}</small><br><small>{{ $application->member->member_code }}</small></td>
                    <td>{{ $application->organization->displayName() }}</td>
                    <td>{{ membership_type_name($application->member_type) }}</td>
                    <td>{{ system_datetime($application->created_at) }}</td>
                    <td>{{ $application->starts_at ? system_date($application->starts_at) : ui('Not provided') }}<br>{{ $application->expires_at ? system_date($application->expires_at) : ui('Not provided') }}</td>
                    <td>{{ $payment?->payment_status === 'verified' ? ui('Paid') : (app()->getLocale() === 'en' ? 'Unpaid' : 'অপরিশোধিত') }}</td>
                    <td>@include('admin.membership-design.badge', ['state' => $application->application_status])</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center;">{{ ui('No records found') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
