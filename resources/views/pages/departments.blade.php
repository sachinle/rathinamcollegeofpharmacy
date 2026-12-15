@php
    $departmentsList = [
        [
            'num' => '01',
            'short' => 'Pharmacognosy',
            'name' => 'Department of Pharmacognosy',
            'slug' => 'pharmacognosy',
            'badge' => 'Natural Products & Phytochemistry',
            'image' => asset('images/departments/pharmacognosy.jpg'),
            'summary' => 'Dedicated to medicinal plants, crude drug evaluation, phytochemistry, herbal drug standardization and natural product pharmacology.',
            'items' => [
                ['name' => 'Medicinal Botany & Crude Drug Evaluation', 'meta' => 'CORE LAB'],
                ['name' => 'Phytochemistry & Herbal Extraction', 'meta' => 'PRACTICAL'],
                ['name' => 'Herbal Drug Technology & Standardization', 'meta' => 'RESEARCH'],
            ],
        ],
        [
            'num' => '02',
            'short' => 'Pharmacology',
            'name' => 'Department of Pharmacology',
            'slug' => 'pharmacology',
            'badge' => 'Drug Action & Clinical Safety',
            'image' => asset('images/departments/pharmacology.jpg'),
            'summary' => 'Explores how medicines interact with biological systems, covering human anatomy, pathophysiology, toxicology and experimental pharmacology.',
            'items' => [
                ['name' => 'Human Anatomy & Pathophysiology', 'meta' => 'FOUNDATION'],
                ['name' => 'Experimental Pharmacology Laboratories', 'meta' => 'CORE LAB'],
                ['name' => 'Clinical Toxicology & Pharmacovigilance', 'meta' => 'SAFETY'],
            ],
        ],
        [
            'num' => '03',
            'short' => 'Pharmaceutics',
            'name' => 'Department of Pharmaceutics',
            'slug' => 'pharmaceutics',
            'badge' => 'Incl. Pharmaceutical Bio-technology',
            'image' => asset('images/departments/pharmaceutics.jpg'),
            'summary' => 'Focuses on drug formulation, dosage form design, industrial pharmacy, biopharmaceutics, novel drug delivery systems and pharmaceutical biotechnology.',
            'items' => [
                ['name' => 'Dosage Form Design & Formulation', 'meta' => 'CORE LAB'],
                ['name' => 'Industrial Pharmacy & Production', 'meta' => 'PRACTICAL'],
                ['name' => 'Pharmaceutical Bio-technology & NDDS', 'meta' => 'ADVANCED'],
            ],
        ],
        [
            'num' => '04',
            'short' => 'Pharmacy Practice',
            'name' => 'Department of Pharmacy Practice',
            'slug' => 'pharmacy-practice',
            'badge' => 'Hospital & Community Care',
            'image' => asset('images/departments/pharmacy-practice.jpg'),
            'summary' => 'Bridges pharmaceutical science with direct patient care, hospital pharmacy management, clinical therapeutics, counselling and professional ethics.',
            'items' => [
                ['name' => 'Hospital & Clinical Pharmacy', 'meta' => 'CLINICAL'],
                ['name' => 'Patient Counselling & Therapeutics', 'meta' => 'CARE'],
                ['name' => 'Pharmacy Jurisprudence & Ethics', 'meta' => 'PRACTICE'],
            ],
        ],
        [
            'num' => '05',
            'short' => 'Pharm. Chemistry',
            'name' => 'Pharmaceutical Chemistry',
            'slug' => 'pharmaceutical-chemistry',
            'badge' => 'Incl. Pharmaceutical Analysis',
            'image' => asset('images/departments/pharmaceutical-chemistry.jpg'),
            'summary' => 'Covers drug design, organic and medicinal chemistry, biochemistry and modern analytical quality assurance across pharmaceutical compounds.',
            'items' => [
                ['name' => 'Medicinal & Organic Chemistry', 'meta' => 'SYNTHESIS'],
                ['name' => 'Pharmaceutical Analysis & QA', 'meta' => 'INSTRUMENTS'],
                ['name' => 'Biochemistry & Molecular Science', 'meta' => 'RESEARCH'],
            ],
        ],
    ];
