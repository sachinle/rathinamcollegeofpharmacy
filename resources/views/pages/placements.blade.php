@php
    $placementsTable = $researchTables[0] ?? ['headers' => ['S.NO', 'DATE', 'TITLE', 'ATTACHMENTS'], 'rows' => [], 'years' => []];
    $totalDrives = count($placementsTable['rows']);
    $driveYears = $placementsTable['years'];
@endphp

{{-- Sticky On-Page Section Sub-Nav --}}
<nav class="section-nav" aria-label="Placements page sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#overview">Overview</a>
        <a href="#placement-drives">Placement Drives</a>
        <a href="#placement-support">Support &amp; MoUs</a>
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
                <p class="eyebrow eyebrow--light">Career Readiness &amp; Recruitment</p>
                <h1 id="page-title">{{ $page['title'] }}</h1>
                <p class="page-hero__lead">We empower B. Pharmacy students to define their career ambitions, build profession-oriented skills and connect with healthcare and pharmaceutical recruiters.</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="#placement-drives">View Placement Drives</a>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'contact-us') }}">Contact Placement Cell</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('images/pharmacy-careers.jpg') }}" alt="Pharmacy career readiness and placement support at Rathinam" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats">
            <div>
                <strong>{{ str_pad((string) $totalDrives, 2, '0', STR_PAD_LEFT) }}</strong>
                <span>Recorded drives &amp; career sessions</span>
            </div>
            <div>
                <strong>On &amp; Off</strong>
                <span>Campus employment assistance</span>
            </div>
            <div>
                <strong>Internships</strong>
                <span>Paid pharma marketing &amp; clinical paths</span>
            </div>
            <div>
                <strong>MoUs</strong>
                <span>Industry &amp; healthcare partnerships</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. Placement Cell Overview Split --}}
<section class="section" id="overview" aria-labelledby="placements-overview-title">
    <div class="container-site about-overview__grid">
        <div class="about-overview__copy">
            <p class="eyebrow">Placement Cell</p>
            <h2 class="section-heading__title" id="placements-overview-title">Empowering Students for Pharmaceutical &amp; Healthcare Careers</h2>
            <p class="about-overview__lead">We empower students to achieve their career goals — assisting every learner in identifying educational milestones, career ambitions, profession-oriented skills and rewarding roles.</p>
            <p>From campus interviews with pharmaceutical manufacturers and pool campus drives with healthcare organizations to foundation programmes in clinical research, pharmacovigilance and paid internships in pharma marketing, the Placement Cell actively bridges classroom learning with industry opportunities.</p>
            <div class="about-overview__actions">
                <a class="text-link" href="{{ route('pages.show', 'academics') }}">Explore Career Prospects</a>
                <a class="text-link" href="{{ route('pages.show', 'industrial-visit') }}">View Industrial Visits</a>
            </div>
        </div>

        <aside class="rgu-glance-card" aria-label="Placement cell services">
            <p class="eyebrow">Career Support</p>
            <h3>How We Support Students</h3>
            <ul class="rgu-glance-list">
                <li>
                    <span class="rgu-glance-list__num">01</span>
                    <div>
                        <strong>On-Campus &amp; Off-Campus Drives</strong>
                        <p>Structured recruitment assistance connecting graduates with pharma and healthcare employers.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">02</span>
                    <div>
                        <strong>Industry MoUs &amp; Partnerships</strong>
                        <p>Long-term collaboration with industry and institutional partners for knowledge exchange.</p>
                    </div>
                </li>
                <li>
                    <span class="rgu-glance-list__num">03</span>
                    <div>
                        <strong>Clinical Research &amp; Internships</strong>
                        <p>Pre-placement training, paid internship selections and healthcare IT career workshops.</p>
                    </div>
                </li>
            </ul>
        </aside>
    </div>
</section>

