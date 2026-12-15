<footer class="site-footer" id="contact">
    <div class="container-site site-footer__main">
        <div class="site-footer__about">
            <a class="site-footer__brand site-footer__brand--banner" href="{{ route('home') }}" aria-label="Rathinam College of Pharmacy home" @if (request()->routeIs('home')) aria-current="page" @endif>
                <img src="{{ asset('images/rathinam-pharmacy-logo.png') }}" alt="Rathinam College of Pharmacy">
            </a>

            <p class="site-footer__description">Rathinam College of Pharmacy, Coimbatore prepares skilled, compassionate pharmacists through purposeful education, laboratory excellence and research.</p>

            <ul class="site-footer__contact-list">
                <li>
                    <span class="site-footer__contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10Z"></path><circle cx="12" cy="11" r="2.2"></circle></svg>
                    </span>
                    <span>The Principal, Rathinam Techzone, Pollachi Road, Eachanari, Coimbatore – 641 021</span>
                </li>
                <li>
                    <span class="site-footer__contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92Z"></path></svg>
                    </span>
                    <div class="site-footer__contact-stack">
                        <a href="tel:+918448448909">+91 844 844 8909 (Admissions)</a>
                        <a href="tel:+919677526800">+91 96775 26800 (Principal)</a>
                    </div>
                </li>
                <li>
                    <span class="site-footer__contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path></svg>
                    </span>
                    <div class="site-footer__contact-stack">
                        <a href="mailto:admission@rathinam.in">admission@rathinam.in</a>
                        <a href="mailto:principal.rph@rathinam.in">principal.rph@rathinam.in</a>
                    </div>
                </li>
            </ul>

            <div class="site-footer__socials" aria-label="Social media links">
                <a href="https://www.facebook.com/profile.php?id=61579442580614" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v6h3v-6h3l1-3h-4v-2c0-.6.4-1 1-1Z"></path></svg>
                </a>
                <a href="https://www.instagram.com/rathinam.rcph/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.5" r="1"></circle></svg>
                </a>
                <a href="https://www.youtube.com/@RathinamCollegeofPharmacy" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="5.5" width="19" height="13" rx="3.5"></rect><path d="m10 9.5 5 2.5-5 2.5v-5Z"></path></svg>
                </a>
            </div>

            <button class="button button--primary site-footer__brochure" type="button" data-admissions-open aria-haspopup="dialog" aria-controls="admissions-drawer">
                Admissions Enquiry
            </button>
        </div>

        <div class="site-footer__columns">
            @foreach ($footerGroups ?? config('college-pages.footer') as $heading => $links)
                <div class="site-footer__column">
                    <h2>{{ $heading }}</h2>
                    <ul>
                        @foreach ($links as $link)
                            <li><a href="{{ route('pages.show', $link['slug']) }}">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <div class="site-footer__column">
                <h2>Departments</h2>
                <ul>
                    <li><a href="{{ route('pages.show', 'pharmaceutics') }}">Pharmaceutics</a></li>
                    <li><a href="{{ route('pages.show', 'pharmacology') }}">Pharmacology</a></li>
                    <li><a href="{{ route('pages.show', 'pharmaceutical-chemistry') }}">Pharmaceutical Chemistry</a></li>
                    <li><a href="{{ route('pages.show', 'pharmacognosy') }}">Pharmacognosy</a></li>
                    <li><a href="{{ route('pages.show', 'pharmacy-practice') }}">Pharmacy Practice</a></li>
                </ul>
            </div>

            <div class="site-footer__column">
                <h2>Connect</h2>
                <ul>
                    <li><a href="{{ route('pages.show', 'university-toppers') }}">University Toppers</a></li>
                    <li><a href="{{ route('pages.show', 'industrial-visit') }}">Industrial Visits</a></li>
                    <li><a href="{{ route('pages.show', 'registration-form-5') }}">Alumni Registration</a></li>
                    <li><a href="{{ route('pages.show', 'feedback-form') }}">Alumni Feedback</a></li>
                    <li><a href="{{ route('pages.show', 'contact-us') }}">Contact Us</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="site-footer__statutory">
        <div class="container-site site-footer__statutory-inner">
            <span>Quick Links</span>
            <a href="{{ route('pages.show', 'placements') }}">Placements</a>
            <a href="{{ route('pages.show', 'events') }}">Events</a>
            <a href="{{ route('pages.show', 'industrial-visit') }}">Industrial Visit</a>
            <a href="{{ route('pages.show', 'mou') }}">MOU Partnerships</a>
            <a href="{{ route('pages.show', 'contact-us') }}">Contact Us</a>
        </div>
    </div>

    <div class="site-footer__bottom">
        <div class="container-site site-footer__bottom-inner">
            <p>© {{ date('Y') }} Rathinam College of Pharmacy. All rights reserved.</p>
            <div class="site-footer__bottom-links">
                <p>Developed by <a href="https://rankuhigher.in/" target="_blank" rel="noopener noreferrer">rankuhigher.in</a></p>
            </div>
        </div>
    </div>
</footer>
