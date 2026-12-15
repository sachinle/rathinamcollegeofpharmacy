@php
    $objectives = [
        [
            'num' => '01',
            'title' => 'Mentoring Academic & Research Standards',
            'desc' => 'To mentor faculty members and students to continuously strengthen academic rigour and research excellence.',
        ],
        [
            'num' => '02',
            'title' => 'Conferences, Workshops & FDPs',
            'desc' => 'Encouraging faculty and students to conduct and attend conferences, STTPs, workshops, seminars and Faculty Development Programmes.',
        ],
        [
            'num' => '03',
            'title' => 'Publications & Patent Filings',
            'desc' => 'Guiding faculty and students to contribute peer-reviewed research publications, books, chapters and pharmaceutical patents.',
        ],
        [
            'num' => '04',
            'title' => 'Identifying Young Researchers',
            'desc' => 'Discovering and nurturing promising researchers across the student community from early B. Pharmacy semesters.',
        ],
        [
            'num' => '05',
            'title' => 'Training & Certification Courses',
            'desc' => 'Organizing hands-on workshops, technical seminars, laboratory training sessions and NPTEL/SWAYAM certification courses.',
        ],
        [
            'num' => '06',
            'title' => 'Future-Ready Technology Awareness',
            'desc' => 'Educating students on rapid technological developments, analytical innovation and emerging pharmaceutical career prospects.',
        ],
        [
            'num' => '07',
            'title' => 'Sponsored Grants & Funding',
            'desc' => 'Supporting faculty and students to prepare research proposals for government and non-government funding agencies.',
        ],
    ];

    $researchPortals = [
        ['slug' => 'publications', 'label' => 'Publications', 'tag' => 'Journals, Books & Chapters'],
        ['slug' => 'grants', 'label' => 'Grants', 'tag' => 'Funded Projects & Seminars'],
        ['slug' => 'patents', 'label' => 'Patents', 'tag' => 'Pharmaceutical IP Filings'],
        ['slug' => 'seminar-conference-workshop-conducted', 'label' => 'Seminars & Workshops', 'tag' => '48+ Campus Events Conducted'],
        ['slug' => 'achievements', 'label' => 'Awards & Achievements', 'tag' => 'Competition Prizes & Wins'],
        ['slug' => 'university-toppers', 'label' => 'University Toppers', 'tag' => 'Semester Merit Distinctions'],
        ['slug' => 'certificate-course-faculty', 'label' => 'Faculty Certificate Courses', 'tag' => 'NPTEL · NCVET · Skill India'],
        ['slug' => 'certificate-course-student', 'label' => 'Student Certificate Courses', 'tag' => 'NPTEL · SWAYAM Certifications'],
        ['slug' => 'resource-persons', 'label' => 'Resource Persons', 'tag' => 'Invited Guest Lectures'],
        ['slug' => 'fdp', 'label' => 'Faculty Development (FDP)', 'tag' => '30+ Completed FDPs'],
        ['slug' => 'industrial-visit', 'label' => 'Industrial Visits', 'tag' => 'Pharma Industry Exposure'],
    ];
@endphp

{{-- Sticky Section Sub-Nav (Strictly on-page anchors) --}}
<nav class="section-nav" aria-label="Research page sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#overview">R&amp;D Committee</a>
        <a href="#objectives">Objectives</a>
        <a href="#research-portals">Research Portals</a>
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
                <p class="eyebrow eyebrow--light">R&amp;D Committee · Innovation &amp; Discovery</p>
                <h1 id="page-title">Research &amp; Development</h1>
                <p class="page-hero__lead">A dedicated Research &amp; Development Centre monitoring and mentoring sponsored research projects, publications, patents, workshops and student innovation across every department.</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="#research-portals">Explore Research Portals</a>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'publications') }}">View Publications</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('media/6967ff679a-shot-unrecognisable-scientist-analysing-samples-lab-created-with-generative-ai_762026-41716.jpg') }}" alt="Pharmaceutical research laboratory analysis at Rathinam College of Pharmacy" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats">
            <div>
                <strong>13+</strong>
                <span>Journals, books &amp; chapters</span>
            </div>
            <div>
                <strong>08</strong>
                <span>Patents &amp; funded grants</span>
            </div>
            <div>
                <strong>70+</strong>
                <span>Seminars &amp; workshops</span>
            </div>
            <div>
                <strong>30+</strong>
                <span>Faculty development programmes</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. R&D Committee & Three-Tier Framework Split --}}
