@php
    $studyAreas = [
        [
            'num' => '01',
            'title' => 'Drug Synthesis & Medicinal Chemistry',
            'desc' => 'Design, synthesis and structural study of organic, inorganic and therapeutic pharmaceutical compounds.',
        ],
        [
            'num' => '02',
            'title' => 'Dosage Form & Formulation',
            'desc' => 'Manufacturing tablets, capsules, liquid and novel drug delivery systems with pharmaceutical biotechnology.',
        ],
        [
            'num' => '03',
            'title' => 'Chemical & Instrumental Analysis',
            'desc' => 'Quality assurance, quantitative drug testing and modern spectroscopic analytical methodologies.',
        ],
        [
            'num' => '04',
            'title' => 'Preclinical & Clinical Pharmacology',
            'desc' => 'Understanding pharmacokinetics, pharmacodynamics, toxicology and therapeutic effects in the human body.',
        ],
        [
            'num' => '05',
            'title' => 'Herbal Medicines & Pharmacognosy',
            'desc' => 'Botanical drug sources, phytochemical extraction, herbal standardization and natural formulations.',
        ],
        [
            'num' => '06',
            'title' => 'Regulatory Affairs, Patents & Care',
            'desc' => 'Drug patents, regulatory compliance, hospital pharmacy practice, ethics and patient counselling.',
        ],
    ];

    $careerProspects = [
        'Drug Controllers',
        'Drug Inspectors',
        'Drug Regulatory Affairs',
        'Formulation and Development',
        'Hospital Pharmacists',
        'Manufacturing and Production',
        'Quality Control and Assurance',
        'Research & Development',
        'Tutor / Lecturer for D. Pharm Students',
        'Sales Manager, Medical Representative & Marketing Manager',
    ];
@endphp

{{-- Sticky Section Sub-Nav (Strictly on-page anchors) --}}
<nav class="section-nav" aria-label="Academics page sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#overview">Overview</a>
        <a href="#programme-details">What You’ll Learn</a>
        <a href="#careers">Career Prospects</a>
        <a href="#departments-link">Departments</a>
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
                    <span aria-current="page">{{ $page['title'] }}</span>
                </nav>
                <p class="eyebrow eyebrow--light">Courses Offered · Undergraduate Programme</p>
                <h1 id="page-title">Bachelor of Pharmacy (B. Pharmacy)</h1>
                <p class="page-hero__lead">An undergraduate degree in pharmaceutical sciences complying with the B. Pharmacy Regulations, 2014 of the Pharmacy Council of India (PCI), affiliated with The Tamil Nadu Dr. M.G.R. Medical University.</p>
                <div class="page-hero__actions">
                    <button class="button button--white" type="button" data-admissions-open aria-haspopup="dialog" aria-controls="admissions-drawer">
                        Enquire Now
                    </button>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'departments') }}">Explore 5 Departments</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('images/pharmacy-course.jpg') }}" alt="Bachelor of Pharmacy programme at Rathinam College of Pharmacy" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats">
            <div>
                <strong>4 Years</strong>
                <span>Semester pattern degree</span>
            </div>
            <div>
                <strong>Full Time</strong>
                <span>On-campus study mode</span>
            </div>
            <div>
                <strong>60 Seats</strong>
                <span>Approved annual intake</span>
            </div>
            <div>
                <strong>PCI 2014</strong>
                <span>Regulations compliant</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. About the Course & Programme Snapshot Container --}}
