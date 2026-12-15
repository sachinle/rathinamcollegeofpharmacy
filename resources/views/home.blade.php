@extends('layouts.app')

@section('title', 'Rathinam College of Pharmacy | Shape the future of healthcare')

@section('content')
    {{-- 1. Arched Full-Bleed Hero Slider --}}
    <section class="hero" aria-label="Pharmacy highlights">
        <div class="hero__stage-wrap">
            <div class="hero__stage hero-slider" data-pharmacy-slider aria-label="Pharmacy highlights" aria-roledescription="carousel">
                <div class="hero__slides">
                    <article class="hero-slide is-active" data-slide data-slide-caption="RATHINAM COLLEGE OF PHARMACY · EACHANARI CAMPUS" aria-label="1 of 3" aria-roledescription="slide" aria-hidden="false" role="group">
                        <img class="hero-slide__image" src="{{ asset('media/20d8346b0a-Pharmacy-p-1600.jpeg') }}" alt="Rathinam College of Pharmacy campus and laboratories" fetchpriority="high">
                        <div class="container-site hero__content">
                            <p class="eyebrow eyebrow--light">Admissions {{ date('Y') }}–{{ date('Y') + 1 }} Open · B. Pharmacy</p>
                            <h1 class="hero-panel__title" id="hero-title">Build your future in pharmacy at Rathinam</h1>
                            <p class="hero__intro">Learn the science of medicines through hands-on laboratory training, ethical mentorship and purposeful healthcare education in Coimbatore.</p>
                            <div class="hero__actions">
                                <a class="button button--primary" href="#programmes">Explore B. Pharmacy</a>
                                <a class="hero-pill-link" href="{{ route('pages.show', 'about-us') }}">
                                    <span class="hero-pill-link__icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24"><path d="M7 17 17 7M9 7h8v8"></path></svg>
                                    </span>
                                    <span>Discover Rathinam</span>
                                </a>
                            </div>
                        </div>
                    </article>

                    <article class="hero-slide" data-slide data-slide-caption="PHARMACEUTICAL SCIENCES · HANDS-ON LABORATORY PRACTICE" aria-label="2 of 3" aria-roledescription="slide" aria-hidden="true" role="group" inert>
                        <img class="hero-slide__image" src="{{ asset('media/7f91464be8-TECHNOLOGY-LABORATORIES2.jpg') }}" alt="Pharmaceutical research laboratory at Rathinam" loading="lazy">
                        <div class="container-site hero__content">
                            <p class="eyebrow eyebrow--light">Research &amp; Discovery · Five Core Departments</p>
                            <h2 class="hero-panel__title">Study Medicines. Shape Better Healthcare.</h2>
                            <p class="hero__intro">Gain practical mastery across Pharmaceutics, Pharmacology, Pharmaceutical Chemistry, Pharmacognosy and Pharmacy Practice.</p>
                            <div class="hero__actions">
                                <a class="button button--primary" href="{{ route('pages.show', 'departments') }}">Explore Departments</a>
                                <a class="hero-pill-link" href="{{ route('pages.show', 'research') }}">
                                    <span class="hero-pill-link__icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24"><path d="M7 17 17 7M9 7h8v8"></path></svg>
                                    </span>
                                    <span>Research &amp; Innovation</span>
                                </a>
                            </div>
                        </div>
                    </article>

                    <article class="hero-slide" data-slide data-slide-caption="RATHINAM TECHZONE · EACHANARI, COIMBATORE" aria-label="3 of 3" aria-roledescription="slide" aria-hidden="true" role="group" inert>
                        <img class="hero-slide__image" src="{{ asset('images/campus-life.jpg') }}" alt="Students collaborating at Rathinam College of Pharmacy" loading="lazy">
                        <div class="container-site hero__content">
                            <p class="eyebrow eyebrow--light">Life at Rathinam · Coimbatore Campus</p>
                            <h2 class="hero-panel__title">A Campus for Curious Minds &amp; Caring Leaders</h2>
                            <p class="hero__intro">Learn alongside dedicated pharmacy educators, take part in national workshops and grow within a vibrant Techzone community.</p>
                            <div class="hero__actions">
                                <a class="button button--primary" href="{{ route('pages.show', 'infrastructure') }}">Explore Campus</a>
                                <a class="hero-pill-link" href="{{ route('pages.show', 'events') }}">
                                    <span class="hero-pill-link__icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24"><path d="M7 17 17 7M9 7h8v8"></path></svg>
                                    </span>
                                    <span>Campus Events</span>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="hero-slider__footer">
                    <div class="container-site hero-slider__footer-inner">
                        <div class="hero-slider__bar">
                            <span class="hero-slider__count" data-slide-count aria-live="polite">01 <span>/ 03</span></span>

                            <div class="hero-slider__indicators" role="group" aria-label="Choose a featured slide">
                                <button type="button" data-slide-to="0" aria-label="Show slide 1" aria-current="true"></button>
                                <button type="button" data-slide-to="1" aria-label="Show slide 2"></button>
                                <button type="button" data-slide-to="2" aria-label="Show slide 3"></button>
                            </div>

                            <div class="hero-slider__controls" aria-label="Hero slideshow controls">
                                <button type="button" data-slide-prev aria-label="Show previous slide">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
                                </button>
                                <button class="hero-slider__pause" type="button" data-slide-toggle aria-pressed="false" aria-label="Pause slideshow">
                                    <svg data-icon-pause viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="6.5" y="5" width="3.5" height="14" rx="1"></rect>
                                        <rect x="14" y="5" width="3.5" height="14" rx="1"></rect>
                                    </svg>
                                    <svg data-icon-play viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M8 5.25v13.5L19 12 8 5.25Z"></path>
                                    </svg>
                                </button>
                                <button type="button" data-slide-next aria-label="Show next slide">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"></path></svg>
                                </button>
                            </div>

                            <p class="hero-slider__caption" data-slide-caption-display>RATHINAM COLLEGE OF PHARMACY · EACHANARI CAMPUS</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Recognition & Affiliations Strip --}}
    <section class="accreditation" id="recognition" aria-label="Affiliations and approvals">
        <div class="container-site">
            <div class="accreditation__header">
                <div class="accreditation__titles">
                    <h2>Recognised, approved &amp; affiliated</h2>
                    <p>Statutory recognitions governing B. Pharmacy education at Rathinam</p>
                </div>
                <a class="text-link" href="{{ route('pages.show', 'affiliation') }}">View approvals</a>
            </div>

            <div class="accreditation__grid accreditation__grid--three">
                <article class="accreditation-card">
                    <span class="accreditation-card__badge">01</span>
                    <div>
                        <small>Affiliated University</small>
                        <strong>The Tamil Nadu Dr. M.G.R. Medical University</strong>
                    </div>
                </article>
                <article class="accreditation-card">
                    <span class="accreditation-card__badge">02</span>
                    <div>
                        <small>Statutory Council</small>
                        <strong>Pharmacy Council of India (PCI)</strong>
                    </div>
                </article>
                <article class="accreditation-card">
                    <span class="accreditation-card__badge">03</span>
                    <div>
                        <small>State Approval</small>
                        <strong>Government of Tamil Nadu</strong>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- 3. College at a Glance (Dark Ocean-Teal Inset Panel) --}}
    <section class="section section--panel section--teal-dark" id="about" aria-labelledby="glance-title">
        <div class="panel-inset">
            <div class="glance__intro">
                <div>
                    <p class="eyebrow eyebrow--light">College at a glance</p>
                    <h2 class="section-heading__title section-heading__title--light" id="glance-title">Purpose-Driven Pharmacy Education in Coimbatore</h2>
                </div>
                <div class="glance__summary">
                    <p>A venture of the Rathinam Group, Rathinam College of Pharmacy (RPH) blends strong pharmaceutical sciences, practical laboratory mentoring and compassionate healthcare ethics.</p>
                    <a class="text-link text-link--light" href="{{ route('pages.show', 'about-us') }}">About Rathinam College of Pharmacy</a>
                </div>
            </div>

            <div class="metric-grid metric-grid--four">
                <div class="metric-item">
                    <strong>2023</strong>
                    <span>College established at Rathinam Techzone</span>
                </div>
                <div class="metric-item">
                    <strong>50+</strong>
                    <span>Years of Rathinam Group educational legacy</span>
                </div>
                <div class="metric-item">
                    <strong>60</strong>
                    <span>Approved annual B. Pharmacy intake</span>
                </div>
                <div class="metric-item">
                    <strong>4 Yrs</strong>
                    <span>Full-time semester pattern degree</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. B. Pharmacy & Five Departments (Interactive Horizontal Accordion) --}}
    <section class="section" id="programmes" aria-labelledby="programmes-title">
        <div class="container-site">
            <div class="section-bar">
                <div>
                    <p class="eyebrow">Academics &amp; Specializations</p>
                    <h2 class="section-heading__title" id="programmes-title">B. Pharmacy &amp; Five Core Departments</h2>
                </div>
                <div class="section-bar__aside">
                    <p>Hover or tap any strip to preview our undergraduate programme and specialist departments.</p>
                    <a class="text-link" href="{{ route('pages.show', 'academics') }}">Explore B. Pharmacy</a>
                </div>
            </div>

            @php
                $pillars = [
                    [
                        'num' => '01',
                        'short' => 'B. Pharmacy',
                        'badge' => 'Undergraduate Programme',
                        'title' => 'Bachelor of Pharmacy',
                        'desc' => 'A four-year full-time degree complying with PCI Regulations 2014, preparing graduates for clinical, industrial and research roles.',
                        'image' => asset('images/pharmacy-course.jpg'),
                        'url' => route('pages.show', 'academics'),
                        'cta' => 'Explore B. Pharmacy',
                        'items' => [
                            ['name' => 'Bachelor of Pharmacy (B. Pharm)', 'meta' => 'UG · 4 YRS'],
                            ['name' => 'Approved Annual Intake', 'meta' => '60 SEATS'],
                            ['name' => 'Five Specialist Lab Departments', 'meta' => 'PCI NORMS'],
                        ],
                    ],
                    [
                        'num' => '02',
                        'short' => 'Pharmaceutics',
                        'badge' => 'Incl. Pharmaceutical Bio-technology',
                        'title' => 'Department of Pharmaceutics',
                        'desc' => 'Focused on drug formulation, dosage form design, industrial pharmacy, biopharmaceutics and novel drug delivery systems.',
                        'image' => asset('images/departments/pharmaceutics.jpg'),
                        'url' => route('pages.show', 'pharmaceutics'),
                        'cta' => 'Explore Pharmaceutics',
                        'items' => [
                            ['name' => 'Industrial & Physical Pharmacy', 'meta' => 'CORE LAB'],
                            ['name' => 'Biopharmaceutics & Pharmacokinetics', 'meta' => 'THEORY'],
                            ['name' => 'Novel Drug Delivery & Biotech', 'meta' => 'ADVANCED'],
                        ],
                    ],
                    [
                        'num' => '03',
                        'short' => 'Pharmacology',
                        'badge' => 'Drug Action & Safety',
                        'title' => 'Department of Pharmacology',
                        'desc' => 'Studying pharmacokinetic, pharmacodynamic and toxicological drug profiles across preclinical and clinical pharmacy.',
                        'image' => asset('images/departments/pharmacology.jpg'),
                        'url' => route('pages.show', 'pharmacology'),
                        'cta' => 'Explore Pharmacology',
                        'items' => [
                            ['name' => 'Anti-inflammatory & Analgesic Screening', 'meta' => 'IN VITRO'],
                            ['name' => 'Anti-diabetic & Anti-cancer Studies', 'meta' => 'RESEARCH'],
                            ['name' => 'Preclinical & Clinical Pharmacology', 'meta' => 'PRACTICAL'],
                        ],
                    ],
                    [
                        'num' => '04',
                        'short' => 'Pharm. Chemistry',
                        'badge' => 'Incl. Pharmaceutical Analysis',
                        'title' => 'Pharmaceutical Chemistry',
                        'desc' => 'Integrating organic, inorganic, medicinal, synthetic and analytical chemistry for drug design and quality testing.',
                        'image' => asset('images/departments/pharmaceutical-chemistry.jpg'),
                        'url' => route('pages.show', 'pharmaceutical-chemistry'),
                        'cta' => 'Explore Pharm. Chemistry',
                        'items' => [
                            ['name' => 'Medicinal & Synthetic Chemistry', 'meta' => 'SYNTHESIS'],
                            ['name' => 'Analytical & Quality Assurance', 'meta' => 'INSTRUMENTS'],
                            ['name' => 'Organic & Inorganic Chemistry', 'meta' => 'FOUNDATION'],
                        ],
                    ],
                    [
                        'num' => '05',
                        'short' => 'Pharmacognosy',
                        'badge' => 'Natural Products',
                        'title' => 'Department of Pharmacognosy',
                        'desc' => 'Extracting, isolating and standardizing medicinal plant compounds and herbal formulations through modern analysis.',
                        'image' => asset('images/departments/pharmacognosy.jpg'),
                        'url' => route('pages.show', 'pharmacognosy'),
                        'cta' => 'Explore Pharmacognosy',
                        'items' => [
                            ['name' => 'Herbal Drug Standardization', 'meta' => 'CORE LAB'],
                            ['name' => 'Volatile Oils & Phytochemistry', 'meta' => 'EXTRACTION'],
                            ['name' => 'Chromatographic Plant Analysis', 'meta' => 'TESTING'],
                        ],
                    ],
                    [
                        'num' => '06',
                        'short' => 'Pharmacy Practice',
                        'badge' => 'Clinical & Patient Care',
                        'title' => 'Department of Pharmacy Practice',
                        'desc' => 'Covering hospital and community pharmacy workflows, clinical trials, pharmacovigilance and patient counselling.',
                        'image' => asset('images/departments/pharmacy-practice.jpg'),
                        'url' => route('pages.show', 'pharmacy-practice'),
                        'cta' => 'Explore Pharmacy Practice',
                        'items' => [
                            ['name' => 'Clinical Trials & Pharmacovigilance', 'meta' => 'CLINICAL'],
                            ['name' => 'Hospital & Community Training', 'meta' => 'PRACTICE'],
                            ['name' => 'Patient Counselling & Ethics', 'meta' => 'CARE'],
                        ],
                    ],
                ];
            @endphp

            <div class="school-accordion" data-school-accordion role="region" aria-label="Pharmacy programme and departments">
                @foreach ($pillars as $index => $pillar)
                    <article
                        class="school-pillar {{ $index === 0 ? 'is-active' : '' }}"
                        data-pillar
                        tabindex="0"
                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                    >
                        <img class="school-pillar__bg" src="{{ $pillar['image'] }}" alt="" loading="lazy">
                        <div class="school-pillar__scrim"></div>

                        <div class="school-pillar__top">
                            <span class="school-pillar__num">{{ $pillar['num'] }}</span>
                            <a class="school-pillar__arrow" href="{{ $pillar['url'] }}" aria-label="{{ $pillar['cta'] }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"></path></svg>
                            </a>
                        </div>

                        <p class="school-pillar__vertical-title" aria-hidden="true">{{ $pillar['short'] }}</p>

                        <div class="school-pillar__content">
                            <span class="school-pillar__badge">{{ $pillar['badge'] }}</span>
                            <h3>{{ $pillar['title'] }}</h3>
                            <p class="school-pillar__desc">{{ $pillar['desc'] }}</p>

                            <ul class="school-pillar__programmes">
                                @foreach ($pillar['items'] as $subItem)
                                    <li>
                                        <span>{{ $subItem['name'] }}</span>
                                        <small>{{ $subItem['meta'] }}</small>
                                    </li>
                                @endforeach
                            </ul>

                            <a class="button button--white school-pillar__cta" href="{{ $pillar['url'] }}">
                                {{ $pillar['cta'] }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. The Rathinam Experience (Compact 4-Column Asymmetric Bento Grid) --}}
    <section class="section section--tint" id="vision" aria-labelledby="rph-way-title">
        <div class="container-site">
            <div class="section-bar">
                <div>
                    <p class="eyebrow">The RPH Advantage</p>
                    <h2 class="section-heading__title" id="rph-way-title">Why Choose Rathinam College of Pharmacy</h2>
                </div>
                <div class="section-bar__aside">
                    <p>Purpose-built laboratories, active faculty mentorship and strong student outcomes in Coimbatore.</p>
                    <a class="text-link" href="{{ route('pages.show', 'faculty-details') }}">Meet Our Faculty</a>
                </div>
            </div>

            <div class="bento-grid">
                <a class="bento-tile bento-tile--feature" href="{{ route('pages.show', 'infrastructure') }}">
                    <img src="{{ asset('images/campus-building.jpg') }}" alt="Rathinam College of Pharmacy Techzone campus" loading="lazy">
                    <span class="bento-tile__num">01</span>
                    <span class="bento-tile__arrow" aria-hidden="true">↗</span>
                    <div class="bento-tile__body">
                        <h3>Purpose-Built Campus &amp; Laboratories</h3>
                        <p>Study at Rathinam Techzone, Eachanari with dedicated PCI-compliant labs, seminar halls and collaborative learning spaces.</p>
                    </div>
                </a>

                <a class="bento-tile" href="{{ route('pages.show', 'faculty-details') }}">
                    <img src="{{ asset('images/college-feature.jpg') }}" alt="Faculty mentoring pharmacy students" loading="lazy">
                    <span class="bento-tile__num">02</span>
                    <span class="bento-tile__arrow" aria-hidden="true">↗</span>
                    <div class="bento-tile__body">
                        <h3>18 Dedicated Faculty</h3>
                        <p>Doctorates, professors and researchers mentoring students across every semester.</p>
                    </div>
                </a>

                <a class="bento-tile" href="{{ route('pages.show', 'industrial-visit') }}">
                    <img src="{{ asset('media/7f91464be8-TECHNOLOGY-LABORATORIES2.jpg') }}" alt="Pharmaceutical plant and lab exposure" loading="lazy">
                    <span class="bento-tile__num">03</span>
                    <span class="bento-tile__arrow" aria-hidden="true">↗</span>
                    <div class="bento-tile__body">
                        <h3>Industry Exposure</h3>
                        <p>Curated industrial visits, lab training workshops and guest lectures.</p>
                    </div>
                </a>

                <a class="bento-tile" href="{{ route('pages.show', 'university-toppers') }}">
                    <img src="{{ asset('media/064d5f435a-III-SEM-TOPPERS-MARCH-2026.jpeg') }}" alt="University semester toppers at Rathinam" loading="lazy">
                    <span class="bento-tile__num">04</span>
                    <span class="bento-tile__arrow" aria-hidden="true">↗</span>
                    <div class="bento-tile__body">
                        <h3>University Toppers</h3>
                        <p>Consistent semester distinctions under Dr. M.G.R. Medical University.</p>
                    </div>
                </a>

                <a class="bento-tile" href="{{ route('pages.show', 'events') }}">
                    <img src="{{ asset('images/campus-life.jpg') }}" alt="Student celebrations and campus life" loading="lazy">
                    <span class="bento-tile__num">05</span>
                    <span class="bento-tile__arrow" aria-hidden="true">↗</span>
                    <div class="bento-tile__body">
                        <h3>Vibrant Student Life</h3>
                        <p>34+ cultural festivals, Pharma Wars sports meets and outreach camps.</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- 6. Placements & Research Outcomes (Unified Dark Midnight Inset Panel) --}}
    <section class="section section--panel section--night" id="placements" aria-labelledby="outcomes-title">
        <div class="panel-inset">
            <div class="section-bar section-bar--light">
                <div>
                    <p class="eyebrow eyebrow--light">Outcomes &amp; Innovation</p>
                    <h2 class="section-heading__title section-heading__title--light" id="outcomes-title">Career Pathways &amp; Research Impact</h2>
                </div>
                <div class="section-bar__aside section-bar__aside--light">
                    <p>Dedicated placement drives alongside faculty-guided publications, patents, grants and national workshops.</p>
                </div>
            </div>

            <div class="placements">
                <div class="placement-board">
                    <div class="placement-board__media">
                        <img src="{{ asset('images/pharmacy-careers.jpg') }}" alt="Pharmacy career readiness and patient care" loading="lazy">
                    </div>
                    <div class="placement-board__body">
                        <p class="placement-board__live">
                            <span class="pill__dot" aria-hidden="true"></span>
                            PLACEMENT CELL · B. PHARMACY
                        </p>
                        <div class="placement-board__headline">
                            <div>
                                <strong>10+</strong>
                                <span>Healthcare &amp; Pharma Career Roles</span>
                            </div>
                            <div class="placement-board__right-stat">
                                <strong>On &amp; Off</strong>
                                <span>Campus Drives</span>
                            </div>
                        </div>

                        <div class="placement-board__tiers">
                            <p class="placement-board__tiers-label">Key recruitment &amp; training focus</p>
                            <div class="tier-row">
                                <div><strong>Campus Drives</strong><small>East West Pharma · Omega HealthCare</small></div>
                                <span class="tier-bar"><span style="width: 90%"></span></span>
                            </div>
                            <div class="tier-row">
                                <div><strong>Clinical &amp; PV</strong><small>Clinical research &amp; pharmacovigilance</small></div>
                                <span class="tier-bar"><span style="width: 82%"></span></span>
                            </div>
                            <div class="tier-row">
                                <div><strong>Paid Internships</strong><small>Pharma marketing &amp; core industry</small></div>
                                <span class="tier-bar"><span style="width: 76%"></span></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="placements__right">
                    <div class="placement-cards">
                        <a class="placement-stat-card" href="{{ route('pages.show', 'publications') }}">
                            <strong>13+</strong>
                            <span>Peer-reviewed journals, books &amp; chapters published</span>
                        </a>
                        <a class="placement-stat-card" href="{{ route('pages.show', 'patents') }}">
                            <strong>08</strong>
                            <span>Patents filed &amp; sponsored research grants</span>
                        </a>
                        <a class="placement-stat-card" href="{{ route('pages.show', 'seminar-conference-workshop-conducted') }}">
                            <strong>48+</strong>
                            <span>Seminars, lab workshops &amp; training programmes</span>
                        </a>
                        <a class="placement-stat-card placement-stat-card--accent" href="{{ route('pages.show', 'fdp') }}">
                            <strong>30+</strong>
                            <span>National Faculty Development Programmes completed</span>
                        </a>
                    </div>

                    <div class="placements__actions home-outcomes-actions">
                        <a class="button button--white" href="{{ route('pages.show', 'placements') }}">
                            Explore Placements
                        </a>
                        <a class="button button--outline-light" href="{{ route('pages.show', 'research') }}">
                            Research &amp; Development
                        </a>
                    </div>

                    <div class="achievers-block">
                        <p class="achievers-block__label">Recent student honours</p>
                        <a class="achiever-card" href="{{ route('pages.show', 'achievements') }}">
                            <img src="{{ asset('media/7e9fa87b5a-V-SEM-TOPPER-MARCH-2026.jpeg') }}" alt="Student achievers at Rathinam College of Pharmacy" loading="lazy">
                            <div>
                                <small>AWARDS &amp; ACHIEVEMENTS</small>
                                <h4>₹20,000 in 2026 Cash Prizes &amp; National Seminar Awards</h4>
                                <p>Explore student victories across SARVAM 2026, THIRDBIOME Reels Challenge and pharmacy competitions.</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. Frequently Asked Questions (2-Column Split) --}}
    <section class="section section--faq" id="faq" aria-labelledby="faq-title">
        <div class="container-site faq">
            <div class="faq__intro">
                <p class="eyebrow">Questions, Answered</p>
                <h2 class="section-heading__title" id="faq-title">Frequently asked questions</h2>
                <p class="faq__lead">The essentials applicants and parents ask most before applying to Rathinam College of Pharmacy.</p>

                <div class="help-card">
                    <h3>Still have questions?</h3>
                    <p>Talk directly with our admissions team at <a href="tel:+918448448909">+91 844 844 8909</a> or send us an online enquiry.</p>
                    <a class="text-link" href="{{ route('pages.show', 'contact-us') }}">Contact Admissions</a>
                </div>
            </div>

            <div class="faq__list">
                <details class="faq-entry" open>
                    <summary>
                        <div>
                            <span>PROGRAMME &amp; DURATION</span>
                            <strong>What programme is offered at Rathinam College of Pharmacy?</strong>
                        </div>
                        <span class="faq-entry__toggle" aria-hidden="true">+</span>
                    </summary>
                    <p>Rathinam College of Pharmacy offers the 4-year full-time Bachelor of Pharmacy (B. Pharmacy) undergraduate degree with an approved intake of 60 seats, complying with PCI Regulations 2014.</p>
                </details>

                <details class="faq-entry">
                    <summary>
                        <div>
                            <span>AFFILIATION &amp; APPROVAL</span>
                            <strong>Is Rathinam College of Pharmacy PCI approved and university affiliated?</strong>
                        </div>
                        <span class="faq-entry__toggle" aria-hidden="true">+</span>
                    </summary>
                    <p>Yes. The college is affiliated with The Tamil Nadu Dr. M.G.R. Medical University, Chennai, approved by the Government of Tamil Nadu and recognised by the Pharmacy Council of India (PCI).</p>
                </details>

                <details class="faq-entry">
                    <summary>
                        <div>
                            <span>CAREERS &amp; PLACEMENTS</span>
                            <strong>What career pathways follow a B. Pharmacy degree?</strong>
                        </div>
                        <span class="faq-entry__toggle" aria-hidden="true">+</span>
                    </summary>
                    <p>Graduates pursue roles as hospital pharmacists, drug inspectors, regulatory specialists, formulation scientists, quality assurance analysts, researchers and pharmaceutical marketing managers.</p>
                </details>

                <details class="faq-entry">
                    <summary>
                        <div>
                            <span>ADMISSIONS &amp; CAMPUS VISIT</span>
                            <strong>How can I enquire about admissions or visit the campus?</strong>
                        </div>
                        <span class="faq-entry__toggle" aria-hidden="true">+</span>
                    </summary>
                    <p>Call our admissions team at +91 844 844 8909, email admission@rathinam.in, or click Apply Now in the header to connect with our counsellors.</p>
                </details>
            </div>
        </div>
    </section>
@endsection
