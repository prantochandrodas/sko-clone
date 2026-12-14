<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>{{ $member->displayName() }} - {{ $member->member_code }}</title>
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
            font-family: 'Noto Sans Bengali', Arial, sans-serif;
            font-size: 12px;
            color: #1f2937;
            background: #eaf0f7;
            margin: 0;
        }

        .toolbar {
            max-width: 800px;
            margin: 16px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            border: 1px solid #1e4b8f;
            background: #fff;
            color: #1e4b8f;
            border-radius: 6px;
            padding: 8px 18px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn.primary {
            background: #1e4b8f;
            color: #fff;
        }

        .page {
            max-width: 800px;
            margin: 0 auto 30px;
            background: #fff;
            padding: 30px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #1e4b8f;
            padding-bottom: 12px;
        }

        .top h1 {
            margin: 0;
            font-size: 20px;
            color: #1e4b8f;
        }

        .top small {
            color: #6b7280;
        }

        .title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 14px 0;
        }

        .title h2 {
            margin: 0;
            font-size: 20px;
            color: #1e4b8f;
        }

        .code-badge {
            background: #eef2f7;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 6px 12px;
            font-weight: bold;
        }

        .banner {
            display: flex;
            gap: 14px;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #d1d5db;
            background: #f8fafc;
            border-radius: 8px;
            padding: 14px;
        }

        .banner img {
            width: 80px;
            height: 90px;
            object-fit: cover;
            border-radius: 6px;
        }

        .banner .left {
            display: flex;
            gap: 14px;
            align-items: center;
        }

        .banner h3 {
            margin: 0;
            font-size: 22px;
        }

        .banner p {
            margin: 3px 0;
            color: #4b5563;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-top: 16px;
        }

        .section {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            overflow: hidden;
            break-inside: avoid;
        }

        .section h4 {
            margin: 0;
            padding: 8px 12px;
            background: #eef2f7;
            color: #1e4b8f;
            font-size: 13px;
        }

        .row {
            display: flex;
            gap: 10px;
            padding: 7px 12px;
            border-bottom: 1px solid #f0f0f0;
        }

        .row:last-child {
            border-bottom: 0;
        }

        .row span {
            width: 40%;
            color: #6b7280;
            font-size: 11px;
        }

        .row b {
            width: 60%;
            font-size: 12px;
        }

        .empty {
            color: #9ca3af;
            font-weight: normal;
        }

        .sign {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }

        .sign div {
            width: 40%;
            border-top: 1px solid #9ca3af;
            text-align: center;
            padding-top: 4px;
            color: #6b7280;
            font-size: 11px;
        }

        .bottom {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #e5e7eb;
            margin-top: 20px;
            padding-top: 6px;
            font-size: 10px;
            color: #6b7280;
        }

        @media print {
            body {
                background: #fff;
            }

            .toolbar {
                display: none;
            }

            .page {
                margin: 0;
                padding: 0;
                max-width: 100%;
            }
        }
    </style>
</head>

<body>

    @php
        $sections = [
            [
                'Personal information',
                [
                    'Father name' => $member->father_name,
                    'Mother name' => $member->mother_name,
                    'Birth date' => $member->birth_date ? system_date($member->birth_date) : null,
                    'Gender' => $member->gender ? ui(ucfirst($member->gender)) : null,
                    'Blood group' => $member->blood_group,
                    'National ID' => $member->nid,
                ],
            ],
            [
                'Contact information',
                [
                    'Phone' => $member->phone,
                    'WhatsApp number' => $member->whatsapp,
                    'Email' => $member->email,
                    'Present address' => $member->address,
                    'Permanent address' => $member->permanent_address,
                ],
            ],
            [
                'Geography and units',
                [
                    'Division' => $member->division?->displayName(),
                    'District' => $member->district?->displayName(),
                    'Upazila' => $member->upazila?->displayName(),
                    'Metropolitan' => $member->metropolitan?->displayName(),
                ],
            ],
            [
                'Education',
                [
                    'Highest qualification' => $member->qualification,
                    'Institution' => $member->institution,
                ],
            ],
            [
                'Profession',
                [
                    'Profession' => $member->profession?->displayName(),
                    'Designation' => $member->designation?->displayName(),
                    'Workplace' => $member->workplace,
                    'Work Experience' => $member->work_experience,
                ],
            ],
            [
                'Organization & membership',
                [
                    'Organization & membership' => $member->membershipSummary(),
                    'Registration date' => system_datetime($member->created_at),
                ],
            ],
        ];
    @endphp

    <div class="toolbar">
        <a class="btn" href="{{ route('frontend.verify-member') }}">{{ ui('Back') }}</a>
        <button class="btn primary" id="btnPrint">{{ ui('Print') }}</button>
    </div>

    <div class="page">

        <div class="top">
            <div>
                <h1>{{ ui('শিক্ষক কর্মচারী ঐক্য জোট (SKO)') }}</h1>
                <small>{{ ui('Unity, Rights & Welfare of Teachers and Employees') }}</small>
            </div>
            <div style="text-align:right;">
                <small>{{ ui('Generated at') }}</small><br>
                <b>{{ now('Asia/Dhaka')->format('d M Y h:i A') }}</b>
            </div>
        </div>

        <div class="title">
            <h2>{{ ui('Registered member details') }}</h2>
            <span class="code-badge">{{ $member->member_code }}</span>
        </div>

        <div class="banner">
            <div class="left">
                @if ($member->photo_path)
                    <img src="{{ asset($member->photo_path) }}" alt="">
                @endif
                <div>
                    <h3>{{ $member->name_bn }}</h3>
                    <p>{{ $member->name_en }}</p>
                    <p><b>{{ $member->designation?->displayName() }}</b></p>
                    <p>{{ $member->workplace }}</p>
                </div>
            </div>
            <div style="text-align:right;">
                <small>{{ ui('Member code') }}</small><br>
                <b style="font-size:16px;">{{ $member->member_code }}</b><br>
                <small>{{ ui('Registration date') }}</small><br>
                {{ system_date($member->created_at) }}
            </div>
        </div>

        <div class="grid">
            @foreach ($sections as $number => [$title, $fields])
                <div class="section">
                    <h4>{{ $number + 1 }}. {{ ui($title) }}</h4>
                    @foreach ($fields as $label => $value)
                        <div class="row">
                            <span>{{ ui($label) }}</span>
                            @if (filled($value))
                                <b>{{ $value }}</b>
                            @else
                                <b class="empty">{{ ui('Not provided') }}</b>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <div class="sign">
            <div>{{ ui('Member signature') }}</div>
            <div>{{ ui('Verified by') }}</div>
        </div>

        <div class="bottom">
            <span>SKO Management System</span>
            <span>{{ ui('Registered member details') }}</span>
        </div>
    </div>
    <script>
        document.getElementById('btnPrint').addEventListener('click', function() {
            window.print();
        });

        // Print ba Cancel korle tab bondho hobe
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>

</html>
