@php($isEnglish = app()->getLocale() === 'en')

@push('styles')
    <style>
        .home-hero {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
        }

        .home-notice {
            position: relative;
            min-height: 400px;
            margin: 10px;
            border: 1px solid #dbe3ee;
            border-radius: 8px;
            background: #fff;
            overflow: hidden;
        }

        /* below desktop: same side gutter as the .container sections (desktop layout untouched) */
        @media (max-width: 575.98px) {
            .home-notice {
                margin-inline: 12px;
            }
        }

        @media (min-width: 576px) and (max-width: 767.98px) {
            .home-notice {
                margin-inline: max(12px, calc((100% - 516px) / 2));
            }
        }

        @media (min-width: 768px) and (max-width: 991.98px) {
            .home-notice {
                margin-inline: max(12px, calc((100% - 696px) / 2));
            }
        }

        /* absolute, so a long list never makes the banner row taller */
        .home-notice-inner {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
        }

        .home-notice-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 12px 16px;
            border-bottom: 3px solid var(--color-yellow, #f0b429);
            background: linear-gradient(100deg, var(--color-blue-dark, #06275c), var(--color-blue, #0757b5));
            color: #fff;
        }

        .home-notice-head h2 {
            margin: 0;
            font-size: 19px;
            font-weight: 700;
            color: inherit;
        }

        .home-notice-head a {
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .home-notice-head a:hover {
            text-decoration: underline;
        }

        .home-notice-head a:focus-visible {
            outline: 2px solid #fff;
            outline-offset: 2px;
        }

        .home-notice-view {
            flex: 1;
            min-height: 0;
            overflow: hidden;
            container-type: size;
        }

        .home-notice-track {
            animation: home-notice-up var(--notice-duration) linear infinite;
        }

        .home-notice-list {
            min-height: 100cqh;
            margin: 0;
            padding: 0 14px;
            list-style: none;
        }

        .home-notice-list li {
            border-bottom: 1px dashed #cbd5e1;
        }

        .home-notice-list a {
            display: flex;
            gap: 10px;
            padding: 11px 0;
            color: #27364a;
            font-size: 15px;
            line-height: 1.5;
            text-decoration: none;
        }

        .home-notice-list a:hover {
            color: var(--color-blue, #0757b5);
        }

        .home-notice-list i {
            margin-top: 4px;
            color: var(--color-blue, #0757b5);
            font-size: 14px;
        }

        .home-notice-new {
            margin-left: 6px;
            padding: 1px 6px;
            border-radius: 4px;
            background: #c62828;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
        }

        .home-notice-empty {
            margin: 0;
            padding: 24px 16px;
            color: #64748b;
            text-align: center;
        }

        @keyframes home-notice-up {
            to {
                transform: translateY(-50%);
            }
        }

        /* pause on mouse hover */
        .home-notice-view:hover .home-notice-track {
            animation-play-state: paused;
        }

        /* keyboard users and reduced motion get a plain scrollable list */
        .home-notice-view:has(:focus-visible) {
            overflow-y: auto;
        }

        .home-notice-view:has(:focus-visible) .home-notice-track {
            animation: none;
        }

        .home-notice-view:has(:focus-visible) .home-notice-list[aria-hidden] {
            display: none;
        }

        @media (prefers-reduced-motion: reduce) {
            .home-notice-view {
                overflow-y: auto;
            }

            .home-notice-track {
                animation: none;
            }

            .home-notice-list[aria-hidden] {
                display: none;
            }
        }

        @media (min-width: 992px) {
            .home-hero.has-banner {
                grid-template-columns: minmax(0, 1fr) clamp(340px, 30vw, 440px);
            }

            .has-banner .home-notice {
                margin-top: 0px !important;
                min-height: 0;
                margin: 8px;
            }

            /* taller banner; !important so that laravel.css cannot override it */
            .home-hero.has-banner .hero-section {
                height: clamp(420px, 38vw, 600px) !important;
                aspect-ratio: auto !important;
            }

            .home-hero.has-banner .hero-photo img {
                height: 100% !important;
                object-fit: cover;
            }

            /* Laptop and desktop: same hero height and same text size/position (no vw scaling) */
            .home-hero.has-banner .hero-section {
                height: 520px !important;
            }

            .home-hero.has-banner .hero-content {
                height: 100%;
                min-height: 0;
                padding-top: 28px;
                padding-bottom: 52px;
            }

            .home-hero.has-banner .hero-copy {
                width: 100%;
                max-width: 560px;
            }

            .home-hero.has-banner .hero-copy h1 {
                font-size: 44px;
            }

            .home-hero.has-banner .hero-copy .hero-lead {
                font-size: 22px;
            }

            .home-hero.has-banner .hero-benefits {
                font-size: 15px;
            }

            /*
                             * Align the hero text with the logo in the header.
                             * The header container is centred on the whole screen (max 1500px), but the hero sits in the
                             * left column only, so on wide screens its text drifted away from the logo.
                             * --hero-text-left is measured from the logo by the script below; the calc() is the fallback.
                             */
            .home-hero.has-banner .hero-content {
                max-width: none;
                margin-left: 0;
                margin-right: 0;
                padding-left: var(--hero-text-left, calc(max(1rem, (100vw - 1500px) / 2) + 1.5rem)) !important;
            }
        }
    </style>
@endpush

<aside class="home-notice" data-no-translate aria-labelledby="homeNoticeTitle">
    <div class="home-notice-inner">
        <div class="home-notice-head">
            <h2 id="homeNoticeTitle"><i class="fa-solid fa-bars" aria-hidden="true"></i>
                {{ $isEnglish ? 'Notice Board' : 'নোটিশ বোর্ড' }}</h2>
            <a href="{{ route('frontend.notices') }}">{{ $isEnglish ? 'All notices' : 'সকল নোটিশ' }}
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
        </div>
        <div class="home-notice-view">
            @if ($notices->isEmpty())
                <p class="home-notice-empty">
                    {{ $isEnglish ? 'No notices published yet.' : 'এখনো কোনো নোটিশ প্রকাশিত হয়নি।' }}</p>
            @else
                <div class="home-notice-track" style="--notice-duration: {{ max($notices->count(), 4) * 4 }}s">
                    {{-- rendered twice for a seamless upward loop; the second copy is decorative --}}
                    @foreach ([false, true] as $isCopy)
                        <ul class="home-notice-list" @if ($isCopy) aria-hidden="true" @endif>
                            @foreach ($notices as $notice)
                                <li>
                                    <a href="{{ route('frontend.notices.show', $notice) }}"
                                        @if ($isCopy) tabindex="-1" @endif>
                                        <i class="fa-regular fa-circle-right" aria-hidden="true"></i>
                                        <span>{{ $notice->localized('title') }}
                                            @if ($notice->is_new)
                                                <span class="home-notice-new">{{ $isEnglish ? 'New' : 'নতুন' }}</span>
                                            @endif
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</aside>

<script>
    (function() {
        var hero = document.querySelector('.home-hero.has-banner');
        var brand = document.querySelector('.navbar-brand');
        if (!hero || !brand) {
            return;
        }

        function alignHeroText() {
            if (window.innerWidth < 992) {
                hero.style.removeProperty('--hero-text-left');
                return;
            }
            var section = hero.querySelector('.hero-section');
            var left = brand.getBoundingClientRect().left - (section ? section.getBoundingClientRect().left : 0);
            hero.style.setProperty('--hero-text-left', Math.max(0, Math.round(left)) + 'px');
        }

        alignHeroText();
        window.addEventListener('load', alignHeroText);
        window.addEventListener('resize', alignHeroText);
    })();
</script>
