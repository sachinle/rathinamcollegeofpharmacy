{{-- Sticky Section Sub-Nav --}}
<nav class="section-nav" aria-label="Results sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#university-portal">University Portal</a>
        <a href="#result-galley">Result Galley PDFs</a>
        <a href="#toppers-link">College Toppers</a>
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
                    <span aria-current="page">Results</span>
                </nav>
                <p class="eyebrow eyebrow--light">Examinations &amp; Academic Performance</p>
                <h1 id="page-title">University Results &amp; Result Galley</h1>
                <p class="page-hero__lead">Access The Tamil Nadu Dr. M.G.R. Medical University online examination results portal, semester-wise official result galleys, and Rathinam College of Pharmacy university toppers.</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="https://cms2results.tnmgrmuexam.ac.in/#/ExamResult" target="_blank" rel="noopener noreferrer">University Results Portal</a>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'university-toppers') }}">View College Toppers</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('images/pharmacy-course.jpg') }}" alt="B. Pharmacy students at Rathinam College of Pharmacy" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats" aria-label="Results overview">
            <div>
                <strong>11</strong>
                <span>Official Result Galley PDFs</span>
            </div>
            <div>
                <strong>I – V Sem</strong>
                <span>Published B. Pharmacy Sessions</span>
            </div>
            <div>
                <strong>TNMGRMU</strong>
                <span>Affiliated Examination Board</span>
            </div>
            <div>
                <strong>9 Batches</strong>
                <span>Semester Topper Posters</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. University Results Portal --}}
<section class="section" id="university-portal" aria-labelledby="university-portal-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Official Examination Portal</p>
                <h2 class="section-heading__title" id="university-portal-title">TNMGRMU University Results</h2>
            </div>
            <div class="section-bar__aside">
                <p>Check individual semester examination results directly on The Tamil Nadu Dr. M.G.R. Medical University official results portal using your registration number.</p>
                <a class="text-link" href="https://cms2results.tnmgrmuexam.ac.in/#/ExamResult" target="_blank" rel="noopener noreferrer">Open University Results Portal</a>
            </div>
        </div>
    </div>
</section>

{{-- 2. University Result Galley PDFs --}}
<section class="section section--tint" id="result-galley" aria-labelledby="result-galley-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Official Result Records</p>
                <h2 class="section-heading__title" id="result-galley-title">University Result Galley (2024 – 2026)</h2>
            </div>
            <div class="section-bar__aside">
                <p>Download semester-wise official B. Pharmacy university examination result galleys across regular, arrear, and lateral entry sessions.</p>
            </div>
        </div>

        <div class="approval-grid">
            <article class="approval-card">
                <div class="approval-card__head">
                    <span class="approval-card__badge">01</span>
                    <div>
                        <p class="approval-card__eyebrow">First &amp; Second Semester</p>
                        <h3>I &amp; II Semester Result Galleys</h3>
                    </div>
                </div>
                <p class="approval-card__desc">Official first and second semester B. Pharmacy university result publications from 2024 to 2026.</p>
                <ul class="approval-docs">
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/07/FIRST-SEM-B.PHARM-RESULT-MARCH-2026-SESSION.pdf" target="_blank" rel="noopener noreferrer">
                            <span>I – Semester Results (March 2026)</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/First-Semester-2024-2025.pdf" target="_blank" rel="noopener noreferrer">
                            <span>I – Semester Results (March 2025)</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2025/03/I-SEM-B.PHARM-ARREAR-RESULT-GALLEY.pdf" target="_blank" rel="noopener noreferrer">
                            <span>I – Semester Result (September 2024)</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2025/03/I-SEM-B.PHARM-RESULT-GALLEY.pdf" target="_blank" rel="noopener noreferrer">
                            <span>I – Semester Results (March 2024)</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/Second-Semester-2024-2025.pdf" target="_blank" rel="noopener noreferrer">
                            <span>II – Semester Results (September 2025)</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2025/03/II-SEM-B.PHARM-RESULT-GALLEY.pdf" target="_blank" rel="noopener noreferrer">
                            <span>II – Semester Results (September 2024)</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                </ul>
            </article>

            <article class="approval-card">
                <div class="approval-card__head">
                    <span class="approval-card__badge">02</span>
                    <div>
                        <p class="approval-card__eyebrow">Third to Fifth Semester</p>
                        <h3>III, IV &amp; V Semester Result Galleys</h3>
                    </div>
                </div>
                <p class="approval-card__desc">Official higher-semester result galleys including III Semester Lateral Entry (LE) and V Semester March 2026 sessions.</p>
                <ul class="approval-docs">
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/07/V-Sem-March-2026.pdf" target="_blank" rel="noopener noreferrer">
                            <span>V – Semester Results (March 2026)</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/Fourth-Semester-2024-2025.pdf" target="_blank" rel="noopener noreferrer">
                            <span>IV – Semester Results (September 2025)</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/07/B.Pharm-III-sem-results-March-2026.pdf" target="_blank" rel="noopener noreferrer">
                            <span>III – Semester Results (March 2026)</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/07/B.pharm-III-sem-LE-Results-Mar2026.pdf" target="_blank" rel="noopener noreferrer">
                            <span>III – Semester Results LE (March 2026)</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/Third-Semester-2024-2025.pdf" target="_blank" rel="noopener noreferrer">
                            <span>III – Semester Results (March 2025)</span>
                            <span class="approval-docs__pill">View PDF</span>
                        </a>
                    </li>
                </ul>
            </article>
        </div>
    </div>
</section>

{{-- 3. College Toppers Dark Inset Panel --}}
<section class="section section--panel section--teal-dark" id="toppers-link" aria-labelledby="toppers-banner-title">
    <div class="panel-inset">
        <div class="university-banner">
            <div>
                <p class="eyebrow eyebrow--light">Academic Excellence</p>
                <h2 class="section-heading__title section-heading__title--light" id="toppers-banner-title">Celebrate Our College &amp; University Toppers</h2>
                <p class="university-banner__text">Explore batch-wise semester topper posters recognizing top-performing B. Pharmacy students across academic years 2023–2026.</p>
            </div>
            <div class="university-banner__actions">
                <a class="button button--white" href="{{ route('pages.show', 'university-toppers') }}">View College Toppers</a>
                <a class="button button--outline-light" href="{{ route('pages.show', 'academics') }}">Explore B. Pharmacy</a>
            </div>
        </div>
    </div>
</section>
