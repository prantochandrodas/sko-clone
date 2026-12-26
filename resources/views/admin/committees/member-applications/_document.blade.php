@php
    $bn = fn ($value) => strtr((string) $value, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯']);
    $committee = $application->committee;
    // 12 rows fit on one A4 page
    $pages = $application->items->values()->chunk(12);
@endphp
@include('admin.committees._document-styles')

@forelse ($pages as $pageIndex => $items)
    <div class="cad-page">
        <h2>{{ $committee?->organization?->name_bn }}</h2>
        <h3>{{ $committee?->name_bn ?: $committee?->name_en }}</h3>
        <div class="cad-meta">সম্মেলন তাং - ....................................</div>

        <table>
            <colgroup>
                <col style="width:8%"><col style="width:50%"><col style="width:17%"><col style="width:17%"><col style="width:8%">
            </colgroup>
            <thead>
                <tr><th>ক্র.নং</th><th>নাম ও ঠিকানা</th><th>পদবি</th><th>মোবাইল নম্বর</th><th>মন্তব্য</th></tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td class="cad-center">{{ $bn(str_pad((string) ($pageIndex * 12 + $loop->iteration), 2, '0', STR_PAD_LEFT)) }}</td>
                        <td>{{ collect([
                            $item->member?->name_bn ?: $item->member?->name_en,
                            $item->member?->designation?->name_bn,
                            $item->member?->institution ?: $item->member?->workplace,
                            $item->member?->address,
                        ])->filter()->join(', ') ?: '—' }}</td>
                        <td class="cad-center">{{ $item->designation?->name_bn ?: 'সদস্য' }}</td>
                        <td class="cad-center">{{ $bn($item->member?->phone) }}</td>
                        <td></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($loop->last)
            @if ($application->approval_status === 'approved')
                <p class="cad-center">অনুমোদিত — {{ translate_date($application->approved_at, null, 'bn') }}</p>
            @endif
            <div class="cad-signatures">
                <span>প্রস্তুতকারী</span>
                <span>সাধারণ সম্পাদক</span>
                <span>সভাপতি</span>
            </div>
        @endif
    </div>
@empty
    <p class="text-center py-5">এই আবেদনে কোনো সদস্য নেই।</p>
@endforelse
