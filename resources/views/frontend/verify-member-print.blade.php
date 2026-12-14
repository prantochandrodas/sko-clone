<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>{{ ui('সদস্য যাচাই প্রতিবেদন') }} - {{ $member['member_code'] }}</title>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            font-family: 'Noto Sans Bengali', 'Kalpurush', sans-serif;
            font-size: 12px;
            color: #1f2937;
            margin: 0;
        }

        .page {
            width: 190mm;
            margin: 0 auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #0b3a8c;
            padding-bottom: 8px;
        }

        .top img {
            height: 40px;
        }

        .top h1 {
            font-size: 18px;
            margin: 0;
            color: #0b3a8c;
        }

        .top small {
            color: #6b7280;
        }

        .badge {
            border: 1px solid #0b3a8c;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 11px;
            color: #0b3a8c;
        }

        .success {
            background: #ecfdf5;
            border: 1px solid #86efac;
            border-radius: 8px;
            padding: 10px 14px;
            margin: 14px 0;
        }

        .success strong {
            display: block;
            color: #15803d;
            font-size: 14px;
        }

        .card {
            border: 1px solid #d1d5db;
            border-top: 4px solid #0b3a8c;
            border-radius: 10px;
            padding: 16px;
            display: flex;
            gap: 16px;
        }

        .left {
            width: 130px;
            text-align: center;
        }

        .photo {
            width: 130px;
            height: 160px;
            object-fit: cover;
            border: 1px solid #d1d5db;
            border-radius: 8px;
        }

        .pill {
            display: block;
            background: #15803d;
            color: #fff;
            border-radius: 20px;
            padding: 3px 0;
            margin: 8px 0;
            font-size: 11px;
        }

        #qr svg {
            width: 110px;
            height: 110px;
        }

        .right {
            flex: 1;
        }

        .org {
            border-bottom: 2px solid #0b3a8c;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .org h2 {
            margin: 0;
            font-size: 15px;
            color: #0b3a8c;
        }

        .org small {
            color: #6b7280;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .cell {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 6px 10px;
        }

        .cell.wide {
            grid-column: span 2;
        }

        .cell.id {
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .cell small {
            display: block;
            color: #6b7280;
            font-size: 10px;
        }

        .cell strong {
            font-size: 13px;
        }

        .verified {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 14px;
        }

        .verified img {
            height: 60px;
        }

        .note {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 8px 12px;
            margin-top: 14px;
            font-size: 11px;
            color: #4b5563;
        }

        .bottom {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #e5e7eb;
            margin-top: 14px;
            padding-top: 8px;
            font-size: 10px;
            color: #6b7280;
        }
    </style>
</head>

<body>
    <div class="page">

        <div class="top">
            <div style="display:flex; align-items:center; gap:10px;">
                <img src="{{ $systemBranding['logo_url'] ?? '' }}" alt="SKO">
                <div>
                    <h1>{{ ui('শিক্ষক কর্মচারী ঐক্য জোট (SKO)') }}</h1>
                    <small>{{ ui('কেন্দ্রীয় সংগঠন ও সমন্বিত ব্যবস্থাপনা') }}</small>
                </div>
            </div>
            <span class="badge">{{ ui('সদস্য যাচাই প্রতিবেদন') }}</span>
        </div>

        <div class="success">
            <strong>{{ ui('সদস্য যাচাই সফল হয়েছে') }}</strong>
            {{ ui('এই সদস্য SKO ও সহযোগী সংগঠনের নিবন্ধিত সদস্য।') }}
        </div>

        <div class="card">
            <div class="left">
                @if ($member['photo'])
                    <img class="photo" src="{{ $member['photo'] }}" alt="">
                @endif
                <span class="pill">{{ ui('অনুমোদিত সদস্য') }}</span>
                <div id="qr"></div>
                <small>{{ ui('স্ক্যান করে যাচাই করুন') }}</small>
            </div>

            <div class="right">
                <div class="org">
                    <h2>{{ $member['organization'] }}</h2>
                    <small>{{ ui('শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর সহযোগী সংগঠন') }}</small>
                </div>

                <div class="grid">
                    <div class="cell wide">
                        <small>{{ ui('নাম') }}</small><strong>{{ $member['name'] ?: '—' }}</strong>
                    </div>
                    <div class="cell">
                        <small>{{ ui('পিতার নাম') }}</small><strong>{{ $member['father_name'] ?: '—' }}</strong>
                    </div>
                    <div class="cell">
                        <small>{{ ui('মাতার নাম') }}</small><strong>{{ $member['mother_name'] ?: '—' }}</strong>
                    </div>
                    <div class="cell wide">
                        <small>{{ ui('শিক্ষা প্রতিষ্ঠান') }}</small><strong>{{ $member['school'] ?: '—' }}</strong>
                    </div>
                    <div class="cell">
                        <small>{{ ui('পদবী') }}</small><strong>{{ $member['designation'] ?: '—' }}</strong>
                    </div>
                    {{-- <div class="cell">
                        <small>{{ ui('ইনডেক্স নম্বর') }}</small><strong>{{ $member['index_number'] ?: '—' }}</strong>
                    </div>
                    <div class="cell wide">
                        <small>{{ ui('সাংগঠনিক পদবী') }}</small><strong>{{ $member['org_post'] ?: '—' }}</strong>
                    </div> --}}
                    <div class="cell wide id">
                        <small>{{ ui('সদস্য নম্বর') }}</small><strong>{{ $member['member_code'] }}</strong>
                    </div>
                    <div class="cell wide"><small>{{ ui('সদস্যের অবস্থা') }}</small><strong
                            style="color:#15803d;">{{ $member['status'] }}</strong></div>
                </div>
            </div>
        </div>

        <div class="verified">
            <div>
                <strong>{{ ui('SKO ডিজিটাল ভেরিফিকেশন') }}</strong><br>
                {{ ui('যাচাইয়ের সময়:') }} <strong>{{ $verifiedAt }}</strong>
            </div>
            <img src="{{ $pdf ?? false ? \App\Helpers\MemberPdf::imageData('assets/frontend/sko/assets/images/seal.png') : asset('assets/frontend/sko/assets/images/seal.png') }}"
                alt="" onerror="this.style.display='none'">
        </div>

        <div class="note">
            {{ ui('এই প্রতিবেদনটি SKO-এর ডিজিটাল ভেরিফিকেশন সিস্টেম থেকে স্বয়ংক্রিয়ভাবে তৈরি করা হয়েছে। সদস্য নম্বর বা QR কোড স্ক্যান করে যেকোনো সময় তথ্যের সত্যতা যাচাই করা যাবে।') }}
        </div>

        <div class="bottom">
            <span>www.sko.org.bd · info@sko.org.bd</span>
            <span>{{ ui('যাচাই লিংক:') }}
                {{ route('frontend.verify-member') }}?code={{ $member['member_code'] }}</span>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.js"></script>
    <script>
        // QR তৈরি করে তারপর প্রিন্ট উইন্ডো খোলা
        var qr = qrcode(0, 'M');
        qr.addData(
            {{ \Illuminate\Support\Js::from(route('frontend.verify-member') . '?code=' . $member['member_code']) }});
        qr.make();
        document.getElementById('qr').innerHTML = qr.createSvgTag({
            scalable: true
        });
        @unless ($pdf ?? false)
            window.onload = function() {
                window.print();
            };

            window.onafterprint = function() {
                window.close();
            };
        @endunless
    </script>

</body>

</html>
