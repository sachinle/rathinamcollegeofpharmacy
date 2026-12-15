{{-- Sticky Section Sub-Nav (Hidden on Phones) --}}
<nav class="section-nav" aria-label="Admissions page sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#apply">Apply</a>
        <a href="#eligibility">Eligibility</a>
        <a href="#how-to-apply">How to Apply</a>
        <a href="#scholarships">Scholarships</a>
        <a href="#education-loan">Education Loan</a>
        <a href="#visit">Visit Us</a>
    </div>
</nav>

{{-- 1. Full-Bleed Split Hero with Live Rathinam Admissions Form (Matching rathinamglobal.edu.in/admission) --}}
<section class="adm-hero" id="apply" aria-labelledby="page-title">
    <img class="adm-hero__bg" src="{{ asset('images/hero-campus.jpg') }}" alt="" fetchpriority="high">
    <div class="adm-hero__scrim" aria-hidden="true"></div>

    <div class="container-site adm-hero__grid">
        <div class="adm-hero__text">
            <p class="eyebrow eyebrow--light">Admissions Open {{ date('Y') }}–{{ date('Y') + 1 }}</p>
            <h1 id="page-title">Begin Your Future in Pharmacy at Rathinam</h1>
            <p class="adm-hero__lead">Apply for the 4-year full-time Bachelor of Pharmacy (B. Pharmacy) degree at Rathinam College of Pharmacy, Coimbatore — affiliated with The Tamil Nadu Dr. M.G.R. Medical University and approved by the Pharmacy Council of India (PCI).</p>

            <ul class="adm-hero__tags" aria-label="Five pharmaceutical departments">
                <li>Pharmaceutics</li>
                <li>Pharmacology</li>
                <li>Pharmaceutical Chemistry</li>
                <li>Pharmacognosy</li>
                <li>Pharmacy Practice</li>
            </ul>

            <div class="adm-hero__actions">
                <button class="button button--white" type="button" data-admissions-open aria-haspopup="dialog" aria-controls="admissions-drawer">
                    Enquire Now
                </button>
                <a class="button button--outline-light" href="https://rathinamglobal.edu.in/storage/assets/rgu-brochure-2027-28.pdf" target="_blank" rel="noopener noreferrer">
                    <svg class="btn-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0-4-4m4 4 4-4M4 19h16"></path></svg>
                    <span>Download Brochure</span>
                </a>
            </div>
        </div>

        <div class="apply-card apply-card--npf" aria-labelledby="apply-card-title">
            <p class="eyebrow">Admissions Open {{ date('Y') }}–{{ date('Y') + 1 }}</p>
            <h2 class="apply-card__title" id="apply-card-title">Enquire now</h2>
            <p class="apply-card__subtitle">Share your details and our admissions team will call you.</p>

            <div class="npf-frame-wrap npf-frame-wrap--page">
                <iframe
                    class="npf-frame"
                    title="Rathinam College of Pharmacy Application Form"
                    src="https://widgets.nopaperforms.com/register?&amp;r=&amp;q=&amp;w=03dcaa376b356afbd9099493e858e7e6&amp;m=&amp;cu={{ urlencode(url('/admission')) }}"
                    frameborder="0"
                    width="100%"
                    height="560"
                    sandbox="allow-top-navigation allow-scripts allow-same-origin allow-downloads allow-popups allow-popups-to-escape-sandbox"
                    loading="eager"
                ></iframe>
            </div>
        </div>
    </div>
</section>

