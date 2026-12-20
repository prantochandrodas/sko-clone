@extends('layouts.sko')

@section('title', 'SKO - শিক্ষক কর্মচারী ঐক্য জোট')

@push('styles')
@endpush

@section('content')
    <main class="container py-5">
        <div class="row g-4">
            <div class="col-lg-8 reveal">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-primary mb-3">সদস্যপদের ধরন</h4>
                        <div class="row g-3">
                            <div class="col-md-4 text-center">
                                <div class="p-3 border rounded h-100">
                                    <i data-lucide="user" class="text-primary mb-2" style="width: 32px; height: 32px;"></i>
                                    <h6 class="fw-bold">সাধারণ সদস্য</h6>
                                    <p class="small text-muted mb-0">নিরাপত্তা ও মর্যাদা সম্পন্ন শিক্ষক</p>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="p-3 border rounded h-100">
                                    <i data-lucide="users" class="text-success mb-2" style="width: 32px; height: 32px;"></i>
                                    <h6 class="fw-bold">জীবন সদস্য</h6>
                                    <p class="small text-muted mb-0">এককালীন ফি প্রদানকারী</p>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="p-3 border rounded h-100">
                                    <i data-lucide="award" class="text-warning mb-2" style="width: 32px; height: 32px;"></i>
                                    <h6 class="fw-bold">সম্মানী সদস্য</h6>
                                    <p class="small text-muted mb-0">বিশেষ অবদানের জন্য</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-primary mb-3">সদস্য হওয়ার যোগ্যতা</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i data-lucide="check-circle" class="text-success me-2"
                                    style="width: 16px;"></i> বাংলাদেশের কোনো স্বীকৃত শিক্ষা প্রতিষ্ঠানের শিক্ষক বা কর্মচারী
                                হতে হবে।</li>
                            <li class="mb-2"><i data-lucide="check-circle" class="text-success me-2"
                                    style="width: 16px;"></i> নির্ধারিত সহযোগী সংগঠনের সদস্যপদ থাকতে হবে।</li>
                            <li><i data-lucide="check-circle" class="text-success me-2" style="width: 16px;"></i> সংগঠনের
                                গঠনতন্ত্র ও উদ্দেশ্যের প্রতি বিশ্বস্ত থাকতে হবে।</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 reveal">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-sko-primary text-white fw-bold">নিবন্ধনের ধাপসমূহ</div>
                    <div class="card-body">
                        <ol class="list-group list-group-numbered list-group-flush">
                            <li class="list-group-item">অনলাইন আবেদন ফর্ম পূরণ</li>
                            <li class="list-group-item">প্রয়োজনীয় নথি আপলোড</li>
                            <li class="list-group-item">ফি প্রদান</li>
                            <li class="list-group-item">আবেদন যাচাই</li>
                            <li class="list-group-item">সদস্যপদ অনুমোদন ও স্মার্ট কার্ড</li>
                        </ol>
                        <a href="{{ route('frontend.registration') }}" class="btn btn-sko-green w-100 mt-3">সদস্য নিবন্ধন
                            করুন</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
@endpush
