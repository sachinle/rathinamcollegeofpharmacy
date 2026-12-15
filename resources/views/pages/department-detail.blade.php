@php
    $allDepartments = [
        'pharmacognosy' => [
            'num' => '01',
            'title' => 'Pharmacognosy',
            'subtitle' => 'Natural Products & Herbal Sciences',
            'image' => asset('images/departments/pharmacognosy.jpg'),
            'lead' => 'Pharmacognosy deals with discovering, standardizing and formulating medicinal drugs from natural botanical sources by blending traditional knowledge with contemporary science.',
            'overview' => [
                'Pharmacognosy is a field of study that deals with extracting drugs from natural sources. It requires thorough knowledge of botany, chemistry, quality assurance and pharmacology of drugs.',
                'The formulation of herbal medicines involves a combination of traditional knowledge, contemporary science and modern technologies. The Department of Pharmacognosy teaches students through theoretical and hands-on methods across a wide spectrum of natural medicine topics.',
            ],
            'highlights' => [
                ['title' => 'Botanical & Crude Drug Labs', 'desc' => 'Microscopic and histological evaluation of medicinal plants and crude drugs.'],
                ['title' => 'Phytochemical Extraction', 'desc' => 'Isolation, volatile oil extraction and chromatographic characterization.'],
                ['title' => 'Herbal Standardization', 'desc' => 'Formulation and quality assessment of herbal medicines and cosmetics.'],
            ],
            'thrust_areas' => [
                'Standardization of herbal drugs',
                'Histological assessment of crude drugs',
                'Volatile oils extraction',
                'Isolation and characterization of plant compounds',
                'Chromatographic analysis of plant compounds',
                'Herbal cosmetics formulation and analysis',
                'Assessment of commercially-available herbal formulations',
            ],
        ],
        'pharmacology' => [
            'num' => '02',
            'title' => 'Pharmacology',
            'subtitle' => 'Drug Action, Preclinical & Clinical Safety',
            'image' => asset('images/departments/pharmacology.jpg'),
            'lead' => 'Pharmacology explores the pharmacokinetic, pharmacodynamic and toxicological profiles of medicines — training students across preclinical and clinical evaluation.',
            'overview' => [
                'Pharmacology is a field of study that deals with the pharmacokinetic, pharmacodynamic and toxicological profile of drugs. It requires an in-depth understanding of anatomy, physiology, chemistry and pharmacology of medications as well as the process of developing new drugs.',
                'Traditional literature, contemporary science and modern technologies are used to investigate the pharmacological action of herbal drugs and synthetic compounds. The Department of Pharmacology teaches students preclinical and clinical pharmacological concepts using both theoretical and hands-on methods, and is working towards establishing a full-fledged, well-spaced animal house as per CCSEA (Committee for Control and Supervision of Experiments on Animals) guidelines.',
            ],
            'highlights' => [
                ['title' => 'Preclinical & Clinical Study', 'desc' => 'Core understanding of anatomy, physiology, drug action and therapeutics.'],
                ['title' => 'Screening & Toxicology', 'desc' => 'In vitro and experimental pharmacological evaluation of active compounds.'],
                ['title' => 'CCSEA Standards', 'desc' => 'Structured compliance with ethical animal house and regulatory guidelines.'],
            ],
            'thrust_areas' => [
                'In vitro anti-inflammatory and anti-analgesic activities',
                'Pharmacological activities of anti-diabetic drugs',
                'Pharmacological activities of anti-cancer drugs',
                'Pharmacological activities of newly-synthesized compounds',
            ],
        ],
        'pharmaceutics' => [
            'num' => '03',
            'title' => 'Pharmaceutics',
            'subtitle' => 'Including Pharmaceutical Bio-technology',
            'image' => asset('images/departments/pharmaceutics.jpg'),
            'lead' => 'The foundation of the pharmacy curriculum — focused on drug formulation, dosage form production, nanotechnology, biopharmaceutics and pharmaceutical biotechnology.',
            'overview' => [
                'The foundation of the pharmacy curriculum is Pharmaceutics, which deals with the production, formulation and distribution of dosage forms and pharmaceutical products.',
                'It requires a clear understanding of biotechnology, physical chemistry, microbiology, drug regulatory affairs, biopharmaceutics, basic chemistry and analytical chemistry. The department also explores advanced drug delivery systems, nanotechnology-based delivery and pharmaceutical biotechnology.',
            ],
            'highlights' => [
                ['title' => 'Formulation & Industrial Lab', 'desc' => 'Hands-on training in solid, liquid and semi-solid dosage form production.'],
                ['title' => 'Biopharmaceutics & Kinetics', 'desc' => 'Studying drug absorption, bioavailability and release kinetics.'],
                ['title' => 'Novel Delivery & Biotech', 'desc' => 'Advanced nanotechnology carriers and pharmaceutical biotechnology.'],
            ],
            'thrust_areas' => [
                'Industrial Pharmacy',
                'Physical Pharmacy',
                'Biopharmaceutics & Pharmacokinetics',
                'Novel Drug Delivery Systems (NDDS)',
            ],
        ],
        'pharmacy-practice' => [
            'num' => '04',
            'title' => 'Pharmacy Practice',
            'subtitle' => 'Clinical Care, Hospital & Community Pharmacy',
            'image' => asset('images/departments/pharmacy-practice.jpg'),
            'lead' => 'Covering patient care, drug interactions and clinical pharmacy services with practical training oriented toward hospital and community pharmacies.',
            'overview' => [
                'Pharmacy Practice is the curriculum that covers patient care, drug interactions and pharmacy practice in depth, preparing pharmacists to work directly alongside healthcare teams and patients.',
                'The course includes practical training in hospital and community pharmacies and encourages effective administrative and clinical practices in the delivery of safe, ethical pharmaceutical care and services.',
            ],
            'highlights' => [
                ['title' => 'Hospital & Community Training', 'desc' => 'Real-world exposure to dispensing workflows and medication safety.'],
                ['title' => 'Pharmacovigilance & Trials', 'desc' => 'Monitoring adverse drug reactions and clinical trial standards.'],
                ['title' => 'Patient Counselling', 'desc' => 'Communication, therapeutic guidance and ethical patient-centred care.'],
            ],
            'thrust_areas' => [
                'Clinical Trials',
                'Pharmacovigilance',
                'Patient Counselling',
            ],
        ],
        'pharmaceutical-chemistry' => [
            'num' => '05',
            'title' => 'Pharmaceutical Chemistry',
            'subtitle' => 'Including Pharmaceutical Analysis',
            'image' => asset('images/departments/pharmaceutical-chemistry.jpg'),
            'lead' => 'Integrating analytical, inorganic, organic, medicinal and biochemistry to design, synthesize and test active pharmaceutical compounds.',
            'overview' => [
                'Pharmaceutical Chemistry is a core discipline that integrates analytical, inorganic, organic and biochemistry — requiring a thorough foundation in analytical, synthetic and basic chemistry.',
                'With recent advancements in medicinal chemistry and drug designing in the production of medications, students learn to synthesize and evaluate organic compounds as potential therapeutic agents while mastering pharmaceutical analysis and quality testing.',
            ],
            'highlights' => [
                ['title' => 'Drug Design & Synthesis', 'desc' => 'Organic and medicinal chemistry pathways for developing new drug molecules.'],
                ['title' => 'Pharmaceutical Analysis', 'desc' => 'Quantitative assay, titration and instrumental quality control testing.'],
                ['title' => 'Inorganic & Biochemistry', 'desc' => 'Foundational molecular and biochemical sciences for pharmacy practice.'],
            ],
            'thrust_areas' => [
                'Inorganic Chemistry',
                'Organic Chemistry',
                'Medicinal Chemistry',
                'Synthetic Chemistry',
                'Analytical Chemistry',
            ],
        ],
    ];

    $dept = $allDepartments[$page['slug']] ?? $allDepartments['pharmacognosy'];
    $otherDepts = collect($allDepartments)->except($page['slug']);