{{-- 2. Eligibility & Programme Overview --}}
<section class="section" id="eligibility" aria-labelledby="eligibility-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">B. Pharmacy Admissions</p>
                <h2 class="section-heading__title" id="eligibility-title">Programme Eligibility &amp; Key Highlights</h2>
            </div>
            <div class="section-bar__aside">
                <p>PCI-approved undergraduate pharmaceutical education combining strong academic fundamentals with modern laboratory training and clinical exposure.</p>
                <a class="text-link" href="{{ route('pages.show', 'academics') }}">Explore B. Pharmacy Curriculum</a>
            </div>
        </div>

        <div class="adm-highlights">
            <article class="adm-highlight-card">
                <span class="adm-highlight-card__tag">Duration</span>
                <h3>4 Years · 8 Semesters</h3>
                <p>Full-time Bachelor of Pharmacy degree structured under Pharmacy Council of India (PCI) Regulations 2014.</p>
            </article>
            <article class="adm-highlight-card">
                <span class="adm-highlight-card__tag">Approved Intake</span>
                <h3>60 Approved Seats</h3>
                <p>Focused student-to-faculty mentoring across five specialised pharmaceutical departments and laboratories.</p>
            </article>
            <article class="adm-highlight-card">
                <span class="adm-highlight-card__tag">10+2 Eligibility</span>
                <h3>Physics, Chemistry &amp; Bio / Maths</h3>
                <p>Candidates who have passed 10+2 (HSC) with Physics, Chemistry, and Biology or Mathematics as per TNMGRMU &amp; PCI norms.</p>
            </article>
            <article class="adm-highlight-card">
                <span class="adm-highlight-card__tag">Lateral Entry</span>
                <h3>Direct II Year (D.Pharm)</h3>
                <p>PCI-approved Diploma in Pharmacy (D.Pharm) graduates are eligible for direct admission to the third semester (II Year).</p>
            </article>
        </div>
    </div>
</section>

{{-- 3. 8-Step Admission Process (Matching RGU /admission) --}}
<section class="section section--tint" id="how-to-apply" aria-labelledby="how-to-apply-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Step-by-Step Guide</p>
                <h2 class="section-heading__title" id="how-to-apply-title">How to Apply</h2>
            </div>
            <div class="section-bar__aside">
                <p>Complete your Rathinam College of Pharmacy application online in eight straightforward steps with dedicated counsellor guidance.</p>
            </div>
        </div>

        @php
            $admissionSteps = [
                ['01', 'Register Yourself', 'Submit your name, email address, mobile number and preferred programme through the enquiry form above.'],
                ['02', 'Verify Your Email', 'Confirm your registration using the verification link sent to your registered email address.'],
                ['03', 'Start Your Application', 'Log in to the Rathinam admissions portal to begin filling your official application form.'],
                ['04', 'Enter Personal Details', 'Provide your personal, parent/guardian and communication address information accurately.'],
                ['05', 'Fill Academic Details', 'Enter your 10th, 12th (HSC) or D.Pharm marks and upload scanned copies of your certificates.'],
                ['06', 'Pay Application Fee', 'Complete the online application fee payment securely via UPI, card or net banking.'],
                ['07', 'Pay Token Fee', 'Upon verification and admission counselling, reserve your B. Pharmacy seat by paying the token fee.'],
                ['08', 'Complete Enrolment', 'Submit original documents for verification on campus and complete your official university enrolment.'],
            ];
        @endphp

        <ol class="adm-steps">
            @foreach ($admissionSteps as [$num, $stepTitle, $stepDesc])
                <li class="adm-step">
                    <span class="adm-step__num">{{ $num }}</span>
                    <h3>{{ $stepTitle }}</h3>
                    <p>{{ $stepDesc }}</p>
                </li>
            @endforeach
        </ol>

        <div class="adm-steps__actions">
            <a class="button button--primary" href="#apply">Start Your Application</a>
            <a class="button button--outline" href="tel:+918448448909">For Help: +91 844 844 8909</a>
        </div>
    </div>
</section>

