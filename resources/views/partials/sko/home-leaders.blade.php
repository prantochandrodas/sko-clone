{{-- Chairman & Secretary General: left column of the home hero (desktop >= 1200px only; the leadership panel lower on the page stays as it is) --}}
@push('styles')
    <style>
        .home-leaders {
            display: none;
        }

        @media (min-width: 1200px) {
            .home-hero.has-banner.has-leaders {
                grid-template-columns: clamp(200px, 15vw, 250px) minmax(0, 1fr) clamp(280px, 22vw, 360px);
            }

            .home-leaders {
                display: block;
                position: relative;
                margin: 8px;
                min-height: 0;
                border: 1px solid #dbe3ee;
                border-radius: 8px;
                background: #fff;
                overflow: hidden;
            }

            /* absolute, so the cards never make the hero row taller */
            .home-leaders-inner {
                position: absolute;
                inset: 0;
                display: grid;
                grid-template-rows: repeat(2, minmax(0, 1fr));
                gap: 8px;
                padding: 8px;
            }

            .home-leader {
                display: flex;
                flex-direction: column;
                min-height: 0;
                border-radius: 10px;
                background: var(--color-gray-light, #f3f6fa);
                overflow: hidden;
                text-align: center;
                color: inherit;
                text-decoration: none;
                box-shadow: 0 2px 7px rgba(6, 45, 104, .08);
                transition: transform .2s, box-shadow .2s;
            }

            .home-leader:hover,
            .home-leader:focus-visible {
                transform: translateY(-2px);
                box-shadow: 0 8px 18px rgba(6, 45, 104, .16);
            }

            .home-leader img {
                flex: 1 1 auto;
                min-height: 0;
                width: 100%;
                object-fit: cover;
                object-position: center 20%;
                border-bottom: 3px solid var(--color-blue, #0754a5);
                background: #eaf4ff;
            }

            .home-leader-info {
                flex: 0 0 auto;
                padding: 6px 6px 8px;
            }

            .home-leader-info h3 {
                margin: 0;
                font-size: 15px;
                font-weight: 700;
                line-height: 1.25;
            }

            .home-leader-info p {
                margin: 1px 0 0;
                font-size: 12px;
                font-weight: 700;
                color: var(--color-blue, #0754a5);
            }

            .home-leader-info small {
                display: block;
                font-size: 10px;
                line-height: 1.3;
            }

            /* the slider is no longer at the far left, so no logo alignment indent */
            .home-hero.has-banner.has-leaders .hero-content {
                padding-left: 28px !important;
            }
        }

        /* large screens: wider side columns, and a taller hero so the photos are not squashed */
        @media (min-width: 1500px) {
            .home-hero.has-banner.has-leaders {
                grid-template-columns: clamp(290px, 18vw, 380px) minmax(0, 1fr) clamp(400px, 25vw, 520px);
            }

            .home-hero.has-banner.has-leaders .hero-section {
                height: clamp(600px, 34vw, 740px) !important;
            }

            .home-leader img {
                object-position: center top;
            }

            .home-leader-info h3 {
                font-size: 18px;
            }

            .home-leader-info p {
                font-size: 14px;
            }

            .home-leader-info small {
                font-size: 12px;
            }

            .has-leaders .home-notice-head h2 {
                font-size: 22px;
            }

            .has-leaders .home-notice-list a {
                font-size: 17px;
            }
        }

        /* show the whole photo, never crop it */
        @media (min-width: 1200px) {
            .home-hero.has-banner.has-leaders .hero-section {
                height: 600px !important;
            }

            .home-leader img {
                flex: 1 1 0;
                object-fit: contain;
                object-position: center bottom;
                background: #f7f5ee;
            }
        }

        @media (min-width: 1500px) {
            .home-hero.has-banner.has-leaders .hero-section {
                height: clamp(660px, 40vw, 780px) !important;
            }
        }
    </style>
@endpush

<aside class="home-leaders" data-no-translate aria-label="{{ ui('Central leadership') }}">
    <div class="home-leaders-inner">
        @foreach ($leaders as $leader)
            <a class="home-leader"
                href="{{ $leader->subtitle_en === 'Chairman' ? route('frontend.chairman') : route('frontend.secretary-general') }}">
                <img src="{{ asset($leader->image_path) }}" alt="{{ $leader->localized('title') }}" loading="lazy"
                    decoding="async">
                <div class="home-leader-info">
                    <h3>{{ $leader->localized('title') }}</h3>
                    <p>{{ $leader->localized('subtitle') }}</p>
                    <small>{{ $leader->localizedSetting('organization') }}</small>
                </div>
            </a>
        @endforeach
    </div>
</aside>
