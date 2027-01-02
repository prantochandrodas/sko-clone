<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ ui('Member ID Card') }} | {{ $systemSettings['system_name'] ?? 'SKO' }}</title>
    <link rel="stylesheet" href="{{ asset('assets/member/assets/vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/member/css/pages.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/member/css/laravel-member.css') }}">
    <style>
        body { margin: 0; background: #eef2f7; }
        .id-card-print-page { min-height: 100vh; padding: 24px; }
        .id-card-print-actions { max-width: 900px; margin: 0 auto 16px; text-align: right; }
        .id-card-print-actions button { border: 0; border-radius: 8px; padding: 10px 16px; background: #0b55a0; color: #fff; cursor: pointer; }
        @media print {
            @page { margin: 8mm; }
            body { background: #fff; }
            .id-card-print-page { min-height: 0; padding: 0; }
            .id-card-print-actions, .qid-hero, .qid-bar, .qid-actions, .qid-info { display: none !important; }
            .page.qid, .sko-id-wrap { margin: 0 !important; padding: 0 !important; }
            .sko-id-card { box-shadow: none !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }
    </style>
</head>

<body>
    <div class="id-card-print-page">
        <div class="id-card-print-actions">
            <button type="button" onclick="window.print()"><i class="fa-solid fa-print"></i> {{ ui('Print ID Card') }}</button>
        </div>
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const box = document.getElementById('memberIdQr');
            if (!box || typeof qrcode === 'undefined' || !box.dataset.qrUrl) {
                return;
            }
            const qr = qrcode(0, 'M');
            qr.addData(box.dataset.qrUrl);
            qr.make();
            box.innerHTML = qr.createSvgTag({ cellSize: 4, margin: 0, scalable: true });
        });
    </script>
</body>

</html>