{{-- 4. Scholarships (Matching RGU /admission) --}}
<section class="section" id="scholarships" aria-labelledby="scholarships-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Financial Support &amp; Merit</p>
                <h2 class="section-heading__title" id="scholarships-title">Rathinam Scholarships</h2>
            </div>
            <div class="section-bar__aside">
                <p>Merit-based and community scholarships supporting deserving B. Pharmacy students across academic, alumni, and service categories.</p>
            </div>
        </div>

        @php
            $scholarships = [
                ['Rathinam Techzone Scholarship', 'Dedicated tuition support for eligible students joining programmes within the Rathinam Techzone campus.'],
                ['Farmers Scholarship', 'Supporting children of agricultural families pursuing professional healthcare and pharmacy education.'],
                ['Ex-Servicemen Scholarship', 'Fee concessions honoring the wards of serving and retired Indian Armed Forces personnel.'],
                ['Alumni Scholarship', 'Special scholarship benefits for Rathinam alumni and their immediate family members.'],
                ['Academic Merit Scholarship', 'Rewarding outstanding 10+2 board examination scores in Physics, Chemistry and Biology/Mathematics.'],
                ['Inspire Scholarship', 'Encouraging students with strong aptitude in scientific innovation, research and community service.'],
                ['Rathinam Employee Scholarship', 'Educational assistance for wards of Rathinam Group faculty and staff members.'],
                ['Siblings Scholarship', 'Tuition concessions when siblings study concurrently across Rathinam institutions.'],
                ['CBSE & ICSE Merit Scholarship', 'Dedicated merit waivers for high-achieving CBSE and ICSE stream applicants.'],
            ];
        @endphp

        <div class="scholarship-grid">
            @foreach ($scholarships as [$sTitle, $sDesc])
                <article class="scholarship-card">
                    <h3>{{ $sTitle }}</h3>
                    <p>{{ $sDesc }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. Education Loan Assistance --}}
<section class="section section--tint" id="education-loan" aria-labelledby="loan-title">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Banking &amp; Documentation Support</p>
                <h2 class="section-heading__title" id="loan-title">Education Loan Assistance</h2>
            </div>
            <div class="section-bar__aside">
                <p>Our admissions office provides official bonafide and fee structure letters to simplify education loan processing with nationalised and private banks.</p>
            </div>
        </div>

        <div class="loan-grid">
            <article class="loan-card">
                <span class="loan-card__badge">01</span>
                <h3>From the Applicant</h3>
                <ul>
                    <li>10th &amp; 12th (HSC) mark sheets and transfer certificate</li>
                    <li>Aadhaar card, PAN card and passport-size photographs</li>
                    <li>D.Pharm certificates (for Lateral Entry applicants)</li>
                    <li>Community / nativity certificate (if applicable)</li>
                </ul>
            </article>
            <article class="loan-card">
                <span class="loan-card__badge">02</span>
                <h3>From Rathinam College</h3>
                <ul>
                    <li>Official B. Pharmacy admission confirmation letter</li>
                    <li>Year-wise tuition and hostel fee structure certificate</li>
                    <li>PCI approval &amp; TNMGRMU affiliation reference details</li>
                    <li>Bonafide student certificate for bank submission</li>
                </ul>
            </article>
            <article class="loan-card">
                <span class="loan-card__badge">03</span>
                <h3>From Parents / Guarantor</h3>
                <ul>
                    <li>Identity &amp; address proof (Aadhaar, PAN, Voter ID)</li>
                    <li>Income proof / salary slips / IT returns (last 2 years)</li>
                    <li>Recent 6-month bank account statement</li>
                    <li>Passport-size photographs of co-applicant</li>
                </ul>
            </article>
        </div>
    </div>
</section>

{{-- 6. Visit Campus & Admissions Help Banner --}}
<section class="section section--panel section--teal-dark" id="visit" aria-labelledby="visit-title">
    <div class="panel-inset">
        <div class="university-banner">
            <div>
                <p class="eyebrow eyebrow--light">Visit Rathinam Techzone, Coimbatore</p>
                <h2 class="section-heading__title section-heading__title--light" id="visit-title">Need Guidance With Your B. Pharmacy Application?</h2>
                <p class="university-banner__text">Call our admissions helpline at +91 844 844 8909, email admission@rathinam.in, or visit our Eachanari campus Monday to Saturday.</p>
            </div>
            <div class="university-banner__actions">
                <a class="button button--white" href="tel:+918448448909">Call +91 844 844 8909</a>
                <a class="button button--outline-light" href="{{ route('pages.show', 'contact-us') }}">Contact Us</a>
            </div>
        </div>
    </div>
</section>
