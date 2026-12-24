@extends('layouts.sko')

@section('title', $hero?->localized('title') ?: ui('Constitution'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/constitution.css') }}">
@endpush

@section('content')
    <main class="cn-page" data-no-translate>


        <section class="about-hero">
            <img class="about-hero-bg"
                src="{{ asset($hero?->image_path ?: 'assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt=""
                width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i>
                                {{ ui('Home') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('frontend.about') }}">{{ ui('About SKO') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ ui('Constitution') }}</li>
                    </ol>
                </nav>
                <h1 class="hero-title">{{ $hero?->localized('title') ?: ui('Constitution') }}</h1>
                <p class="hero-subtitle">{{ $hero?->localized('subtitle') }}</p>
            </div>
        </section>


        <section class="cn-main">
            <div class="container">
                <div class="row g-4">


                    <div class="col-lg-4 col-xl-3">
                        <div class="cn-sidebar-card">
                            <div class="sidebar-header">
                                <i class="fa-regular fa-file-lines"></i> {{ ui('Constitution contents') }}
                            </div>
                            <ul class="toc-list" role="tablist" aria-orientation="vertical"
                                aria-label="{{ ui('Constitution chapters') }}">
                                @foreach ($chapters as $chapter)
                                    <li role="presentation"><a
                                            href="#{{ ($chapter->settings['kind'] ?? 'chapter') === 'chapter' ? 'chapter' : 'section' }}-{{ $chapter->id }}"
                                            class="{{ $loop->first ? 'active' : '' }}" role="tab"
                                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                            data-template="chapter-text-{{ $chapter->id }}"
                                            data-pages="{{ $chapter->settings['page_start'] ?? '' }}{{ !empty($chapter->settings['page_end']) ? '-' . $chapter->settings['page_end'] : '' }}"><span
                                                class="toc-no">{{ system_number($loop->iteration) }}</span>
                                            {{ $chapter->localized('title') }} <i
                                                class="fa-solid fa-chevron-right arrow"></i></a></li>
                                @endforeach
                            </ul>
                            <div class="sidebar-footer">
                                @if ($pdfUrl)
                                    <a href="{{ $pdfUrl }}" class="btn-pdf-download" download>
                                        <i class="fa-regular fa-file-pdf text-danger"></i>
                                        {{ ui('Full constitution (PDF)') }} <i class="fa-solid fa-download ms-auto"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-8 col-xl-6">
                        <div class="cn-viewer-card" id="cnViewer" data-mode="read">
                            <div class="viewer-header">
                                <h3><i class="fa-regular fa-file-lines text-primary"></i>
                                    {{ ui('Constitution (online reader)') }}</h3>
                                <div class="viewer-controls">
                                    <button type="button" class="ctrl-btn font-ctrl" id="fontDown"
                                        title="{{ ui('Zoom out') }}" aria-label="{{ ui('Zoom out') }}"><i
                                            class="fa-solid fa-minus"></i></button>
                                    <span class="zoom-level font-ctrl" id="fontLevel"
                                        aria-live="polite">{{ system_number(100) }}%</span>
                                    <button type="button" class="ctrl-btn font-ctrl" id="fontUp"
                                        title="{{ ui('Zoom in') }}" aria-label="{{ ui('Zoom in') }}"><i
                                            class="fa-solid fa-plus"></i></button>
                                    <button type="button" class="ctrl-btn" id="btnExpand"
                                        title="{{ ui('Expand reader') }}" aria-label="{{ ui('Expand reader') }}"
                                        aria-pressed="false"><i class="fa-solid fa-expand"></i></button>
                                </div>
                            </div>

                            <div class="viewer-switch" role="group" aria-label="{{ ui('View mode') }}">
                                <button type="button" class="vs-btn active" data-view="read" aria-pressed="true"><i
                                        class="fa-solid fa-book-open-reader"></i> {{ ui('Read chapters') }}</button>
                                <button @disabled(!$pdfUrl) type="button" class="vs-btn" data-view="pdf"
                                    aria-pressed="false"><i class="fa-regular fa-file-pdf"></i>
                                    {{ ui('Full PDF') }}</button>
                            </div>

                            <div class="viewer-progress" aria-hidden="true"><span id="readProgress"></span></div>


                            <div class="read-pane" id="viewRead">
                                <article class="chapter-view" id="chapterView" role="tabpanel" aria-live="polite">
                                    @if ($chapters->first()?->localizedSetting('body'))
                                        <h2>{{ $chapters->first()->localized('title') }}</h2>
                                        <div style="white-space:pre-line">
                                        {{ $chapters->first()->localizedSetting('body') }}</div>@else<p>
                                            {{ ui('Constitution content is not available yet') }}</p>
                                    @endif
                                </article>
                            </div>


                            <div class="pdf-pane" id="viewPdf" hidden>
                                <object class="pdf-object" id="pdfObject"
                                    data-src="{{ $pdfUrl ? $pdfUrl . '#view=FitH' : '' }}" type="application/pdf"
                                    aria-label="{{ ui('Constitution PDF') }}">
                                    <div class="pdf-fallback">
                                        <i class="fa-regular fa-file-pdf"></i>
                                        <h4>{{ ui('Your browser cannot display this PDF') }}</h4>
                                        <p>{{ ui('Open or download the PDF below') }}</p>
                                        @if ($pdfUrl)
                                            <a href="{{ $pdfUrl }}" target="_blank" rel="noopener"
                                                class="btn-action-primary"><i
                                                    class="fa-solid fa-up-right-from-square"></i> {{ ui('Open PDF') }}</a>
                                        @endif
                                    </div>
                                </object>
                                <div class="pdf-help">
                                    <span>{{ ui('Download the PDF if the viewer is unavailable') }}</span>
                                    @if ($pdfUrl)
                                        <a href="{{ $pdfUrl }}" download><i class="fa-solid fa-download"></i>
                                            {{ ui('Download') }}</a>
                                    @endif
                                </div>
                            </div>

                            <div class="viewer-footer" id="chapterNav">
                                <button type="button" class="nav-btn" id="chPrev">
                                    <i class="fa-solid fa-arrow-left"></i>
                                    <span class="nb-text"><small>{{ ui('Previous') }}</small><b
                                            id="prevTitle"></b></span>
                                </button>
                                <span class="nav-count" id="chCount"></span>
                                <button type="button" class="nav-btn next" id="chNext">
                                    <span class="nb-text"><small>{{ ui('Next') }}</small><b id="nextTitle"></b></span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-12 col-xl-3">
                        <div class="cn-info-card mb-4">
                            <div class="info-header">
                                <h3><i class="fa-solid fa-circle-info text-primary"></i>
                                    {{ ui('Constitution information') }}</h3>
                            </div>
                            <ul class="info-list">
                                @foreach ($sections->get('info', collect()) as $info)
                                    <li>
                                        <div class="info-icon"><i class="{{ $info->iconClass('fa-file-lines') }}"></i>
                                        </div>
                                        <div class="info-text">
                                            <span>{{ $info->localized('title') }}</span><strong>{{ $info->localized('subtitle') }}</strong>
                                        </div>
                                    </li>
                                @endforeach
                                <li>
                                    <div class="info-icon"><i class="fa-solid fa-book"></i></div>
                                    <div class="info-text">
                                        <span>{{ ui('Total chapters') }}</span><strong>{{ system_number($chapterCount) }}</strong>
                                    </div>
                                </li>
                            </ul>
                        </div>


                        <div class="cn-action-buttons">
                            @if ($pdfUrl)
                                <a href="{{ $pdfUrl }}" class="btn-action-primary w-100 mb-2" download>
                                    <i class="fa-solid fa-download"></i> {{ ui('Download PDF') }} <span
                                        data-pdf-pages></span>
                                </a>
                            @endif
                            <div class="d-flex gap-2">
                                @if ($pdfUrl)
                                    <a href="{{ $pdfUrl }}" target="_blank" rel="noopener"
                                        class="btn-action-outline flex-grow-1">
                                        <i class="fa-solid fa-print"></i> {{ ui('Print') }}
                                    </a>
                                @endif
                                <a href="#" class="btn-action-outline flex-grow-1" id="btnShare">
                                    <i class="fa-solid fa-share-nodes"></i> {{ ui('Share') }}
                                </a>
                            </div>
                        </div>
                    </div>

                </div>


                <div class="cn-bottom-highlights mt-4">
                    @foreach ($sections->get('highlight', collect()) as $highlight)
                        <div class="highlight-item">
                            <div class="highlight-icon-box"><i class="{{ $highlight->iconClass('fa-book') }}"></i></div>
                            <div class="highlight-text">
                                <h4>{{ $highlight->localized('title') }}</h4>
                                <p>{{ $highlight->localizedSetting('body') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                @foreach ($chapters as $chapter)
                    @if ($chapter->localizedSetting('body'))
                        <template id="chapter-text-{{ $chapter->id }}">
                            <header class="ch-head">
                                <h2>{{ $chapter->localized('title') }}</h2>
                            </header>
                            <div class="chapter-text" style="white-space:pre-line">
                                {{ $chapter->localizedSetting('body') }}</div>
                        </template>
                    @endif
                @endforeach


            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        window.skoConstitutionLabels =
            {{ Illuminate\Support\Js::from(['Link copied' => ui('Link copied'), 'Unable to copy link' => ui('Unable to copy link'), 'Page' => ui('Page'), 'Displayed directly from the PDF' => ui('Displayed directly from the PDF'), 'Unable to load the PDF' => ui('Unable to load the PDF'), 'The constitution PDF has not been added yet' => ui('The constitution PDF has not been added yet'), 'Please try again' => ui('Please try again'), 'Add the PDF to read this section' => ui('Add the PDF to read this section'), 'Try again' => ui('Try again')]) }};
    </script>
    <script>
        window.skoConstitutionPdf = {{ Illuminate\Support\Js::from($pdfUrl) }};
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js" defer></script>
    <script src="{{ asset('assets/frontend/sko/js/constitution.js') }}" defer></script>
@endpush
