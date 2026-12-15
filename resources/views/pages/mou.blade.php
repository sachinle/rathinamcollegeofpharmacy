{{-- Sticky Section Sub-Nav --}}
<nav class="section-nav" aria-label="MOU sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#hospital-mou">Hospital MOU</a>
        <a href="#industry-mou">Industry MOUs</a>
        <a href="#mou-outcomes">Placements &amp; Visits</a>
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
                    <span aria-current="page">MOU</span>
                </nav>
                <p class="eyebrow eyebrow--light">Clinical &amp; Industrial Collaborations</p>
                <h1 id="page-title">Memoranda of Understanding (MOU)</h1>
                <p class="page-hero__lead">Strategic hospital and pharmaceutical industry partnerships enabling clinical training, formulation exposure, internships, and placement pathways for B. Pharmacy students.</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="#industry-mou">View Industry MOUs</a>
                    <a class="button button--outline-light" href="#hospital-mou">Hospital MOU</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('images/pharmacy-careers.jpg') }}" alt="Pharmaceutical industry and clinical partnerships" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats" aria-label="MOU partnership summary">
            <div>
                <strong>8</strong>
                <span>Published MOU Documents</span>
            </div>
            <div>
                <strong>1</strong>
                <span>Hospital Clinical MOU</span>
            </div>
            <div>
                <strong>7</strong>
                <span>Pharmaceutical Industry MOUs</span>
            </div>
            <div>
                <strong>100%</strong>
                <span>Verified Official Agreements</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. Hospital & Industry MOUs --}}
<section class="section section--tint" id="hospital-mou" aria-labelledby="mou-documents-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Signed Agreements</p>
                <h2 class="section-heading__title" id="mou-documents-title">Hospital &amp; Pharmaceutical Industry MOUs</h2>
            </div>
            <div class="section-bar__aside">
                <p>Browse and download the official Memorandum of Understanding PDFs signed with our clinical hospital partner and leading pharmaceutical companies.</p>
            </div>
        </div>

        <div class="approval-grid">
            <article class="approval-card">
                <div class="approval-card__head">
                    <span class="approval-card__badge">01</span>
                    <div>
                        <p class="approval-card__eyebrow">Clinical Practice &amp; Patient Care</p>
                        <h3>Hospital MOU</h3>
                    </div>
                </div>
                <p class="approval-card__desc">Hospital training collaboration supporting clinical pharmacy practice, ward round exposure, pharmacovigilance, and patient counselling skills.</p>
                <ul class="approval-docs">
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2025/03/HOSPITAL-MOU.pdf" target="_blank" rel="noopener noreferrer">
                            <span>Hospital MOU Agreement</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                </ul>
            </article>

            <article class="approval-card" id="industry-mou">
                <div class="approval-card__head">
                    <span class="approval-card__badge">02</span>
                    <div>
                        <p class="approval-card__eyebrow">Formulation, QA &amp; Manufacturing</p>
                        <h3>Industry MOUs (7 Partners)</h3>
                    </div>
                </div>
                <p class="approval-card__desc">Active industrial tie-ups providing practical exposure to drug manufacturing, quality assurance, regulatory standards, internships, and recruitment.</p>
                <ul class="approval-docs">
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/MOU-AEON-FORMULATION.pdf" target="_blank" rel="noopener noreferrer">
                            <span>Aeon Formulation</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/MOU-ARIUS-FORMULATIVE.pdf" target="_blank" rel="noopener noreferrer">
                            <span>Arius Formulative</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/MOU-ETHI-DRUG-PVT-LTD.pdf" target="_blank" rel="noopener noreferrer">
                            <span>Ethi Drug Pvt Ltd</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2025/03/Industrial-tie-up_250326_162444.pdf" target="_blank" rel="noopener noreferrer">
                            <span>Freedom Ophthalmic</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/MOU-LINUX.pdf" target="_blank" rel="noopener noreferrer">
                            <span>Linux Laboratories</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/MOU-SPINOS.pdf" target="_blank" rel="noopener noreferrer">
                            <span>Spinos Life Science</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/Scitus-pharma.pdf" target="_blank" rel="noopener noreferrer">
                            <span>Scitus Pharma</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                </ul>
            </article>
        </div>
    </div>
</section>

{{-- 2. Placements & Industrial Visit Dark Inset Panel --}}
<section class="section section--panel section--teal-dark" id="mou-outcomes" aria-labelledby="mou-outcomes-title">
    <div class="panel-inset">
        <div class="university-banner">
            <div>
                <p class="eyebrow eyebrow--light">Industry Readiness</p>
                <h2 class="section-heading__title section-heading__title--light" id="mou-outcomes-title">Explore Placements &amp; Industrial Visits</h2>
                <p class="university-banner__text">See how our industry partnerships translate into campus placement drives, plant visits, and hands-on pharmaceutical training.</p>
            </div>
            <div class="university-banner__actions">
                <a class="button button--white" href="{{ route('pages.show', 'placements') }}">View Placements</a>
                <a class="button button--outline-light" href="{{ route('pages.show', 'industrial-visit') }}">Industrial Visits</a>
            </div>
        </div>
    </div>
</section>