<section class="section" id="overview" aria-labelledby="rd-overview-title">
    <div class="container-site about-overview__grid">
        <div class="about-overview__copy">
            <p class="eyebrow">R&amp;D Committee</p>
            <h2 class="section-heading__title" id="rd-overview-title">Structured Framework for Pharmaceutical Research &amp; Consultancy</h2>
            <p class="about-overview__lead">A dedicated Research and Development (R&amp;D) Centre has been established at Rathinam College of Pharmacy to monitor and implement research initiatives as a top priority.</p>
            <p>The Executive Committee, Academic Research Committee and Student Research Committee make up the overall R&amp;D framework. Working closely with academic staff and students, the committee mentors research projects and supports applications for sponsored research funding, consulting services and R&amp;D initiatives with institutional assistance.</p>
            <p>Departmental R&amp;D coordinators work directly with faculty and B. Pharmacy students across all five disciplines to translate classroom inquiry into publications, patents and impactful healthcare solutions.</p>
            <div class="about-overview__actions">
                <a class="text-link" href="{{ route('pages.show', 'patents') }}">View Patents</a>
                <a class="text-link" href="{{ route('pages.show', 'grants') }}">View Grants</a>
            </div>
        </div>

        <aside class="rgu-glance-card" aria-label="R&D committee structure">
            <p class="eyebrow">Governance Structure</p>
            <h3>Three-Tier R&amp;D Framework</h3>
            <ul class="rgu-glance-list">
                <li>
                    <span class="rgu-glance-list__num">01</span>
                    <div>
                        <strong>Executive Committee</strong>
                        <p>Strategic oversight, funding policies and institutional R&amp;D support.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">02</span>
                    <div>
                        <strong>Academic Research Committee</strong>
                        <p>Departmental coordinators guiding publications, grants and patents.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">03</span>
                    <div>
                        <strong>Student Research Committee</strong>
                        <p>Mentoring student researchers, workshops and certificate programmes.</p>
                    </div>
                </li>
            </ul>
        </aside>
    </div>
</section>

{{-- 2. R&D Committee Objectives (Soft Teal Tint Band) --}}
<section class="section section--tint" id="objectives" aria-labelledby="rd-objectives-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Key Mandate</p>
                <h2 class="section-heading__title" id="rd-objectives-title">Objectives of the R&amp;D Committee</h2>
            </div>
            <div class="section-bar__aside">
                <p>Seven core initiatives fostering inquiry, publications, technical training and external research funding.</p>
            </div>
        </div>

        <div class="study-areas-grid">
            @foreach ($objectives as $obj)
                <article class="study-area-card">
                    <span class="study-area-card__num">{{ $obj['num'] }}</span>
                    <h3>{{ $obj['title'] }}</h3>
                    <p>{{ $obj['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. All Research & Innovation Portals (Dark Ocean-Teal Inset Panel) --}}
<section class="section section--panel section--teal-dark" id="research-portals" aria-labelledby="research-portals-title">
    <div class="panel-inset">
        <div class="section-bar section-bar--light">
            <div>
                <p class="eyebrow eyebrow--light">Explore Records</p>
                <h2 class="section-heading__title section-heading__title--light" id="research-portals-title">Research, Innovation &amp; Achievement Portals</h2>
            </div>
            <div class="section-bar__aside section-bar__aside--light">
                <p>Browse verified records, certificates, university toppers, patents, publications and academic events.</p>
            </div>
        </div>

        <div class="research-portal-grid">
            @foreach ($researchPortals as $idx => $portal)
                <a class="research-portal-card" href="{{ route('pages.show', $portal['slug']) }}">
                    <div class="research-portal-card__top">
                        <span class="research-portal-card__num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="research-portal-card__arrow" aria-hidden="true">↗</span>
                    </div>
                    <h3>{{ $portal['label'] }}</h3>
                    <p>{{ $portal['tag'] }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