{{-- 2. Placement Drives & Career Sessions Table (Soft Teal Tint Band) --}}
<section class="section section--tint" id="placement-drives" aria-labelledby="placement-drives-title" data-sortable-table data-unit-label="placement activities">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Recruitment &amp; Training Log</p>
                <h2 class="section-heading__title" id="placement-drives-title">Campus Drives, Internships &amp; Career Sessions</h2>
            </div>
            <div class="section-bar__aside">
                <p>Verified records of campus interviews, pool drives, paid internships and career orientation sessions.</p>
            </div>
        </div>

        @if (count($driveYears) > 1)
            <div class="faculty-controls faculty-controls--compact">
                <div class="faculty-filter-pills" role="group" aria-label="Filter placement drives by year">
                    <button class="faculty-pill is-active" type="button" data-table-filter="all" aria-pressed="true">
                        All Years <span>{{ $totalDrives }}</span>
                    </button>
                    @foreach ($driveYears as $year)
                        <button class="faculty-pill" type="button" data-table-filter="{{ $year }}" aria-pressed="false">
                            {{ $year }}
                        </button>
                    @endforeach
                </div>
            </div>

            <p class="faculty-status" data-table-status aria-live="polite">Showing all {{ $totalDrives }} placement activities</p>
        @endif

        <div class="roster-table-wrap" tabindex="0" role="region" aria-label="Placement drives and training sessions">
            <table class="roster-table">
                <thead>
                    <tr>
                        @foreach ($placementsTable['headers'] as $header)
                            <th>{{ $header }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($placementsTable['rows'] as $row)
                        <tr data-table-row data-filter-value="{{ $row['year'] }}">
                            @foreach ($row['cells'] as $cIndex => $cell)
                                @if ($cIndex === 0)
                                    <td class="roster-table__sno" data-table-sno>{{ $loop->parent->iteration }}</td>
                                @else
                                    <td>
                                        @if ($cell['link'] !== null)
                                            <a class="roster-table__link" href="{{ $cell['link'] }}" target="_blank" rel="noopener noreferrer">
                                                {{ $cell['linkLabel'] }}
                                            </a>
                                        @else
                                            {{ $cell['text'] !== '' ? $cell['text'] : '—' }}
                                        @endif
                                    </td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="faculty-empty" data-table-empty hidden>No placement activities recorded for this year.</p>
    </div>
</section>

{{-- 3. MoUs & Recruitment Support Dark Inset Panel --}}
<section class="section section--panel section--teal-dark" id="placement-support" aria-labelledby="placement-support-title">
    <div class="panel-inset">
        <div class="section-bar section-bar--light">
            <div>
                <p class="eyebrow eyebrow--light">Industry Ecosystem</p>
                <h2 class="section-heading__title section-heading__title--light" id="placement-support-title">MoUs, Recruiters &amp; Placement Support</h2>
            </div>
            <div class="section-bar__aside section-bar__aside--light">
                <p>Building enduring relationships with pharmaceutical companies, hospitals and healthcare employers.</p>
            </div>
        </div>

        <div class="about-pillars__grid">
            <article class="about-pillar-card">
                <span class="about-pillar-card__num">01</span>
                <h3>Industry &amp; Institutional MoUs</h3>
                <p>Building strong relationships with industry and government institutions for technological collaboration and knowledge exchange.</p>
            </article>
            <article class="about-pillar-card about-pillar-card--featured">
                <span class="about-pillar-card__num">02</span>
                <h3>On-Campus Recruitment</h3>
                <p>Dedicated placement cell coordination for campus interviews and pool campus drives with recruiters such as East West Pharma and Omega HealthCare.</p>
            </article>
            <article class="about-pillar-card">
                <span class="about-pillar-card__num">03</span>
                <h3>Off-Campus &amp; Internships</h3>
                <p>Continuous support for off-campus drives, paid pharma marketing internships, clinical research and pharmacovigilance readiness.</p>
            </article>
        </div>
    </div>
</section>
