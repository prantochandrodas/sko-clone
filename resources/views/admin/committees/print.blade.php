<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ $single ? $committees->first()?->name_bn : 'কমিটির তালিকা' }} | SKO</title>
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
    @unless ($pdf)
        <div class="no-print" style="margin-bottom:12px;">
            <button onclick="window.print()" style="padding:7px 14px;background:#0037d8;color:#fff;border:0;border-radius:6px;cursor:pointer;">প্রিন্ট করুন</button>
        </div>
    @endunless

    <div class="head">
        <div>
            <h1>{{ $systemSettings['system_name'] ?? 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)' }}</h1>
            <p style="margin:3px 0 0;color:#475569;">{{ $single ? 'কমিটির বিস্তারিত প্রতিবেদন' : 'কমিটির তালিকা' }}</p>
        </div>
        <div>তারিখ: {{ system_date(now()) }}</div>
    </div>

    @if ($single && ($committee = $committees->first()))
        <h2 style="color:#061d68;margin:0 0 8px;">{{ $committee->name_bn }}</h2>
        <div class="meta">
            <div><strong>সংগঠন:</strong> {{ $committee->organizationDisplayName() }}</div>
            <div><strong>স্মারক নং:</strong> {{ $committee->reference_no ?: '—' }}</div>
            <div><strong>কমিটির ধরন / স্তর:</strong> {{ $committee->committeeType?->localizedName() ?? '—' }} / {{ $committee->levelLabel() }}</div>
            <div><strong>এলাকা:</strong> {{ $committee->locationLabel() }}</div>
            <div><strong>কার্যকাল:</strong> {{ $committee->localizedTenure() }}</div>
            <div><strong>মেয়াদ শেষ / অবস্থা:</strong> {{ $committee->end_date ? system_date($committee->end_date) : '—' }} / {{ $committee->statusLabel() }}</div>
        </div>

        <h3>সদস্য তালিকা</h3>
        <table>
            <thead>
                <tr><th>#</th><th>নাম</th><th>পদবি</th><th>কর্মস্থল / প্রতিষ্ঠান</th><th>মোবাইল</th></tr>
            </thead>
            <tbody>
                @forelse ($committee->committeeMembers as $idx => $member)
                    <tr>
                        <td>{{ system_number($idx + 1) }}</td>
                        <td>{{ $member->displayName() }}</td>
                        <td>{{ $member->displayDesignation() }}</td>
                        <td>{{ $member->displayWorkplace() }}</td>
                        <td>{{ $member->phone ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;">কোনো সদস্য তালিকাভুক্ত হয়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    @else
        <table>
            <thead>
                <tr><th>#</th><th>কমিটির নাম</th><th>সংগঠন</th><th>ধরন / স্তর</th><th>এলাকা</th><th>কার্যকাল</th><th>মেয়াদ শেষ</th><th>সদস্য</th><th>অবস্থা</th></tr>
            </thead>
            <tbody>
                @forelse ($committees as $idx => $committee)
                    <tr>
                        <td>{{ system_number($idx + 1) }}</td>
                        <td>{{ $committee->name_bn }}</td>
                        <td>{{ $committee->organization?->acronym ?: ($committee->organization?->displayName() ?? '—') }}</td>
                        <td>{{ $committee->committeeType?->localizedName() ?? '—' }}<br><small>{{ $committee->levelLabel() }}</small></td>
                        <td>{{ $committee->locationLabel() }}</td>
                        <td>{{ $committee->localizedTenure() }}</td>
                        <td>{{ $committee->end_date ? system_date($committee->end_date) : '—' }}</td>
                        <td>{{ system_number($committee->displayMemberCount()) }}</td>
                        <td>{{ $committee->statusLabel() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align:center;">কোনো কমিটি পাওয়া যায়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif
</body>
</html>