@endphp

{{-- Sticky Section Sub-Nav (Strictly on-page sections) --}}
<nav class="section-nav" aria-label="Departments page sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#overview">Overview</a>
        <a href="#five-departments">Five Departments</a>
        <a href="#lab-ecosystem">Laboratory Ecosystem</a>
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
                    <span aria-current="page">{{ $page['title'] }}</span>
                </nav>
                <p class="eyebrow eyebrow--light">Academic Departments · B. Pharmacy</p>
                <h1 id="page-title">{{ $page['title'] }}</h1>
                <p class="page-hero__lead">Rathinam College of Pharmacy features fully equipped laboratories serving Pharmacognosy, Pharmacology, Pharmacy Practice, Pharmaceutics (including Pharmaceutical Bio-technology) and Pharmaceutical Chemistry (including Pharmaceutical Analysis).</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="#five-departments">Explore Departments</a>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'academics') }}">B. Pharmacy Academics</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('media/7f91464be8-TECHNOLOGY-LABORATORIES2.jpg') }}" alt="Pharmaceutical laboratories at Rathinam College of Pharmacy" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats">
            <div>
                <strong>05</strong>
                <span>Core pharmaceutical departments</span>
            </div>
            <div>
                <strong>4 Years</strong>
                <span>Lab-integrated B. Pharmacy curriculum</span>
            </div>
            <div>
                <strong>18</strong>
                <span>Dedicated pharmacy faculty members</span>
            </div>
            <div>
                <strong>PCI</strong>
                <span>Norms-compliant specialist labs</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. Department Ecosystem Overview Split --}}
<section class="section" id="overview" aria-labelledby="dept-overview-title">
    <div class="container-site about-overview__grid">
        <div class="about-overview__copy">
            <p class="eyebrow">Multidisciplinary Training</p>
            <h2 class="section-heading__title" id="dept-overview-title">Five Specialist Departments. One Integrated Pharmacy Foundation.</h2>
            <p class="about-overview__lead">The College features fully equipped labs that serve a range of fields, including Pharmacognosy, Pharmacology, Pharmacy Practice, Pharmaceutics including Pharmaceutical Bio-technology, and Pharmaceutical Chemistry including Pharmaceutical Analysis.</p>
            <p>Each department combines structured classroom instruction with supervised practical hours, enabling students to synthesize compounds, formulate dosage forms, evaluate drug safety, analyse active ingredients and counsel patients ethically.</p>
            <div class="about-overview__actions">
                <a class="text-link" href="{{ route('pages.show', 'infrastructure') }}">Explore Infrastructure</a>
                <a class="text-link" href="{{ route('pages.show', 'research') }}">Research &amp; Development</a>
            </div>
        </div>

        <aside class="rgu-glance-card" aria-label="Department highlights">
            <p class="eyebrow">Practical Focus</p>
            <h3>Hands-On Learning Across Disciplines</h3>
            <ul class="rgu-glance-list">
                <li>
                    <span class="rgu-glance-list__num">01</span>
                    <div>
                        <strong>Formulation &amp; Biotechnology</strong>
                        <p>Tablet compression, dosage design and sterile pharmaceutical techniques.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">02</span>
                    <div>
                        <strong>Analytical &amp; Medicinal Chemistry</strong>
                        <p>Spectroscopic testing, synthesis and quality assurance protocols.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">03</span>
                    <div>
                        <strong>Clinical &amp; Herbal Sciences</strong>
                        <p>Pharmacology screening, natural product evaluation and hospital practice.</p>
                    </div>
                </li>
            </ul>
        </aside>
    </div>
</section>

