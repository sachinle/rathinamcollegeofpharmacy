{{-- Sticky Section Sub-Nav --}}
<nav class="section-nav" aria-label="Affiliation and Approval sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#overview">Overview</a>
        <a href="#statutory-orders">Statutory Orders</a>
        <a href="#inspection-records">SIF &amp; Govt. Order</a>
        <a href="#university-portal">University Portal</a>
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
                    <a href="{{ route('pages.show', 'about-us') }}">About</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">{{ $page['title'] }}</span>
                </nav>
                <p class="eyebrow eyebrow--light">Statutory Recognition &amp; Compliance</p>
                <h1 id="page-title">{{ $page['title'] }}</h1>
                <p class="page-hero__lead">Rathinam College of Pharmacy is affiliated with The Tamil Nadu Dr. M.G.R. Medical University, Chennai, approved by the Government of Tamil Nadu and recognised by the Pharmacy Council of India (PCI), New Delhi.</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="#statutory-orders">View Approval Orders</a>
                    <a class="button button--outline-light" href="https://www.tnmgrmu.ac.in" target="_blank" rel="noopener noreferrer">University Portal</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('images/campus-building.jpg') }}" alt="Rathinam College of Pharmacy campus in Coimbatore" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats">
            <div>
                <strong>PCI</strong>
                <span>Recognised by Pharmacy Council of India</span>
            </div>
            <div>
                <strong>TNMGRMU</strong>
                <span>Affiliated Medical University</span>
            </div>
            <div>
                <strong>Govt. of TN</strong>
                <span>Health &amp; Family Welfare Approved</span>
            </div>
            <div>
                <strong>2023–2027</strong>
                <span>Continuous yearly approval orders</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. Overview & Recognition Split Container --}}
<section class="section" id="overview" aria-labelledby="affiliation-overview-title">
    <div class="container-site about-overview__grid">
        <div class="about-overview__copy">
            <p class="eyebrow">Institutional Recognition</p>
            <h2 class="section-heading__title" id="affiliation-overview-title">Recognised Standards in Pharmaceutical Education</h2>
            <p class="about-overview__lead">Rathinam College of Pharmacy operates in full compliance with national and state statutory bodies governing pharmacy education in India.</p>
            <p>From inception in the 2023–2024 academic year through 2026–2027, the institution maintains annual approval orders from the Pharmacy Council of India (PCI), Provisional and Continuation of Provisional Affiliation orders from The Tamil Nadu Dr. M.G.R. Medical University, Standard Inspection Forms (SIF), and the Government Order from the Health &amp; Family Welfare Department, Government of Tamil Nadu.</p>
            <div class="about-overview__actions">
                <a class="text-link" href="{{ route('pages.show', 'academics') }}">Explore B. Pharmacy Curriculum</a>
                <a class="text-link" href="{{ route('pages.show', 'faculty-details') }}">View Faculty Directory</a>
            </div>
        </div>

        <aside class="rgu-glance-card" aria-label="Statutory authorities summary">
            <p class="eyebrow">Governing Bodies</p>
            <h3>Verified Recognitions</h3>
            <ul class="rgu-glance-list">
                <li>
                    <span class="rgu-glance-list__num">01</span>
                    <div>
                        <strong>Pharmacy Council of India (PCI)</strong>
                        <p>National statutory approval for the B. Pharmacy programme (New Delhi).</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">02</span>
                    <div>
                        <strong>The Tamil Nadu Dr. M.G.R. Medical University</strong>
                        <p>State medical university affiliation for curriculum, exams and degree conferral.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">03</span>
                    <div>
                        <strong>Health &amp; Family Welfare Department</strong>
                        <p>Government of Tamil Nadu official sanction and institutional approval.</p>
                    </div>
                </li>
            </ul>
        </aside>
    </div>
</section>

