@php($footerTitle = $footerProfile?->localized('title') ?: $systemSettings['system_name'])
<footer class="site-footer">
    <div class="container px-lg-4">
        <div class="row g-4">
            <div class="col-lg-4 footer-brand" data-no-translate>
                <div class="footer-logo"><img
                        src="{{ $footerProfile?->image_path ? asset($footerProfile->image_path) : $systemBranding['logo_url'] }}"
                        alt="{{ $footerTitle }}" width="106" height="40" loading="eager" decoding="async"></div>
                <h2>{{ $footerTitle }}</h2>
                <p>{{ $footerProfile?->localized('subtitle') ?: $systemSettings['slogan_' . app()->getLocale()] }}</p>
                <p style="white-space:pre-line">{{ $footerProfile?->localizedSetting('body') }}</p>
            </div>
            @foreach (['quick' => 'Quick links', 'important' => 'Important links'] as $group => $label)
                <div class="col-6 col-lg-2">
                    <h3>{{ ui($label) }}</h3>
                    <ul class="footer-links" data-no-translate>
                        @foreach ($footerLinks->get($group, collect()) as $item)
                            <li><a href="{{ $item->link }}">{{ $item->localized('title') }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
            <div class="col-lg-2">
                <h3>{{ ui('Contact') }}</h3>
                <ul class="contact-list" data-no-translate>
                    @if ($footerProfile?->localizedSetting('address'))
                        <li><i
                                class="fa-solid fa-location-dot"></i><span>{{ $footerProfile->localizedSetting('address') }}</span>
                        </li>
                    @endif
                    @if ($footerProfile?->settings['phone'] ?? '')
                        <li><i class="fa-solid fa-phone"></i><a
                                href="tel:{{ preg_replace('/[^+0-9]/', '', $footerProfile->settings['phone']) }}">{{ $footerProfile->settings['phone'] }}</a>
                        </li>
                    @endif
                    @if ($footerProfile?->settings['email'] ?? '')
                        <li><i class="fa-solid fa-envelope"></i><a
                                href="mailto:{{ $footerProfile->settings['email'] }}">{{ $footerProfile->settings['email'] }}</a>
                        </li>
                    @endif
                    @if ($footerProfile?->settings['website'] ?? '')
                        <li><i class="fa-solid fa-globe"></i><a href="{{ $footerProfile->settings['website'] }}"
                                target="_blank" rel="noopener noreferrer">{{ $footerProfile->settings['website'] }}</a>
                        </li>
                    @endif
                </ul>
            </div>
            <div class="col-lg-2">
                <h3>{{ ui('Stay connected') }}</h3>
                <div class="social-links" data-no-translate>
                    @foreach ($footerSocials as $item)
                        <a href="{{ $item->link }}" aria-label="{{ $item->localized('title') }}" target="_blank"
                            rel="noopener noreferrer"><i class="{{ $item->iconClass('fa-facebook-f') }}"></i></a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container px-lg-4 d-flex flex-wrap justify-content-between gap-2">
            <span data-no-translate>© {{ system_number(now()->year) }}
                {{ $footerProfile?->localizedSetting('copyright') ?: $footerTitle . ' ' . ui('All rights reserved') }}</span>
            <div data-no-translate>
                @foreach ($footerLinks->get('legal', collect()) as $item)
                    <a href="{{ $item->link }}">{{ $item->localized('title') }}</a>
                @endforeach
            </div>
            <a class="footer-credit" href="https://stitbd.com/" target="_blank" rel="noopener noreferrer">Developed By
                STITBD</a>
        </div>
    </div>
</footer>
