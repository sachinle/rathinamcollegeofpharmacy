@php
    $resolveNavHref = static function (array $node): string {
        if (isset($node['route'])) {
            return route($node['route']);
        }
        if (isset($node['url'])) {
            return $node['url'];
        }
        if (isset($node['slug'])) {
            $base = route('pages.show', $node['slug']);

            return isset($node['anchor']) ? $base.'#'.$node['anchor'] : $base;
        }

        return '#';
    };

    $currentSlug = request()->route('slug');
@endphp

<header class="site-header site-header--rgu" data-site-header>
    {{-- Tier 1: RGU-Style Green-Blue Gradient Top Utility Bar --}}
    <div class="rgu-header__top">
        <div class="rgu-header__container rgu-header__top-inner">
            <nav class="utility-nav" aria-label="Quick utilities">
                <div class="utility-nav__list">
                    <a href="https://rathinamglobal.edu.in/blog" target="_blank" rel="noopener noreferrer">Blog</a>
                    <a href="{{ route('pages.show', 'contact-us') }}">Contact</a>
                    <a href="https://rathinamglobal.edu.in/storage/assets/rgu-brochure-2027-28.pdf" target="_blank" rel="noopener noreferrer">
                        <svg class="icon--xs" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M12 3v12m0 0-4-4m4 4 4-4M4 19h16"></path>
                        </svg>
                        <span>Brochure</span>
                    </a>
                </div>

                <a class="utility-nav__phone" href="tel:+918448448909">
                    <svg class="icon--sm" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92Z"></path>
                    </svg>
                    <span>+91 844 844 8909</span>
                </a>

                <button class="utility-nav__search" type="button" data-search-open aria-haspopup="dialog" aria-controls="site-search" aria-label="Search college pages">
                    <svg class="icon--sm" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.6-3.6"></path>
                    </svg>
                </button>

                <div class="rgu-header__actions">
                    <button class="top-button top-button--outline" type="button" data-admissions-open aria-haspopup="dialog" aria-controls="admissions-drawer">
                        Enquire Now
                    </button>
                    <a class="top-button top-button--outline" href="https://www.rathinamglobaluniversity.org.in/" target="_blank" rel="noopener noreferrer">
                        Register - RGUSAT
                    </a>
                    <a class="top-button top-button--outline" href="https://rgpuedu.in/" target="_blank" rel="noopener noreferrer">
                        Bangalore Off Campus
                    </a>
                    <a class="top-button top-button--solid" href="{{ route('pages.show', 'admission') }}">
                        Apply Now
                    </a>
                </div>
            </nav>
        </div>
    </div>

    {{-- Tier 2: Main Brand Logo + 8 Core Navigation Items & Floating RGU Mega-Menus --}}
    <div class="rgu-header__nav-row">
        <div class="rgu-header__container rgu-header__nav-inner">
            <a class="brand brand--banner" href="{{ route('home') }}" aria-label="Rathinam College of Pharmacy home" @if (request()->routeIs('home')) aria-current="page" @endif>
                <img src="{{ asset('images/rathinam-pharmacy-logo.png') }}" alt="Rathinam College of Pharmacy — Affiliated to The Tamil Nadu Dr. M.G.R. Medical University, Approved by PCI">
            </a>

            <nav class="main-nav" aria-label="Primary navigation">
                <ul class="main-nav__list">
                    @foreach (config('college-pages.navigation') as $navIndex => $item)
                        @php
                            $hasMega = ! empty($item['columns']);
                            $isHomeItem = ($item['route'] ?? null) === 'home';
                            $itemHref = $resolveNavHref($item);
                            $childSlugs = [];
                            if ($hasMega) {
                                foreach ($item['columns'] as $col) {
                                    foreach ($col['links'] as $lnk) {
                                        if (isset($lnk['slug'])) {
                                            $childSlugs[] = $lnk['slug'];
                                        }
                                    }
                                }
                            }
                            $isActive = $isHomeItem
                                ? request()->routeIs('home')
                                : ($currentSlug !== null && ($currentSlug === ($item['slug'] ?? null) || in_array($currentSlug, $childSlugs, true)));
                            $panelId = 'rgu-mega-'.$navIndex;
                        @endphp

                        @if ($hasMega)
                            <li class="main-nav__item" data-rgu-mega-item>
                                @if ($itemHref !== '#')
                                    <a
                                        class="main-nav__trigger {{ $isActive ? 'is-active' : '' }}"
                                        href="{{ $itemHref }}"
                                        aria-haspopup="true"
                                        aria-expanded="false"
                                        aria-controls="{{ $panelId }}"
                                        data-rgu-mega-trigger
                                        @if ($currentSlug === ($item['slug'] ?? null)) aria-current="page" @endif
                                    >
                                        <span>{{ $item['label'] }}</span>
                                        <svg class="main-nav__chevron" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                            <path d="m6 9 6 6 6-6"></path>
                                        </svg>
                                    </a>
                                @else
                                    <button
                                        class="main-nav__trigger {{ $isActive ? 'is-active' : '' }}"
                                        type="button"
                                        aria-haspopup="true"
                                        aria-expanded="false"
                                        aria-controls="{{ $panelId }}"
                                        data-rgu-mega-trigger
                                    >
                                        <span>{{ $item['label'] }}</span>
                                        <svg class="main-nav__chevron" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                            <path d="m6 9 6 6 6-6"></path>
                                        </svg>
                                    </button>
                                @endif

                                <div class="rgu-mega" id="{{ $panelId }}" data-rgu-mega-panel hidden>
                                    <div class="rgu-mega__panel container-site">
                                        <button class="rgu-mega__close" type="button" data-rgu-mega-close aria-label="Close {{ $item['label'] }} menu">
                                            <span aria-hidden="true">×</span>
                                        </button>

                                        <div class="rgu-mega__intro">
                                            <h2 class="rgu-mega__title">{{ $item['label'] }}</h2>
                                            <p class="rgu-mega__text">{{ $item['intro'] }}</p>
                                        </div>

                                        @if (($item['layout'] ?? 'standard') === 'grouped')
                                            <div class="rgu-mega__group">
                                                <p class="rgu-mega__heading rgu-mega__heading--center">{{ $item['groupHeading'] ?? $item['label'] }}</p>
                                                <div class="rgu-mega__group-columns">
                                                    @foreach ($item['columns'] as $col)
                                                        <ul class="rgu-mega__links">
                                                            @foreach ($col['links'] as $link)
                                                                @php
                                                                    $href = $resolveNavHref($link);
                                                                    $isExt = (bool) ($link['external'] ?? false);
                                                                    $isCur = isset($link['slug']) && ! isset($link['anchor']) && $currentSlug === $link['slug'];
                                                                @endphp
                                                                <li>
                                                                    <a
                                                                        class="rgu-mega__link {{ $isCur ? 'is-current' : '' }}"
                                                                        href="{{ $href }}"
                                                                        @if ($isExt) target="_blank" rel="noopener noreferrer" @endif
                                                                        @if ($isCur) aria-current="page" @endif
                                                                    >
                                                                        <span>{{ $link['label'] }}</span>
                                                                        <svg class="rgu-mega__link-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"></path></svg>
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @else
                                            @foreach ($item['columns'] as $col)
                                                <div class="rgu-mega__column">
                                                    <p class="rgu-mega__heading">{{ $col['heading'] }}</p>
                                                    <ul class="rgu-mega__links">
                                                        @foreach ($col['links'] as $link)
                                                            @php
                                                                $href = $resolveNavHref($link);
                                                                $isExt = (bool) ($link['external'] ?? false);
                                                                $isCur = isset($link['slug']) && ! isset($link['anchor']) && $currentSlug === $link['slug'];
                                                            @endphp
                                                            <li>
                                                                <a
                                                                    class="rgu-mega__link {{ $isCur ? 'is-current' : '' }}"
                                                                    href="{{ $href }}"
                                                                    @if ($isExt) target="_blank" rel="noopener noreferrer" @endif
                                                                    @if ($isCur) aria-current="page" @endif
                                                                >
                                                                    <span>{{ $link['label'] }}</span>
                                                                    <svg class="rgu-mega__link-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"></path></svg>
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endforeach
                                        @endif

                                        @if (! empty($item['feature']))
                                            <div class="rgu-mega__feature">
                                                <img src="{{ asset($item['feature']['image']) }}" alt="{{ $item['feature']['title'] }}" loading="lazy">
                                                <h3>{{ $item['feature']['title'] }}</h3>
                                                <p>{{ $item['feature']['text'] }}</p>
                                                <a class="rgu-mega__cta" href="{{ route('pages.show', $item['feature']['slug']) }}">
                                                    {{ $item['feature']['cta'] }}
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @else
                            <li class="main-nav__item">
                                <a
                                    class="main-nav__link {{ $isActive ? 'is-active' : '' }} {{ $isHomeItem ? 'navigation-home' : '' }}"
                                    href="{{ $itemHref }}"
                                    @if ($isActive) aria-current="page" @endif
                                >
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </nav>

            <div class="site-header__mobile-actions">
                <a class="button button--primary button--compact site-header__apply-mobile" href="{{ route('pages.show', 'admission') }}">
                    Apply Now
                </a>
                <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-menu" aria-label="Open navigation menu">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M4 7h16M4 12h16M4 17h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>
