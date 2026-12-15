{{-- Sticky On-Page Section Sub-Nav --}}
<nav class="section-nav" aria-label="Infrastructure page sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#overview">Overview</a>
        <a href="#facilities">Campus Facilities</a>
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
                    <span>Campus</span>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">{{ $page['title'] }}</span>
                </nav>
                <p class="eyebrow eyebrow--light">Campus &amp; Learning Environment</p>
                <h1 id="page-title">Infrastructure &amp; Facilities</h1>
                <p class="page-hero__lead">Rathinam College of Pharmacy’s purpose-built facilities at Rathinam Techzone, Eachanari support practical training across every core area of pharmaceutical sciences.</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="#facilities">Explore Facilities</a>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'departments') }}">Explore 5 Departments</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('images/campus-building.jpg') }}" alt="Rathinam College of Pharmacy campus building in Eachanari" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats">
            <div>
                <strong>05</strong>
                <span>Specialist pharmacy lab blocks</span>
            </div>
            <div>
                <strong>PCI</strong>
                <span>Norms-compliant facilities</span>
            </div>
            <div>
                <strong>Techzone</strong>
                <span>Eachanari, Coimbatore campus</span>
            </div>
            <div>
                <strong>Hands-On</strong>
                <span>Practical-first learning spaces</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. Overview & Learning Environment Split --}}
<section class="section" id="overview" aria-labelledby="infra-overview-title">
    <div class="container-site about-overview__grid">
        <div class="about-overview__copy">
            <p class="eyebrow">Learning Environment</p>
            <h2 class="section-heading__title" id="infra-overview-title">Spaces That Bring Pharmacy Learning to Life</h2>
            <p class="about-overview__lead">Our purpose-built learning environment is designed to support supervised laboratory training, analytical testing, classroom engagement and collaborative student growth.</p>
            <p>The college’s fully equipped laboratories support Pharmacognosy, Pharmacology, Pharmacy Practice, Pharmaceutics (including Pharmaceutical Biotechnology) and Pharmaceutical Chemistry (including Pharmaceutical Analysis), giving B. Pharmacy students daily hands-on access to instruments and formulation equipment.</p>
            <div class="about-overview__actions">
                <a class="text-link" href="{{ route('pages.show', 'departments') }}">Explore Five Departments</a>
                <a class="text-link" href="{{ route('pages.show', 'contact-us') }}">Schedule a Campus Visit</a>
            </div>
        </div>

        <aside class="rgu-glance-card" aria-label="Infrastructure highlights">
            <p class="eyebrow">Campus Highlights</p>
            <h3>Built for Practical Excellence</h3>
            <ul class="rgu-glance-list">
                <li>
                    <span class="rgu-glance-list__num">01</span>
                    <div>
                        <strong>Dedicated Laboratories</strong>
                        <p>Separate labs for formulation, chemistry, analysis, pharmacognosy and pharmacology.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">02</span>
                    <div>
                        <strong>Interactive Classrooms</strong>
                        <p>Modern lecture halls and seminar spaces designed for active learning.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">03</span>
                    <div>
                        <strong>Vibrant Techzone Setting</strong>
                        <p>Located along Pollachi Road in Eachanari with sports, cultural and student amenities.</p>
                    </div>
                </li>
            </ul>
        </aside>
    </div>
</section>