{{-- 2. Explore Our Five Departments — Horizontal Expandable Accordion (Matching RGU Career-Focused Programmes) --}}
<section class="section section--tint section--departments-showcase" id="five-departments" aria-labelledby="five-departments-title">
    <div class="container-site">
        <div class="section-bar section-bar--compact">
            <div>
                <p class="eyebrow">Core Specializations</p>
                <h2 class="section-heading__title" id="five-departments-title">Explore Our Five Departments</h2>
            </div>
            <div class="section-bar__aside">
                <p>Hover or tap any department strip to expand its laboratory focus and core B. Pharmacy subjects.</p>
                <button class="tool-pill tool-pill--tinted" type="button" data-admissions-open aria-haspopup="dialog" aria-controls="admissions-drawer">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z"></path></svg>
                    <span>Talk to admissions</span>
                </button>
            </div>
        </div>

        <div class="school-accordion school-accordion--five" data-school-accordion role="region" aria-label="Five pharmaceutical departments">
            @foreach ($departmentsList as $index => $dept)
                <article
                    class="school-pillar {{ $index === 0 ? 'is-active' : '' }}"
                    data-pillar
                    tabindex="0"
                    aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                >
                    <img class="school-pillar__bg" src="{{ $dept['image'] }}" alt="" loading="lazy">
                    <div class="school-pillar__scrim"></div>

                    <div class="school-pillar__top">
                        <span class="school-pillar__num">{{ $dept['num'] }}</span>
                        <a class="school-pillar__arrow" href="{{ route('pages.show', $dept['slug']) }}" aria-label="Explore {{ $dept['name'] }}">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"></path></svg>
                        </a>
                    </div>

                    <p class="school-pillar__vertical-title" aria-hidden="true">{{ $dept['short'] }}</p>

                    <div class="school-pillar__content">
                        <span class="school-pillar__badge">{{ $dept['badge'] }}</span>
                        <h3>{{ $dept['name'] }}</h3>
                        <p class="school-pillar__desc">{{ $dept['summary'] }}</p>

                        <ul class="school-pillar__programmes">
                            @foreach ($dept['items'] as $subItem)
                                <li>
                                    <span>{{ $subItem['name'] }}</span>
                                    <small>{{ $subItem['meta'] }}</small>
                                </li>
                            @endforeach
                        </ul>

                        <a class="button button--white school-pillar__cta" href="{{ route('pages.show', $dept['slug']) }}">
                            Learn More
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. Dark Ocean-Teal Laboratory Ecosystem Inset Panel --}}
<section class="section section--panel section--teal-dark" id="lab-ecosystem" aria-labelledby="lab-ecosystem-title">
    <div class="panel-inset">
        <div class="section-bar section-bar--light">
            <div>
                <p class="eyebrow eyebrow--light">Laboratory Ecosystem</p>
                <h2 class="section-heading__title section-heading__title--light" id="lab-ecosystem-title">Purpose-Built Pharmaceutical Laboratories</h2>
            </div>
            <div class="section-bar__aside section-bar__aside--light">
                <p>Every department is backed by PCI-compliant laboratories designed for formulation, chemical analysis, pharmacological screening and clinical pharmacy practice.</p>
            </div>
        </div>

        <div class="about-pillars__grid">
            <article class="about-pillar-card">
                <span class="about-pillar-card__num">01</span>
                <h3>Formulation &amp; Biotechnology Labs</h3>
                <p>Equipped for tablet compression, dosage form development, sterile preparation and pharmaceutical biotechnology practicals.</p>
            </article>
            <article class="about-pillar-card about-pillar-card--featured">
                <span class="about-pillar-card__num">02</span>
                <h3>Chemistry &amp; Analytical Instrumentation</h3>
                <p>Dedicated benches and analytical instruments supporting organic synthesis, drug assay and pharmaceutical quality testing.</p>
            </article>
            <article class="about-pillar-card">
                <span class="about-pillar-card__num">03</span>
                <h3>Pharmacology, Herbal &amp; Practice Labs</h3>
                <p>Hands-on spaces for pharmacognosy microscopy, experimental pharmacology and patient-centred pharmacy practice.</p>
            </article>
        </div>

        <div class="lab-ecosystem__actions">
            <a class="button button--white" href="{{ route('pages.show', 'infrastructure') }}">
                Explore Campus Infrastructure
            </a>
            <a class="button button--outline-light" href="{{ route('pages.show', 'academics') }}">
                Explore B. Pharmacy Academics
            </a>
        </div>
    </div>
</section>
