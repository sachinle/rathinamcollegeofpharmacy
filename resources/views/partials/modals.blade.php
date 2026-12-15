{{-- Mobile Navigation Drawer --}}
<dialog class="menu-drawer" id="site-menu" aria-labelledby="menu-drawer-title">
    <div class="menu-drawer__panel">
        <div class="menu-drawer__header">
            <div class="menu-drawer__identity menu-drawer__identity--banner">
                <img src="{{ asset('images/rathinam-pharmacy-logo.png') }}" alt="Rathinam College of Pharmacy">
                <h2 class="sr-only" id="menu-drawer-title">Rathinam College of Pharmacy</h2>
            </div>
            <button class="dialog-close" type="button" data-menu-close aria-label="Close menu">
                <span aria-hidden="true">×</span>
            </button>
        </div>

        <nav class="primary-navigation" id="primary-navigation" aria-label="Mobile navigation">
            @php
                $resolveDrawerHref = static function (array $node): string {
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
            @endphp

            @foreach (config('college-pages.navigation') as $item)
                @php
                    $isHomeItem = ($item['route'] ?? null) === 'home';
                    $hasColumns = ! empty($item['columns']);
                    $itemHref = $resolveDrawerHref($item);
                    $isCurrent = $isHomeItem
                        ? request()->routeIs('home')
                        : (isset($item['slug']) && request()->route('slug') === $item['slug']);
                @endphp

                @if ($hasColumns)
                    <details class="navigation-group {{ $isCurrent ? 'is-active' : '' }}" @if ($isCurrent) open @endif>
                        <summary>{{ $item['label'] }} <span aria-hidden="true">+</span></summary>
                        <div class="navigation-dropdown">
                            @foreach ($item['columns'] as $col)
                                @foreach ($col['links'] as $link)
                                    @php
                                        $linkHref = $resolveDrawerHref($link);
                                        $isExt = (bool) ($link['external'] ?? false);
                                        $isCur = isset($link['slug']) && ! isset($link['anchor']) && request()->route('slug') === $link['slug'];
                                    @endphp
                                    <a
                                        class="{{ $isCur ? 'is-current' : '' }}"
                                        href="{{ $linkHref }}"
                                        @if ($isExt) target="_blank" rel="noopener noreferrer" @endif
                                        @if ($isCur) aria-current="page" @endif
                                    >
                                        {{ $link['label'] }}@if ($isExt) <span aria-hidden="true">↗</span>@endif
                                    </a>
                                @endforeach
                            @endforeach
                        </div>
                    </details>
                @else
                    <a
                        class="navigation-direct {{ $isHomeItem ? 'navigation-home' : '' }} {{ $isCurrent ? 'is-current' : '' }}"
                        href="{{ $itemHref }}"
                        @if ($isCurrent) aria-current="page" @endif
                    >
                        {{ $item['label'] }} <span aria-hidden="true">↗</span>
                    </a>
                @endif
            @endforeach

            <details class="navigation-group">
                <summary>Campus &amp; Industry <span aria-hidden="true">+</span></summary>
                <div class="navigation-dropdown">
                    <a href="{{ route('pages.show', 'placements') }}">Placements</a>
                    <a href="{{ route('pages.show', 'events') }}">Events</a>
                    <a href="{{ route('pages.show', 'industrial-visit') }}">Industrial Visit</a>
                    <a href="{{ route('pages.show', 'mou') }}">MOU Partnerships</a>
                    <a href="{{ route('pages.show', 'infrastructure') }}">Infrastructure</a>
                    <a href="{{ route('pages.show', 'careers') }}">Careers</a>
                    <a href="{{ route('pages.show', 'contact-us') }}">Contact Us</a>
                </div>
            </details>
        </nav>

        <div class="menu-drawer__actions">
            <a class="button button--primary" href="{{ route('pages.show', 'admission') }}">Apply Now</a>
            <button class="button button--outline" type="button" data-admissions-open aria-haspopup="dialog" aria-controls="admissions-drawer">Enquire Now</button>
            <button class="button button--outline" type="button" data-search-open aria-haspopup="dialog" aria-controls="site-search">Search College Pages</button>
            <a class="menu-drawer__contact" href="{{ route('pages.show', 'contact-us') }}">Contact the college</a>
        </div>
    </div>
</dialog>

{{-- Global Search Modal --}}
@php
    $searchEntries = [];
    $seenSearchKeys = [];
    $registerSearchSlug = static function (string $label, string $slug, string $category) use (&$searchEntries, &$seenSearchKeys): void {
        if (isset($seenSearchKeys[$slug])) {
            return;
        }
        $seenSearchKeys[$slug] = true;
        $searchEntries[] = [
            'label' => $label,
            'category' => $category,
            'href' => route('pages.show', $slug),
        ];
    };

    foreach (config('college-pages.navigation') as $navItem) {
        if (isset($navItem['slug'])) {
            $registerSearchSlug($navItem['label'], $navItem['slug'], $navItem['label']);
        }
        foreach ($navItem['columns'] ?? [] as $col) {
            foreach ($col['links'] as $lnk) {
                if (isset($lnk['slug']) && ! isset($lnk['anchor'])) {
                    $registerSearchSlug($lnk['label'], $lnk['slug'], $navItem['label']);
                }
            }
        }
    }

    foreach (config('college-pages.footer') as $groupName => $groupLinks) {
        foreach ($groupLinks as $lnk) {
            if (isset($lnk['slug'])) {
                $registerSearchSlug($lnk['label'], $lnk['slug'], $groupName);
            }
        }
    }
@endphp

<dialog class="site-search" id="site-search" aria-labelledby="site-search-title">
    <div class="site-search__panel">
        <div class="site-search__header">
            <div>
                <p class="eyebrow">Find your way</p>
                <h2 id="site-search-title">Search Rathinam Pharmacy</h2>
            </div>
            <button class="dialog-close" type="button" data-search-close aria-label="Close search">
                <span aria-hidden="true">×</span>
            </button>
        </div>
        <label class="site-search__label" for="site-search-input">Search pages, departments and programmes</label>
        <input class="site-search__input" id="site-search-input" type="search" autocomplete="off" placeholder="Try “academics”, “pharmacology” or “faculty”">
        <p class="site-search__status" data-search-status aria-live="polite">Popular pages</p>
        <div class="search-results" data-search-results aria-label="Matching college pages">
            <a class="search-result" data-search-item data-search-category="college" href="{{ route('home') }}">Home <span>College overview</span></a>
            @foreach ($searchEntries as $entry)
                <a class="search-result" data-search-item data-search-category="{{ strtolower($entry['category']) }}" href="{{ $entry['href'] }}">{{ $entry['label'] }} <span>{{ $entry['category'] }}</span></a>
            @endforeach
        </div>
        <p class="site-search__empty" data-search-empty hidden>No matching pages. Try a different search.</p>
    </div>
</dialog>

{{-- RGU-Style Split Enquire Now Modal with Live Rathinam Admissions Form --}}
<dialog class="admissions-drawer admissions-drawer--npf" id="admissions-drawer" aria-labelledby="admissions-drawer-title">
    <div class="admissions-modal__grid admissions-modal__grid--npf">
        <div class="admissions-modal__aside">
            <img class="admissions-modal__bg" src="{{ asset('images/campus-life.jpg') }}" alt="" loading="lazy">
            <div class="admissions-modal__aside-inner">
                <p class="eyebrow eyebrow--light">Admissions {{ date('Y') }}–{{ date('Y') + 1 }}</p>
                <h2 id="admissions-drawer-title">Begin your Rathinam Pharmacy journey</h2>
                <ul class="admissions-modal__checklist">
                    <li>Affiliated with The Tamil Nadu Dr. M.G.R. Medical University</li>
                    <li>Approved by the Pharmacy Council of India (PCI)</li>
                    <li>A counsellor calls you within 24 hours</li>
                </ul>

                <div class="admissions-modal__aside-contacts">
                    <a href="tel:+918448448909">+91 844 844 8909</a>
                    <a href="mailto:admission@rathinam.in">admission@rathinam.in</a>
                </div>
            </div>
        </div>

        <div class="admissions-modal__body admissions-modal__body--npf">
            <div class="admissions-modal__top">
                <div>
                    <h3>Enquire now</h3>
                    <p>Share a few details and our admissions team will guide you.</p>
                </div>
                <button class="dialog-close" type="button" data-admissions-close aria-label="Close admissions panel">
                    <span aria-hidden="true">×</span>
                </button>
            </div>

            <div class="npf-frame-wrap">
                <iframe
                    class="npf-frame"
                    title="Rathinam Admissions Enquiry Form"
                    data-npf-src="https://widgets.nopaperforms.com/register?&amp;r=&amp;q=&amp;w=03dcaa376b356afbd9099493e858e7e6&amp;m=&amp;cu={{ urlencode(url()->current()) }}"
                    src="about:blank"
                    frameborder="0"
                    width="100%"
                    height="540"
                    sandbox="allow-top-navigation allow-scripts allow-same-origin allow-downloads allow-popups allow-popups-to-escape-sandbox"
                    loading="lazy"
                ></iframe>
            </div>

            <p class="admissions-modal__note">
                Need another way to reach us? <a href="{{ route('pages.show', 'contact-us') }}#contact-form-section">Send an enquiry</a> via our Contact Us page or visit the <a href="{{ route('pages.show', 'admission') }}">Apply Now</a> page.
            </p>
        </div>
    </div>
</dialog>

{{-- Photo Lightbox Modal with Close (×) Button --}}
<dialog class="image-lightbox" id="image-lightbox" aria-labelledby="image-lightbox-title">
    <div class="image-lightbox__frame">
        <div class="image-lightbox__bar">
            <h2 class="image-lightbox__title" id="image-lightbox-title" data-lightbox-title-el>Photo Preview</h2>
            <button class="dialog-close image-lightbox__close" type="button" data-lightbox-close aria-label="Close photo preview">
                <span aria-hidden="true">×</span>
            </button>
        </div>

        <div class="image-lightbox__stage">
            <button class="image-lightbox__nav image-lightbox__nav--prev" type="button" data-lightbox-prev aria-label="Previous photo" hidden>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
            </button>
            <img src="" alt="" data-lightbox-img>
            <button class="image-lightbox__nav image-lightbox__nav--next" type="button" data-lightbox-next aria-label="Next photo" hidden>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"></path></svg>
            </button>
        </div>
    </div>
</dialog>

{{-- Floating Edge Widgets matching RGU --}}
<button class="sticky-enquire" type="button" data-admissions-open aria-haspopup="dialog" aria-controls="admissions-drawer">
    Enquire Now
</button>

<div class="floating-dock">
    <a class="floating-dock__contact" href="tel:+918448448909" aria-label="Call Rathinam Pharmacy admissions">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"></path>
        </svg>
    </a>
    <button class="ask-pharmacy" type="button" data-admissions-open aria-haspopup="dialog" aria-controls="admissions-drawer">
        <svg class="ask-pharmacy__spark" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z"></path>
        </svg>
        <span>Ask RPH</span>
    </button>
</div>