{{-- 2. PCI & University Affiliation Orders Container (Soft Teal Tint Band) --}}
<section class="section section--tint" id="statutory-orders" aria-labelledby="statutory-orders-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Official Documents</p>
                <h2 class="section-heading__title" id="statutory-orders-title">PCI &amp; University Affiliation Orders</h2>
            </div>
            <div class="section-bar__aside">
                <p>Access official year-wise PDF approval orders and continuation of provisional affiliation documents.</p>
            </div>
        </div>

        <div class="approval-grid">
            <article class="approval-card">
                <div class="approval-card__head">
                    <span class="approval-card__badge">01</span>
                    <div>
                        <p class="approval-card__eyebrow">Statutory Council · New Delhi</p>
                        <h3>Pharmacy Council of India (PCI)</h3>
                    </div>
                </div>
                <p class="approval-card__desc">Annual PCI approval orders confirming institutional recognition and approved B. Pharmacy intake.</p>
                <ul class="approval-docs">
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/07/PCI-2026-2027-approval-order.pdf" target="_blank" rel="noopener noreferrer">
                            <span><strong>PCI Approval Order</strong><small>Academic Year 2026 – 2027</small></span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/PCI-25-26.pdf" target="_blank" rel="noopener noreferrer">
                            <span><strong>PCI Approval Order</strong><small>Academic Year 2025 – 2026</small></span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2025/03/PCI-approval-Order-24-25.pdf" target="_blank" rel="noopener noreferrer">
                            <span><strong>PCI Approval Order</strong><small>Academic Year 2024 – 2025</small></span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2024/02/PCI-Approval-RPh.pdf" target="_blank" rel="noopener noreferrer">
                            <span><strong>PCI Approval Order</strong><small>Academic Year 2023 – 2024</small></span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                </ul>
            </article>

            <article class="approval-card">
                <div class="approval-card__head">
                    <span class="approval-card__badge">02</span>
                    <div>
                        <p class="approval-card__eyebrow">Affiliating State University · Chennai</p>
                        <h3>The Tamil Nadu Dr. M.G.R. Medical University</h3>
                    </div>
                </div>
                <p class="approval-card__desc">Provisional Affiliation (PA) and Continuation of Provisional Affiliation (CPA) orders issued by the university.</p>
                <ul class="approval-docs">
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/University-PA-2025-2026.pdf" target="_blank" rel="noopener noreferrer">
                            <span><strong>University Affiliation (CPA)</strong><small>Academic Year 2025 – 2026</small></span>
                            <span class="approval-docs__pill">View CPA</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/CPA.pdf" target="_blank" rel="noopener noreferrer">
                            <span><strong>University Affiliation (CPA)</strong><small>Academic Year 2024 – 2025</small></span>
                            <span class="approval-docs__pill">View CPA</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2024/02/University-PA-RPh.pdf" target="_blank" rel="noopener noreferrer">
                            <span><strong>University Affiliation (PA)</strong><small>Academic Year 2023 – 2024</small></span>
                            <span class="approval-docs__pill">View PA</span>
                        </a>
                    </li>
                </ul>
            </article>
        </div>
    </div>
</section>

{{-- 3. PCI-SIF & Government Order Container (White Band) --}}
<section class="section" id="inspection-records" aria-labelledby="inspection-records-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Inspection &amp; State Sanction</p>
                <h2 class="section-heading__title" id="inspection-records-title">Standard Inspection Forms (SIF) &amp; Government Order</h2>
            </div>
            <div class="section-bar__aside">
                <p>Publicly disclosed PCI Standard Inspection Forms and Tamil Nadu Government sanction records.</p>
            </div>
        </div>

        <div class="approval-grid">
            <article class="approval-card approval-card--surface">
                <div class="approval-card__head">
                    <span class="approval-card__badge">03</span>
                    <div>
                        <p class="approval-card__eyebrow">Annual Disclosure</p>
                        <h3>PCI – Standard Inspection Form (SIF)</h3>
                    </div>
                </div>
                <p class="approval-card__desc">Standard Inspection Form submissions detailing faculty, laboratories, infrastructure and academic compliance.</p>
                <ul class="approval-docs">
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/SIF-26-27.pdf" target="_blank" rel="noopener noreferrer">
                            <span><strong>PCI-SIF Submission</strong><small>Academic Year 2026 – 2027</small></span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2025/03/Standard-Inspection-Form_Dr-bala-1.pdf" target="_blank" rel="noopener noreferrer">
                            <span><strong>PCI-SIF Submission</strong><small>Academic Year 2025 – 2026</small></span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2024/02/PCI_SIF_RPh.pdf" target="_blank" rel="noopener noreferrer">
                            <span><strong>PCI-SIF Submission</strong><small>Academic Year 2024 – 2025</small></span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                </ul>
            </article>

            <article class="approval-card approval-card--surface">
                <div class="approval-card__head">
                    <span class="approval-card__badge">04</span>
                    <div>
                        <p class="approval-card__eyebrow">Government of Tamil Nadu</p>
                        <h3>Health &amp; Family Welfare Department</h3>
                    </div>
                </div>
                <p class="approval-card__desc">Official Government Order (G.O.) issued by the Health &amp; Family Welfare Department approving the establishment of Rathinam College of Pharmacy.</p>
                <ul class="approval-docs">
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2024/02/GO_RPh.pdf" target="_blank" rel="noopener noreferrer">
                            <span><strong>Government Order (G.O.)</strong><small>Health &amp; Family Welfare Department, TN</small></span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                </ul>
            </article>
        </div>
    </div>
</section>

{{-- 4. University Link Dark Inset Panel --}}
<section class="section section--panel section--teal-dark" id="university-portal" aria-labelledby="university-portal-title">
    <div class="panel-inset">
        <div class="university-banner">
            <div>
                <p class="eyebrow eyebrow--light">Official Affiliating University</p>
                <h2 class="section-heading__title section-heading__title--light" id="university-portal-title">The Tamil Nadu Dr. M.G.R. Medical University</h2>
                <p class="university-banner__text">Visit the official university portal for B. Pharmacy syllabus regulations, examination circulars, academic calendars and institutional notifications.</p>
            </div>
            <div class="university-banner__actions">
                <a class="button button--white" href="https://www.tnmgrmu.ac.in" target="_blank" rel="noopener noreferrer">
                    Visit tnmgrmu.ac.in
                </a>
                <a class="button button--outline-light" href="{{ route('pages.show', 'contact-us') }}">
                    Contact Admissions
                </a>
            </div>
        </div>
    </div>
</section>