{{-- 2. Campus Facilities Grid (Click Any Photo for Lightbox Preview) --}}
<section class="section section--tint" id="facilities" aria-labelledby="infra-facilities-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Campus Spaces</p>
                <h2 class="section-heading__title" id="infra-facilities-title">Campus Facilities at Rathinam College of Pharmacy</h2>
            </div>
            <div class="section-bar__aside">
                <p>Thoughtfully planned academic, laboratory and student spaces — click any photo to inspect it in full screen.</p>
            </div>
        </div>

        <div class="information-grid">
            <article class="information-card">
                <a class="information-card__media" href="{{ asset('media/7f91464be8-TECHNOLOGY-LABORATORIES2.jpg') }}" data-lightbox-trigger data-lightbox-src="{{ asset('media/7f91464be8-TECHNOLOGY-LABORATORIES2.jpg') }}" data-lightbox-title="Specialist Pharmacy Laboratories" data-lightbox-group="infrastructure">
                    <img src="{{ asset('media/7f91464be8-TECHNOLOGY-LABORATORIES2.jpg') }}" alt="Pharmaceutical technology laboratories" loading="lazy">
                </a>
                <div>
                    <h3>Specialist Pharmacy Laboratories</h3>
                    <p>Hands-on practical training across Pharmaceutics, Pharmacology, Pharmacognosy, Pharmacy Practice and Pharmaceutical Chemistry.</p>
                </div>
            </article>
            <article class="information-card">
                <a class="information-card__media" href="{{ asset('images/research-lab.jpg') }}" data-lightbox-trigger data-lightbox-src="{{ asset('images/research-lab.jpg') }}" data-lightbox-title="Analytical & Research Instrumentation" data-lightbox-group="infrastructure">
                    <img src="{{ asset('images/research-lab.jpg') }}" alt="Analytical and research laboratory" loading="lazy">
                </a>
                <div>
                    <h3>Analytical &amp; Research Instrumentation</h3>
                    <p>Dedicated benches and equipment supporting drug assay, formulation studies and faculty-guided student research projects.</p>
                </div>
            </article>
            <article class="information-card">
                <a class="information-card__media" href="{{ asset('images/campus-building.jpg') }}" data-lightbox-trigger data-lightbox-src="{{ asset('images/campus-building.jpg') }}" data-lightbox-title="Rathinam Techzone Campus, Eachanari" data-lightbox-group="infrastructure">
                    <img src="{{ asset('images/campus-building.jpg') }}" alt="Rathinam Techzone campus building" loading="lazy">
                </a>
                <div>
                    <h3>Rathinam Techzone Campus</h3>
                    <p>Study in an integrated educational campus in Eachanari, Coimbatore with accessible seminar halls and academic blocks.</p>
                </div>
            </article>
            <article class="information-card">
                <a class="information-card__media" href="{{ asset('images/college-feature.jpg') }}" data-lightbox-trigger data-lightbox-src="{{ asset('images/college-feature.jpg') }}" data-lightbox-title="Interactive Learning Classrooms" data-lightbox-group="infrastructure">
                    <img src="{{ asset('images/college-feature.jpg') }}" alt="Interactive pharmacy classrooms" loading="lazy">
                </a>
                <div>
                    <h3>Interactive Learning Classrooms</h3>
                    <p>Spacious classrooms designed for presentations, case discussions, guest lectures and outcome-based teaching.</p>
                </div>
            </article>
            <article class="information-card">
                <a class="information-card__media" href="{{ asset('media/dc592e424a-pharmaceutics.jpg') }}" data-lightbox-trigger data-lightbox-src="{{ asset('media/dc592e424a-pharmaceutics.jpg') }}" data-lightbox-title="Formulation & Biotech Practice" data-lightbox-group="infrastructure">
                    <img src="{{ asset('media/dc592e424a-pharmaceutics.jpg') }}" alt="Formulation and pharmaceutics lab" loading="lazy">
                </a>
                <div>
                    <h3>Formulation &amp; Biotech Practice</h3>
                    <p>Equipping students to prepare dosage forms and explore industrial pharmacy and pharmaceutical biotechnology workflows.</p>
                </div>
            </article>
            <article class="information-card">
                <a class="information-card__media" href="{{ asset('images/campus-life.jpg') }}" data-lightbox-trigger data-lightbox-src="{{ asset('images/campus-life.jpg') }}" data-lightbox-title="Student Community & Activities" data-lightbox-group="infrastructure">
                    <img src="{{ asset('images/campus-life.jpg') }}" alt="Rathinam students on campus" loading="lazy">
                </a>
                <div>
                    <h3>Student Community &amp; Activities</h3>
                    <p>Spaces for academic events, cultural celebrations, wellness programmes and inter-departmental sports meets.</p>
                </div>
            </article>
        </div>
    </div>
</section>
