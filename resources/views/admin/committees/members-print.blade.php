<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>কমিটির সদস্য তালিকা | SKO</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Hind Siliguri', Arial, sans-serif; color: #111827; margin: 20px; font-size: 13px; }
        .head { border-bottom: 2px solid #061d68; padding-bottom: 10px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: flex-end; }
        .head h1 { margin: 0; font-size: 20px; color: #061d68; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 9px; text-align: left; }
        th { background: #e8f0ff; color: #0f172a; font-weight: 700; }
        .meta { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-bottom: 14px; background: #f8fafc; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; }
        @media print { .no-print { display: none; } body { margin: 8px; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom:12px;">
        <button onclick="window.print()" style="padding:7px 14px;background:#0037d8;color:#fff;border:0;border-radius:6px;cursor:pointer;">প্রিন্ট করুন</button>
    </div>

    <div class="head">
        <div>
            <h1>{{ $systemSettings['system_name'] ?? 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)' }}</h1>
            <p style="margin:3px 0 0;color:#475569;">কমিটির সদস্য তালিকা ({{ system_number($items->count()) }} জন)</p>
        </div>
        <div>তারিখ: {{ system_date(now()) }}</div>
    </div>

    <table>
        <thead>
            <tr><th>#</th><th>সদস্যের নাম</th><th>কমিটি</th><th>সংগঠন</th><th>পদবি</th><th>কর্মস্থল / প্রতিষ্ঠান</th><th>মোবাইল</th><th>অবস্থা</th></tr>
        </thead>
        <tbody>
            @forelse ($items as $member)
                <tr>
                    <td>{{ system_number($loop->iteration) }}</td>
                    <td>{{ $member->displayName() }}@if ($member->member_code)<br><small>{{ $member->member_code }}</small>@endif</td>
                    <td>{{ $member->committee?->name_bn ?? '—' }}</td>
                    <td>{{ $member->committee?->organization?->acronym ?: ($member->committee?->organization?->displayName() ?? '—') }}</td>
                    <td>{{ $member->displayDesignation() }}</td>
                    <td>{{ $member->displayWorkplace() }}</td>
                    <td>{{ $member->phone ?: '—' }}</td>
                    <td>{{ $member->statusLabel() }}</td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;">কোনো কমিটির সদস্য পাওয়া যায়নি।</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
