{{-- Sticky Section Sub-Nav (Matching RGU Inner Pages) --}}
<nav class="section-nav" aria-label="About Us sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#overview">Overview</a>
        <a href="#chairman">Chairman’s Message</a>
        <a href="#principal">Principal’s Message</a>
        <a href="#vision">Vision &amp; Mission</a>
    </div>
</nav>

{{-- Dark Ocean-Teal Inset Hero with 4-Column Stats Bar --}}
<section class="page-hero" aria-labelledby="page-title">
    <div class="page-hero__panel">
        <div class="page-hero__grid">
            <div class="page-hero__copy">
                <nav class="breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">{{ $page['title'] }}</span>
                </nav>
                <p class="eyebrow eyebrow--light">About Rathinam College of Pharmacy</p>
                <h1 id="page-title">{{ $page['title'] }}</h1>
                <p class="page-hero__lead">Established in 2023 by the Rathinam Group, Rathinam College of Pharmacy (RPH) nurtures skilled, ethical and innovative pharmacists ready to serve healthcare globally.</p>
                <div class="page-hero__actions">
                    <button class="button button--white" type="button" data-admissions-open aria-haspopup="dialog" aria-controls="admissions-drawer">
                        Enquire Now
                    </button>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'academics') }}">Explore B. Pharmacy</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('images/campus-building.jpg') }}" alt="Rathinam College of Pharmacy campus in Eachanari, Coimbatore" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats">
            <div>
                <strong>2023</strong>
                <span>Established</span>
            </div>
            <div>
                <strong>50+ Yrs</strong>
                <span>Rathinam educational legacy</span>
            </div>
            <div>
                <strong>05</strong>
                <span>Specialist departments</span>
            </div>
            <div>
                <strong>PCI · M.G.R.</strong>
                <span>Approved &amp; affiliated</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. Overview & At a Glance Container --}}
<section class="section" id="overview" aria-labelledby="about-overview-title">
    <div class="container-site about-overview__grid">
        <div class="about-overview__copy">
            <p class="eyebrow">Our Institution</p>
            <h2 class="section-heading__title" id="about-overview-title">Pharmacy Education Built on Purpose, Research &amp; Ethics</h2>
            <p class="about-overview__lead">Rathinam College of Pharmacy (RPH) is a dedicated pharmaceutical sciences institution of the Rathinam Group, located at Rathinam Techzone in Eachanari, Coimbatore.</p>
            <p>Affiliated with The Tamil Nadu Dr. M.G.R. Medical University, Chennai and approved by the Pharmacy Council of India (PCI) and the Government of Tamil Nadu, RPH blends rigorous theoretical foundations with hands-on laboratory training across Pharmaceutics, Pharmacology, Pharmaceutical Chemistry, Pharmacognosy and Pharmacy Practice.</p>
            <p>Our commitment extends beyond textbooks — encouraging every student to engage in research, national workshops, industrial visits and community healthcare initiatives.</p>
            <div class="about-overview__actions">
                <a class="text-link" href="{{ route('pages.show', 'affiliation') }}">View Affiliation &amp; Approvals</a>
                <a class="text-link" href="{{ route('pages.show', 'faculty-details') }}">Meet Our Faculty</a>
            </div>
        </div>

        <aside class="rgu-glance-card" aria-label="College at a glance">
            <p class="eyebrow">At a Glance</p>
            <h3>Key Institutional Pillars</h3>
            <ul class="rgu-glance-list">
                <li>
                    <span class="rgu-glance-list__num">01</span>
                    <div>
                        <strong>University Affiliation</strong>
                        <p>Affiliated with The Tamil Nadu Dr. M.G.R. Medical University, Chennai.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">02</span>
                    <div>
                        <strong>Statutory Approval</strong>
                        <p>Approved by the Pharmacy Council of India (PCI) &amp; Govt. of Tamil Nadu.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">03</span>
                    <div>
                        <strong>Dedicated Programme</strong>
                        <p>4-year full-time Bachelor of Pharmacy (B. Pharm) with 60 approved seats.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">04</span>
                    <div>
                        <strong>Techzone Ecosystem</strong>
                        <p>Modern laboratories and collaborative campus life in Coimbatore.</p>
                    </div>
                </li>
            </ul>
        </aside>
    </div>
</section>

