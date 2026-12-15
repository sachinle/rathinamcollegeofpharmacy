{{-- Sticky Section Sub-Nav --}}
<nav class="section-nav" aria-label="Accreditation sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#iic">IIC</a>
        <a href="#nirf">NIRF</a>
        <a href="#naac">NAAC</a>
        <a href="#approvals-bridge">Statutory Approvals</a>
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
                    <span aria-current="page">Accreditation</span>
                </nav>
                <p class="eyebrow eyebrow--light">Quality Assurance &amp; Innovation</p>
                <h1 id="page-title">Accreditation &amp; Institutional Quality</h1>
                <p class="page-hero__lead">Rathinam College of Pharmacy upholds transparent statutory compliance, Ministry of Education IIC innovation benchmarks, and continuous readiness for NIRF and NAAC accreditation frameworks.</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="#iic">View IIC Documents</a>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'affiliation') }}">PCI &amp; University Approvals</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('images/campus-building.jpg') }}" alt="Rathinam College of Pharmacy campus building" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats" aria-label="Accreditation highlights">
            <div>
                <strong>IIC 7.0</strong>
                <span>Institution's Innovation Council</span>
            </div>
            <div>
                <strong>PCI</strong>
                <span>Statutory Approved College</span>
            </div>
            <div>
                <strong>NIRF</strong>
                <span>National Ranking Readiness</span>
            </div>
            <div>
                <strong>NAAC</strong>
                <span>Quality Benchmark Alignment</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. Institution's Innovation Council (IIC) --}}
<section class="section section--tint" id="iic" aria-labelledby="iic-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Ministry of Education Initiative</p>
                <h2 class="section-heading__title" id="iic-title">Institution's Innovation Council (IIC)</h2>
            </div>
            <div class="section-bar__aside">
                <p>Official IIC establishment certificate and annual IIC 7.0 activity report documenting student innovation, entrepreneurship workshops, and pharmaceutical ideation initiatives.</p>
            </div>
        </div>

        <div class="approval-grid">
            <article class="approval-card">
                <div class="approval-card__head">
                    <span class="approval-card__badge">01</span>
                    <div>
                        <p class="approval-card__eyebrow">Official IIC Records</p>
                        <h3>IIC Certificates &amp; Reports</h3>
                    </div>
                </div>
                <p class="approval-card__desc">Verified PDF disclosures issued for the Rathinam College of Pharmacy Institution's Innovation Council.</p>
                <ul class="approval-docs">
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/IIC-EstablismentCertificate.pdf" target="_blank" rel="noopener noreferrer">
                            <span>IIC Establishment Certificate</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/IIC-7.0-Report.pdf" target="_blank" rel="noopener noreferrer">
                            <span>IIC 7.0 Annual Report</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                </ul>
            </article>

            <article class="approval-card">
                <div class="approval-card__head">
                    <span class="approval-card__badge">02</span>
                    <div>
                        <p class="approval-card__eyebrow">Innovation Ecosystem</p>
                        <h3>Focus Areas Under IIC</h3>
                    </div>
                </div>
                <p class="approval-card__desc">Fostering a culture of design thinking, patent filing, startup mentorship, and healthcare prototyping across all semesters of B. Pharmacy.</p>
                <ul class="approval-docs">
                    <li>
                        <a href="{{ route('pages.show', 'patents') }}">
                            <span>Published Patents &amp; IP Filings</span>
                            <span class="approval-docs__pill">Explore</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pages.show', 'grants') }}">
                            <span>Consultancy &amp; Funded Grants</span>
                            <span class="approval-docs__pill">Explore</span>
                        </a>
                    </li>
                </ul>
            </article>
        </div>
    </div>
</section>

{{-- 2. NIRF & NAAC Quality Readiness --}}
<section class="section" id="nirf" aria-labelledby="nirf-naac-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">National Quality Frameworks</p>
                <h2 class="section-heading__title" id="nirf-naac-title">NIRF &amp; NAAC Disclosures</h2>
            </div>
            <div class="section-bar__aside">
                <p>Established in 2023, Rathinam College of Pharmacy maintains structured academic, research, and outcome documentation aligned with NIRF and NAAC eligibility timelines.</p>
            </div>
        </div>

        <div class="approval-grid">
            <article class="approval-card approval-card--surface">
                <div class="approval-card__head">
                    <span class="approval-card__badge">NIRF</span>
                    <div>
                        <p class="approval-card__eyebrow">National Institutional Ranking Framework</p>
                        <h3>NIRF Data &amp; Submission Portal</h3>
                    </div>
                </div>
                <p class="approval-card__desc">NIRF institutional data disclosures will be published here upon completion of the first graduating B. Pharmacy cohort and ranking cycle submission.</p>
            </article>

            <article class="approval-card approval-card--surface" id="naac">
                <div class="approval-card__head">
                    <span class="approval-card__badge">NAAC</span>
                    <div>
                        <p class="approval-card__eyebrow">National Assessment &amp; Accreditation Council</p>
                        <h3>NAAC Quality Readiness</h3>
                    </div>
                </div>
                <p class="approval-card__desc">Internal Quality Assurance documentation, curriculum feedback, faculty publications, and student progression records are systematically maintained for upcoming NAAC accreditation eligibility.</p>
            </article>
        </div>
    </div>
</section>

{{-- 3. Statutory Affiliation Dark Inset Panel --}}
<section class="section section--panel section--teal-dark" id="approvals-bridge" aria-labelledby="approvals-bridge-title">
    <div class="panel-inset">
        <div class="university-banner">
            <div>
                <p class="eyebrow eyebrow--light">Statutory Compliance</p>
                <h2 class="section-heading__title section-heading__title--light" id="approvals-bridge-title">PCI Approval Orders, SIF &amp; TNMGRMU Affiliation</h2>
                <p class="university-banner__text">View all official Pharmacy Council of India approvals, Standard Inspection Forms (SIF), Tamil Nadu Government Orders, and Dr. M.G.R. Medical University CPA/PA documents.</p>
            </div>
            <div class="university-banner__actions">
                <a class="button button--white" href="{{ route('pages.show', 'affiliation') }}">Affiliation &amp; Approval</a>
                <a class="button button--outline-light" href="{{ route('pages.show', 'research') }}">Research &amp; Development</a>
            </div>
        </div>
    </div>
</section>
