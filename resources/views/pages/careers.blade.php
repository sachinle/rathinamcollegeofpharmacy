{{-- Dark Ocean-Teal Inset Hero + 4-Column Stats Bar --}}
<section class="page-hero" aria-labelledby="page-title">
    <div class="page-hero__panel">
        <div class="page-hero__grid">
            <div class="page-hero__copy">
                <nav class="breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <span>Campus</span>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">{{ $page['title'] }}</span>
                </nav>
                <p class="eyebrow eyebrow--light">Careers at RPH · Academic &amp; Staff Opportunities</p>
                <h1 id="page-title">Help Shape the Future of Pharmacy Education</h1>
                <p class="page-hero__lead">Rathinam College of Pharmacy welcomes enquiries from qualified pharmacy educators, researchers and support professionals passionate about teaching and mentoring students.</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="mailto:principal.rph@rathinam.in">Email the Principal</a>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'contact-us') }}">Contact Us</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('images/college-feature.jpg') }}" alt="Faculty and students at Rathinam College of Pharmacy" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats">
            <div>
                <strong>05</strong>
                <span>Core pharmacy departments</span>
            </div>
            <div>
                <strong>Research</strong>
                <span>Publications, grants &amp; patents</span>
            </div>
            <div>
                <strong>FDP</strong>
                <span>Continuous faculty upskilling</span>
            </div>
            <div>
                <strong>Coimbatore</strong>
                <span>Rathinam Techzone campus</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. Vacancy Notice & Application Container --}}
<section class="section" aria-labelledby="careers-notice-title">
    <div class="container-site about-overview__grid">
        <div class="about-overview__copy">
            <p class="eyebrow">Work With Us</p>
            <h2 class="section-heading__title" id="careers-notice-title">Vacancies &amp; Career Enquiries</h2>
            <p class="about-overview__lead">We value dedicated teachers, laboratory specialists and academic staff who share our commitment to ethical pharmacy education.</p>

            <div class="notice-panel">
                <span class="notice-panel__icon" aria-hidden="true">i</span>
                <div>
                    <h3>Current Vacancy Status</h3>
                    <p>No current vacancy details are published on the college’s careers page. For faculty or staff enquiries, please share your CV directly with the Principal’s office.</p>
                    <div class="about-overview__actions" style="margin-top: 1.15rem;">
                        <a class="button button--primary button--compact" href="mailto:principal.rph@rathinam.in">Email principal.rph@rathinam.in</a>
                        <a class="button button--outline button--compact" href="tel:+919677526800">Call +91 96775 26800</a>
                    </div>
                </div>
            </div>
        </div>

        <aside class="rgu-glance-card" aria-label="Faculty disciplines">
            <p class="eyebrow">Academic Disciplines</p>
            <h3>Our Core Departments</h3>
            <ul class="rgu-glance-list">
                <li>
                    <span class="rgu-glance-list__num">01</span>
                    <div>
                        <strong>Pharmaceutics &amp; Pharmacology</strong>
                        <p>Formulation science, biotechnology and clinical pharmacology.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">02</span>
                    <div>
                        <strong>Pharmaceutical Chemistry &amp; Analysis</strong>
                        <p>Medicinal synthesis and instrumental quality assurance.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">03</span>
                    <div>
                        <strong>Pharmacognosy &amp; Pharmacy Practice</strong>
                        <p>Herbal drug standardization and patient-centred care.</p>
                    </div>
                </li>
            </ul>
        </aside>
    </div>
</section>

{{-- 2. Why Teach at RPH (Soft Teal Tint Band) --}}
<section class="section section--tint" aria-labelledby="why-rph-careers-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Academic Culture</p>
                <h2 class="section-heading__title" id="why-rph-careers-title">Why Build Your Academic Career at RPH</h2>
            </div>
            <div class="section-bar__aside">
                <p>An encouraging environment combining teaching excellence, research support and professional growth.</p>
            </div>
        </div>

        <div class="study-areas-grid">
            <article class="study-area-card">
                <span class="study-area-card__num">01</span>
                <h3>Active Research &amp; Patents</h3>
                <p>Dedicated R&amp;D Committee support for journal publications, books, sponsored grants and patent filings.</p>
            </article>
            <article class="study-area-card">
                <span class="study-area-card__num">02</span>
                <h3>Faculty Development Support</h3>
                <p>Encouragement to participate in NPTEL-AICTE, UGC Malaviya Mission and national university FDPs.</p>
            </article>
            <article class="study-area-card">
                <span class="study-area-card__num">03</span>
                <h3>Collaborative Campus</h3>
                <p>Part of the 50+ year Rathinam Group ecosystem at Rathinam Techzone in Eachanari, Coimbatore.</p>
            </article>
        </div>
    </div>
</section>