@endphp

{{-- Sticky Section Sub-Nav (Strictly on-page anchors) --}}
<nav class="section-nav" aria-label="{{ $dept['title'] }} page sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#overview">Overview</a>
        <a href="#thrust-areas">Thrust Areas</a>
        <a href="#other-departments">Other Departments</a>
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
                    <a href="{{ route('pages.show', 'departments') }}">Departments</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">{{ $page['title'] }}</span>
                </nav>
                <p class="eyebrow eyebrow--light">Department {{ $dept['num'] }} · {{ $dept['subtitle'] }}</p>
                <h1 id="page-title">{{ $dept['title'] }}</h1>
                <p class="page-hero__lead">{{ $dept['lead'] }}</p>
                <div class="page-hero__actions">
                    <button class="button button--white" type="button" data-admissions-open aria-haspopup="dialog" aria-controls="admissions-drawer">
                        Enquire Now
                    </button>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'departments') }}">All 5 Departments</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ $dept['image'] }}" alt="Department of {{ $dept['title'] }} laboratory" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats">
            <div>
                <strong>{{ str_pad((string) count($dept['thrust_areas']), 2, '0', STR_PAD_LEFT) }}</strong>
                <span>Core thrust areas</span>
            </div>
            <div>
                <strong>B. Pharm</strong>
                <span>Integrated degree discipline</span>
            </div>
            <div>
                <strong>PCI</strong>
                <span>Norms-compliant laboratory</span>
            </div>
            <div>
                <strong>Hands-On</strong>
                <span>Theory &amp; practical training</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. Department Overview & Lab Focus Split --}}