<section class="section" id="overview" aria-labelledby="academics-overview-title">
    <div class="container-site about-overview__grid">
        <div class="about-overview__copy">
            <p class="eyebrow">About the Course</p>
            <h2 class="section-heading__title" id="academics-overview-title">Building Strong Foundations in Pharmaceutical Sciences</h2>
            <p class="about-overview__lead">Bachelor of Pharmacy (B. Pharm.) is an undergraduate degree course in the field of pharmacy education preparing graduates for dynamic careers across healthcare and industry.</p>
            <p>B. Pharm deals with a comprehensive spectrum of disciplines including drug synthesis, dosage formulation, chemical, instrumental and preclinical analysis, testing novel pharmaceuticals, obtaining drug patents, and pharmaceutical marketing. One of the fascinating branches of pharmacy education is also the study of herbal medicines.</p>
            <p>Students learn about the diverse sources of medications, associated formulations, dosages, and their therapeutic effects on the body. Rathinam College of Pharmacy complies with the B. Pharmacy Regulations, 2014 released by the Pharmacy Council of India (PCI) with Central Government approval.</p>
            <div class="about-overview__actions">
                <a class="text-link" href="{{ route('pages.show', 'departments') }}">Explore Five Departments</a>
                <a class="text-link" href="{{ route('pages.show', 'affiliation') }}">View PCI &amp; University Approvals</a>
            </div>
        </div>

        <aside class="rgu-glance-card" aria-label="B. Pharmacy programme facts">
            <p class="eyebrow">Programme Facts</p>
            <h3>B. Pharmacy at a Glance</h3>
            <ul class="rgu-glance-list">
                <li>
                    <span class="rgu-glance-list__num">01</span>
                    <div>
                        <strong>Duration</strong>
                        <p>Four-year degree programme following the semester pattern.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">02</span>
                    <div>
                        <strong>Study Mode</strong>
                        <p>Full-time classroom, laboratory and practical training.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">03</span>
                    <div>
                        <strong>Approved Intake</strong>
                        <p>60 seats per academic year as approved by statutory bodies.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">04</span>
                    <div>
                        <strong>Regulatory Standard</strong>
                        <p>PCI B. Pharmacy Regulations 2014 · Dr. M.G.R. Medical University.</p>
                    </div>
                </li>
            </ul>
        </aside>
    </div>
</section>

{{-- 2. What You'll Learn — Core Academic Pillars Container (Soft Teal Tint Band) --}}
<section class="section section--tint" id="programme-details" aria-labelledby="study-areas-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">What You’ll Learn</p>
                <h2 class="section-heading__title" id="study-areas-title">Core Areas of B. Pharmacy Study</h2>
            </div>
            <div class="section-bar__aside">
                <p>Eight semesters integrating pharmaceutical theory, analytical instruments, formulation labs and clinical ethics.</p>
            </div>
        </div>

        <div class="study-areas-grid">
            @foreach ($studyAreas as $area)
                <article class="study-area-card">
                    <span class="study-area-card__num">{{ $area['num'] }}</span>
                    <h3>{{ $area['title'] }}</h3>
                    <p>{{ $area['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. Career Prospects (Dark Ocean-Teal Inset Panel) --}}
<section class="section section--panel section--teal-dark" id="careers" aria-labelledby="career-prospects-title">
    <div class="panel-inset">
        <div class="section-bar section-bar--light">
            <div>
                <p class="eyebrow eyebrow--light">Career Prospects</p>
                <h2 class="section-heading__title section-heading__title--light" id="career-prospects-title">Diverse Pathways Across Healthcare &amp; Industry</h2>
            </div>
            <div class="section-bar__aside section-bar__aside--light">
                <p>Pharmacy is one of the most versatile and sought-after degrees in the healthcare sector, opening doors across government, hospital, industrial and research roles.</p>
            </div>
        </div>

        <div class="career-prospects-grid">
            @foreach ($careerProspects as $index => $career)
                <div class="career-prospect-item">
                    <span>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <strong>{{ $career }}</strong>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. Departments Directory Bridge Container --}}
<section class="section" id="departments-link" aria-labelledby="academics-depts-title">
    <div class="container-site">
        <div class="dept-bridge-card">
            <div class="dept-bridge-card__copy">
                <p class="eyebrow">Specialist Departments</p>
                <h2 class="section-heading__title" id="academics-depts-title">Five Core Departments Powering B. Pharmacy</h2>
                <p>Explore Pharmacognosy, Pharmacology, Pharmaceutics, Pharmacy Practice and Pharmaceutical Chemistry through our interactive five-department showcase.</p>
                <div class="dept-bridge-card__actions">
                    <a class="button button--primary" href="{{ route('pages.show', 'departments') }}">
                        Explore All 5 Departments
                    </a>
                    <a class="button button--outline" href="{{ route('pages.show', 'placements') }}">
                        Placement Information
                    </a>
                </div>
            </div>
            <div class="dept-bridge-card__media">
                <img src="{{ asset('media/7b5dae47a3-woman-pharmacy-with-green-shirt-white-lab-coat-stands-front-shelves-pharmacy_25996-7015.jpg') }}" alt="Pharmacy professional standing in front of medicine shelves" loading="lazy">
            </div>
        </div>
    </div>
</section>
