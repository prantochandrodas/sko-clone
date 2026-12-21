{{-- Chairman & Secretary General: left column of the hero on desktop, above the notice board on smaller screens --}}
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

        .home-leaders-title {
            display: none;
        }

        /* mobile and tablet: banner, then Chairman & Secretary General, then notice board */
        @media (max-width: 1199.98px) {
            .home-hero.has-banner.has-leaders {
                grid-template-columns: minmax(0, 1fr);
            }

            .has-leaders .hero-section {
                order: 1;
            }

            .home-leaders {
                display: block;
                order: 2;
                margin: 10px 12px 0;
                padding: 12px;
                border: 1px solid #dbe3ee;
                border-radius: 8px;
                background: #fff;
            }

            .home-hero.has-banner.has-leaders .home-notice {
                order: 3;
                min-height: 400px;
                margin-top: 10px !important;
            }

            .home-leaders-title {
                display: block;
                margin: 0 0 10px;
                color: #003399;
                font-size: 18px;
                font-weight: 800;
            }

            .home-leaders-inner {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .home-leader {
                display: flex;
                flex-direction: column;
                border-radius: 10px;
                background: var(--color-gray-light, #f3f6fa);
                overflow: hidden;
                text-align: center;
                color: inherit;
                text-decoration: none;
            }

            .home-leader img {
                width: 100%;
                aspect-ratio: 6 / 7;
                object-fit: contain;
                object-position: center bottom;
                border-bottom: 3px solid var(--color-blue, #0754a5);
                background: #f7f5ee;
            }

            .home-leader-info {
                padding: 8px 6px 10px;
            }

            .home-leader-info h3 {
                margin: 0;
                font-size: 14px;
                font-weight: 700;
            }

            .home-leader-info p {
                margin: 2px 0;
                font-size: 12px;
                font-weight: 700;
                color: var(--color-blue, #0754a5);
            }

            .home-leader-info small {
                display: block;
                font-size: 10px;
            }
        }

        @media (min-width: 768px) and (max-width: 1199.98px) {
            .home-leaders,
            .home-hero.has-banner.has-leaders .home-notice {
                margin-inline: max(12px, calc((100% - 696px) / 2));
            }
        }
    </style>
@endpush

<aside class="home-leaders" data-no-translate aria-label="{{ ui('Central leadership') }}">
    <h2 class="home-leaders-title"><i class="fa-solid fa-pen-nib" aria-hidden="true"></i>
        {{ ui('Chairman & Secretary General') }}</h2>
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
