<section class="admissions-cta" aria-labelledby="admissions-cta-title">
    <div class="admissions-cta__grid">
        <div class="admissions-cta__panel">
            <div class="admissions-cta__content">
                <p class="eyebrow eyebrow--light">Admissions Open {{ date('Y') }}–{{ date('Y') + 1 }}</p>
                <h2 class="admissions-cta__title" id="admissions-cta-title">Your Future in Pharmacy Begins at Rathinam</h2>
                <p class="admissions-cta__text">Take the next step towards a meaningful career in pharmaceutical sciences, clinical practice and healthcare innovation.</p>
                <div class="admissions-cta__actions">
                    <button class="button button--white" type="button" data-admissions-open aria-haspopup="dialog" aria-controls="admissions-drawer">
                        Enquire Now
                    </button>
                </div>
                <div class="admissions-cta__links">
                    <a href="{{ route('pages.show', 'academics') }}">
                        <span class="admissions-cta__link-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 3v12m0 0-4-4m4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path></svg>
                        </span>
                        <span>Explore B. Pharmacy Programme</span>
                    </a>
                    <a href="tel:+918448448909">
                        <span class="admissions-cta__link-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92Z"></path></svg>
                        </span>
                        <span>Contact Admissions · +91 844 844 8909</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="admissions-cta__media">
            <img src="{{ asset('images/campus-life.jpg') }}" alt="Students at Rathinam College of Pharmacy campus in Coimbatore" loading="lazy">
        </div>
    </div>
</section>
