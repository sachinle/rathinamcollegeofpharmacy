{{-- Sticky Section Sub-Nav --}}
<nav class="section-nav" aria-label="Newsletter sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#r-connect-editions">R-Connect Editions</a>
        <a href="#rathinam-med">Rathinam Med</a>
        <a href="#other-publications">Research Publications</a>
    </div>
</nav>

{{-- Dark Ocean-Teal Inset Hero + 4-Column Stats Bar --}}
<section class="page-hero" aria-labelledby="page-title">
    <div class="page-hero__panel">
        <div class="page-hero__grid">
            <div class="page-hero__copy">
                <nav class="breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('pages.show', 'academics') }}">Academics</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">R-Connect &amp; Rathinam Med</span>
                </nav>
                <p class="eyebrow eyebrow--light">College Newsletters &amp; Bulletins</p>
                <h1 id="page-title">R-Connect &amp; Rathinam Med</h1>
                <p class="page-hero__lead">Read official editions of R-Connect, our campus newsletter capturing academic milestones, student achievements, and events, alongside the RathinaMED pharmaceutical magazine.</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="#r-connect-editions">Browse R-Connect</a>
                    <a class="button button--outline-light" href="#rathinam-med">RathinaMED 2025</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('images/campus-life.jpg') }}" alt="Campus life and publications at Rathinam College of Pharmacy" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats" aria-label="Publications highlights">
            <div>
                <strong>3</strong>
                <span>R-Connect Newsletter Editions</span>
            </div>
            <div>
                <strong>2025</strong>
                <span>RathinaMED Edition</span>
            </div>
            <div>
                <strong>PDF &amp; Flipbook</strong>
                <span>Digital Reader Formats</span>
            </div>
            <div>
                <strong>RPH</strong>
                <span>Faculty &amp; Student Editorial</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. R-Connect & RathinaMED Editions --}}
<section class="section section--tint" id="r-connect-editions" aria-labelledby="r-connect-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Institutional Newsletters</p>
                <h2 class="section-heading__title" id="r-connect-title">R-Connect &amp; RathinaMED Editions</h2>
            </div>
            <div class="section-bar__aside">
                <p>Explore published editions of our biannual campus newsletter R-Connect and the annual RathinaMED healthcare and pharmacy bulletin.</p>
            </div>
        </div>

        <div class="approval-grid">
            <article class="approval-card">
                <div class="approval-card__head">
                    <span class="approval-card__badge">01</span>
                    <div>
                        <p class="approval-card__eyebrow">Campus Newsletter</p>
                        <h3>R-Connect Editions</h3>
                    </div>
                </div>
                <p class="approval-card__desc">Highlights of seminars, workshops, industrial visits, student laurels, and community pharmacy outreach across each semester.</p>
                <ul class="approval-docs">
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/Rathinam-Connect-Edition-4-Final-Copy.pdf" target="_blank" rel="noopener noreferrer">
                            <span>R-Connect – September 2025 (Edition 4)</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://heyzine.com/flip-book/e4551a8151.html" target="_blank" rel="noopener noreferrer">
                            <span>R-Connect – March 2025 (Interactive Flipbook)</span>
                            <span class="approval-docs__pill">Open Flipbook</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2025/04/Rathinam-Connect-Edition-2.pdf" target="_blank" rel="noopener noreferrer">
                            <span>R-Connect – October 2024 (Edition 2)</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                </ul>
            </article>

            <article class="approval-card" id="rathinam-med">
                <div class="approval-card__head">
                    <span class="approval-card__badge">02</span>
                    <div>
                        <p class="approval-card__eyebrow">Pharmacy Bulletin</p>
                        <h3>Rathinam Med</h3>
                    </div>
                </div>
                <p class="approval-card__desc">Dedicated healthcare, pharmacology, and student pharmaceutical science magazine curated by Rathinam College of Pharmacy.</p>
                <ul class="approval-docs">
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/RathinaMED-2025.pdf" target="_blank" rel="noopener noreferrer">
                            <span>RathinaMED 2025 Edition</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                </ul>
            </article>
        </div>
    </div>
</section>

{{-- 2. Research Publications Dark Inset Panel --}}
<section class="section section--panel section--teal-dark" id="other-publications" aria-labelledby="other-pub-title">
    <div class="panel-inset">
        <div class="university-banner">
            <div>
                <p class="eyebrow eyebrow--light">Academic Output</p>
                <h2 class="section-heading__title section-heading__title--light" id="other-pub-title">Explore Faculty Research Publications &amp; Manuals</h2>
                <p class="university-banner__text">Browse peer-reviewed journal articles, authored textbooks, book chapters, and semester-wise B. Pharmacy practical manuals.</p>
            </div>
            <div class="university-banner__actions">
                <a class="button button--white" href="{{ route('pages.show', 'publications') }}">Research Publications</a>
                <a class="button button--outline-light" href="{{ route('pages.show', 'practical-manuals') }}">Practical Manuals</a>
            </div>
        </div>
    </div>
</section>
