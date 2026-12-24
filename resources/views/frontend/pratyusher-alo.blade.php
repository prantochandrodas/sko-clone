@extends('layouts.sko')

@section('title', ui('প্রত্যুষের আলো') . ' - SKO')

@section('content')
    <main class="container px-lg-4 py-4" data-no-translate>
        <div class="text-center mb-4">
            <h1 class="fw-bold mb-1">{{ ui('প্রত্যুষের আলো') }}</h1>
            <p class="text-muted mb-0">{{ system_date($date) }}</p>
        </div>

        <form method="GET" action="{{ route('frontend.pratyusher-alo') }}"
            class="d-flex flex-wrap justify-content-center align-items-center gap-2 mb-4">
            @if ($previousDate)
                <a class="btn btn-outline-primary" href="{{ route('frontend.pratyusher-alo', ['date' => $previousDate]) }}">
                    <i class="fa-solid fa-chevron-left"></i> {{ ui('আগের তারিখ') }}
                </a>
            @endif
            <label for="alo-date" class="visually-hidden">{{ ui('তারিখ নির্বাচন করুন') }}</label>
            <input id="alo-date" type="date" name="date" value="{{ $date }}" max="{{ $today }}" class="form-control w-auto">
            <button type="submit" class="btn btn-primary">{{ ui('দেখুন') }}</button>
            @if ($date !== $today)
                <a class="btn btn-outline-secondary" href="{{ route('frontend.pratyusher-alo') }}">{{ ui('আজকের তারিখ') }}</a>
            @endif
            @if ($nextDate)
                <a class="btn btn-outline-primary" href="{{ route('frontend.pratyusher-alo', ['date' => $nextDate]) }}">
                    {{ ui('পরের তারিখ') }} <i class="fa-solid fa-chevron-right"></i>
                </a>
            @endif
        </form>

        @forelse ($documents as $document)
            <section class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h2 class="h5 mb-0">
                        <i class="fa-solid fa-file-pdf text-danger"></i> {{ $document->displayTitle() }}
                        <small class="text-muted">({{ $document->sizeLabel() }})</small>
                    </h2>
                    <div class="d-flex gap-2">
                        <a class="btn btn-sm btn-primary" href="{{ asset($document->file_path) }}" target="_blank" rel="noopener">
                            <i class="fa-solid fa-eye"></i> {{ ui('পড়ুন') }}
                        </a>
                        <a class="btn btn-sm btn-success" href="{{ asset($document->file_path) }}"
                            download="pratyusher-alo-{{ $date }}-{{ $loop->iteration }}.pdf">
                            <i class="fa-solid fa-download"></i> {{ ui('ডাউনলোড') }}
                        </a>
                    </div>
                </div>
                {{-- মোবাইল ব্রাউজারে এমবেডেড পিডিএফ ঠিকমতো দেখায় না, তাই শুধু বড় স্ক্রিনে --}}
                <iframe class="d-none d-md-block w-100 border-0" style="aspect-ratio:2/3" loading="lazy"
                    src="{{ asset($document->file_path) }}#view=Fit" title="{{ $document->displayTitle() }}"></iframe>
            </section>
        @empty
            <div class="alert alert-info text-center">{{ ui('এই তারিখে কোনো প্রকাশনা পাওয়া যায়নি') }}</div>
        @endforelse
    </main>
@endsection