{{-- 2. Chairman's Message Container (Soft Teal Tint Band) --}}
<section class="section section--tint" id="chairman" aria-labelledby="chairman-title">
    <div class="container-site">
        <div class="leader-card">
            <div class="leader-card__profile">
                <div class="leader-card__portrait">
                    <img src="{{ asset('media/c7c9eca681-chairman.jpg') }}" alt="Dr. Madan A Sendhil, Chairman of Rathinam Group" loading="lazy">
                </div>
                <div class="leader-card__meta">
                    <h3>Dr. Madan A Sendhil</h3>
                    <p class="leader-card__role">Chairman, Rathinam Group</p>
                    <ul class="leader-card__credentials">
                        <li>M.S. (Software Engineering), University of Central Florida, Orlando</li>
                        <li>Ph.D. (Information &amp; Communication Engineering), Anna University</li>
                        <li>Software Project Manager (1996–2000), Motorola, USA</li>
                        <li>Recipient of Indian Power Entrepreneur Award, USA Tamil Association</li>
                    </ul>
                </div>
            </div>

            <div class="leader-card__content">
                <p class="eyebrow">Leadership</p>
                <h2 class="section-heading__title" id="chairman-title">Chairman’s Message</h2>

                <blockquote class="leader-card__quote">
                    <p>“Education is the fundamental and most significant element in nation-building”</p>
                    <footer>“Before you are a leader, success is all about growing yourself. When you become a leader, success is all about growing others.”</footer>
                </blockquote>

                <div class="leader-card__prose">
                    <p>“Education is the fundamental and most significant element in nation-building”. Keeping this vision in mind, Rathinam Group has been serving the student community by providing world-class education for decades. Through interacting with many people from various cultures throughout my postgraduate studies in the United States, I came to the realization that we Indians have intellect, talent, and the potential to be the greatest leaders in the world.</p>
                    <p>With this aspiration in mind, in 2023, Rathinam Group established Rathinam College of Pharmacy (RPH) to produce an outstanding student community of dynamic, ingenious, innovative, and progressive pharmacists. As we may be aware, our nation leads the world in the production of generic medications and has also provided support to various countries during pandemic times.</p>
                    <p>Over the past few years, the pharmaceutical sector has experienced strong, double-digit growth, and industry-focused pharmacy education offers countless employment opportunities and entrepreneurial prospects. I am delighted to welcome students who aspire to enrol in RPH and pursue a career in pharmacy. RPH’s highly experienced and skilled faculty educates students and provides guidance for achieving rewarding careers — shaping competent, independent, morally upright, ethically responsible citizens working towards the welfare of society and our nation.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. Principal's Message Container (White Band) --}}
<section class="section" id="principal" aria-labelledby="principal-title">
    <div class="container-site">
        <div class="leader-card leader-card--reverse">
            <div class="leader-card__profile">
                <div class="leader-card__portrait">
                    <img src="{{ asset('media/90ee4ad4fd-PRINCIPAL-PHOTO.jpeg') }}" alt="Dr. N. Balakrishnan, Principal of Rathinam College of Pharmacy" loading="lazy">
                </div>
                <div class="leader-card__meta">
                    <h3>Dr. N. Balakrishnan</h3>
                    <p class="leader-card__role">M. Pharm., Ph.D. · Principal</p>
                    <ul class="leader-card__credentials">
                        <li>Joint Secretary, Indian Pharmaceutical Association (Tamil Nadu South)</li>
                        <li>Life Member, Association of Pharmaceutical Teachers of India (APTI)</li>
                        <li>Life Member, Indian Pharmaceutical Association (IPA)</li>
                        <li>Member, Board of Studies – Pharmacy Course, TNMGRMU (2019–2022)</li>
                    </ul>
                </div>
            </div>

            <div class="leader-card__content">
                <p class="eyebrow">Academic Leadership</p>
                <h2 class="section-heading__title" id="principal-title">Principal’s Message</h2>

                <blockquote class="leader-card__quote">
                    <p>“It is easy to get a thousand prescriptions, but hard to get one single remedy.”</p>
                </blockquote>

                <div class="leader-card__prose">
                    <p>Dear Students, warm greetings from Rathinam College of Pharmacy (RPH). Realizing the significance of the pharmacy profession to society in 2023, our distinguished Chairman, Dr. Madan A. Sendhil — a philanthropist and educationalist — founded RPH to create devoted pharmacists for the global community.</p>
                    <p>RPH is dedicated to providing high-quality, value-based pharmaceutical education using cutting-edge teaching and learning strategies. Alongside strong core academics, we offer soft-skill training and career orientation programmes focused on the holistic personality development of our students. Our faculty members are skilled, committed teachers who understand and mentor developing minds, motivating students to participate actively in conferences, workshops and educational events.</p>
                    <p>There is a strong demand for skilled pharmacists across pharmaceutical industries, academia, research and development, marketing and management, hospitals, clinical research and government agencies. I am happy to welcome you to RPH — where you can learn, expand your skills, express your talents and grow into an outstanding pharmacy professional.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. Vision, Mission & Approach (Dark Ocean-Teal Inset Panel) --}}
<section class="section section--panel section--teal-dark" id="vision" aria-labelledby="about-vision-title">
    <div class="panel-inset">
        <div class="section-bar section-bar--light">
            <div>
                <p class="eyebrow eyebrow--light">What Guides Us</p>
                <h2 class="section-heading__title section-heading__title--light" id="about-vision-title">Vision, Mission &amp; Guiding Values</h2>
            </div>
            <div class="section-bar__aside section-bar__aside--light">
                <p>Bringing pharmaceutical knowledge, compassion and professional ethics together to shape tomorrow’s healthcare leaders.</p>
            </div>
        </div>

        <div class="about-pillars__grid">
            <article class="about-pillar-card">
                <span class="about-pillar-card__num">01</span>
                <h3>Our Vision</h3>
                <p>To be a preeminent institute for pharmaceutical teaching and research, producing skilled pharmacists committed to society and the healthcare sector.</p>
            </article>
            <article class="about-pillar-card about-pillar-card--featured">
                <span class="about-pillar-card__num">02</span>
                <h3>Our Mission</h3>
                <p>To foster expertise, creative thinking and lifelong learning through quality pharmacy education, research and ethical professional practice.</p>
            </article>
            <article class="about-pillar-card">
                <span class="about-pillar-card__num">03</span>
                <h3>Our Approach</h3>
                <p>Encouraging curiosity, hands-on experimentation, interdisciplinary collaboration and compassionate patient-centred care.</p>
            </article>
        </div>
    </div>
</section>