<section class="section" id="overview" aria-labelledby="dept-detail-overview">
    <div class="container-site about-overview__grid">
        <div class="about-overview__copy">
            <p class="eyebrow">Department Overview</p>
            <h2 class="section-heading__title" id="dept-detail-overview">{{ $dept['title'] }} at Rathinam College of Pharmacy</h2>
            @foreach ($dept['overview'] as $index => $paragraph)
                <p class="{{ $index === 0 ? 'about-overview__lead' : '' }}">{{ $paragraph }}</p>
            @endforeach
            <div class="about-overview__actions">
                <a class="text-link" href="{{ route('pages.show', 'academics') }}">Explore B. Pharmacy Curriculum</a>
                <a class="text-link" href="{{ route('pages.show', 'infrastructure') }}">View Laboratory Infrastructure</a>
            </div>
        </div>

        <aside class="rgu-glance-card" aria-label="{{ $dept['title'] }} highlights">
            <p class="eyebrow">Key Focus</p>
            <h3>What Students Master</h3>
            <ul class="rgu-glance-list">
                @foreach ($dept['highlights'] as $idx => $highlight)
                    <li>
                        <span class="rgu-glance-list__num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <strong>{{ $highlight['title'] }}</strong>
                            <p>{{ $highlight['desc'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </aside>
    </div>
</section>

{{-- 2. Thrust Areas Container (Soft Teal Tint Band — Matching RGU Course Cards) --}}
<section class="section section--tint" id="thrust-areas" aria-labelledby="thrust-areas-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Research &amp; Academic Focus</p>
                <h2 class="section-heading__title" id="thrust-areas-title">Thrust Areas in {{ $dept['title'] }}</h2>
            </div>
            <div class="section-bar__aside">
                <p>Key domains of practical experimentation, coursework and faculty-guided pharmaceutical study.</p>
            </div>
        </div>

        <div class="thrust-grid">
            @foreach ($dept['thrust_areas'] as $idx => $area)
                <article class="thrust-card">
                    <span class="thrust-card__num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>{{ $area }}</h3>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. Other Departments Navigation Strip (Matching RGU "Other Schools") --}}
<section class="section" id="other-departments" aria-labelledby="other-depts-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Continue Exploring</p>
                <h2 class="section-heading__title" id="other-depts-title">Other Departments at RPH</h2>
            </div>
            <a class="button button--outline" href="{{ route('pages.show', 'departments') }}">View All 5 Departments</a>
        </div>

        <div class="other-depts-grid">
            @foreach ($otherDepts as $slug => $other)
                <a class="other-dept-card" href="{{ route('pages.show', $slug) }}">
                    <span class="other-dept-card__num">{{ $other['num'] }}</span>
                    <h3>{{ $other['title'] }}</h3>
                    <p>{{ $other['subtitle'] }}</p>
                    <span class="other-dept-card__link">Explore</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
