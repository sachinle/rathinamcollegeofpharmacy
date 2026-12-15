@php
    $isRegistration = $page['slug'] === 'registration-form-5';
@endphp

{{-- Dark Ocean-Teal Inset Hero --}}
<section class="page-hero" aria-labelledby="page-title">
    <div class="page-hero__panel">
        <div class="page-hero__grid">
            <div class="page-hero__copy">
                <nav class="breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <span>Alumni</span>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">{{ $page['title'] }}</span>
                </nav>
                <p class="eyebrow eyebrow--light">RPH Alumni Network · {{ $page['title'] }}</p>
                <h1 id="page-title">{{ $isRegistration ? 'Alumni Registration' : 'Alumni Feedback' }}</h1>
                <p class="page-hero__lead">
                    @if ($isRegistration)
                        Welcome to the Rathinam College of Pharmacy alumni community. Share your current details and career milestones to stay connected with faculty, mentors and fellow graduates.
                    @else
                        Dear Alumni, we hope your time at Rathinam College of Pharmacy was educational and memorable. Share your insightful recommendations to help us continuously enhance the quality of pharmacy education.
                    @endif
                </p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="#alumni-form-section">
                        {{ $isRegistration ? 'Complete Registration' : 'Share Your Feedback' }}
                    </a>
                    @if ($isRegistration)
                        <a class="button button--outline-light" href="{{ route('pages.show', 'feedback-form') }}">Alumni Feedback Form</a>
                    @else
                        <a class="button button--outline-light" href="{{ route('pages.show', 'registration-form-5') }}">Alumni Registration Form</a>
                    @endif
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('media/7b5dae47a3-woman-pharmacy-with-green-shirt-white-lab-coat-stands-front-shelves-pharmacy_25996-7015.jpg') }}" alt="Rathinam College of Pharmacy alumni community" fetchpriority="high">
            </div>
        </div>
    </div>
</section>

{{-- 2-Column Split Alumni Form Container --}}
<section class="section section--tint" id="alumni-form-section" aria-label="Alumni submission form">
    <div class="container-site contact-form-layout">
        <aside class="contact-form-aside">
            <p class="eyebrow">Stay Connected</p>
            <h2 class="section-heading__title">{{ $isRegistration ? 'Join the RPH Alumni Directory' : 'Your Voice Shapes Future Pharmacists' }}</h2>
            <p>
                @if ($isRegistration)
                    Please provide your enrollment details, batch year and current designation so our alumni cell can invite you to campus reunions, guest lectures and mentorship sessions.
                @else
                    Your feedback directly informs curriculum enrichment, laboratory infrastructure upgrades, placement readiness and student mentorship at Rathinam College of Pharmacy.
                @endif
            </p>

            <div class="contact-quick-cards">
                <a class="contact-quick-card" href="{{ route('pages.show', $isRegistration ? 'feedback-form' : 'registration-form-5') }}">
                    <small>Related Alumni Form</small>
                    <strong>{{ $isRegistration ? 'Submit Alumni Feedback' : 'Alumni Registration' }}</strong>
                </a>
                <a class="contact-quick-card" href="mailto:principal.rph@rathinam.in">
                    <small>Alumni &amp; Principal Desk</small>
                    <strong>principal.rph@rathinam.in</strong>
                </a>
            </div>
        </aside>

        <div class="contact-form-card">
            @if ($isRegistration)
                @include('pages.forms.alumni-registration')
            @else
                @include('pages.forms.alumni-feedback')
            @endif
        </div>
    </div>
</section>
