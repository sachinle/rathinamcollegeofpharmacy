@php
    $eventsTable = $researchTables[0] ?? ['headers' => ['S.NO', 'DATE', 'TITLE', 'ATTACHMENTS'], 'rows' => [], 'years' => []];
    $totalEvents = count($eventsTable['rows']);
    $eventYears = $eventsTable['years'];
    $yearSpan = count($eventYears) > 1 ? end($eventYears) . '–' . reset($eventYears) : ($eventYears[0] ?? '2023–2026');
@endphp

{{-- Sticky On-Page Section Sub-Nav --}}
<nav class="section-nav" aria-label="Events page sections" data-section-nav>
    <div class="container-site section-nav__inner">
        <a class="is-active" href="#events-register">Campus Events</a>
        <a href="#campus-spirit">Celebrations &amp; Outreach</a>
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
                <p class="eyebrow eyebrow--light">Student Life &amp; Celebrations</p>
                <h1 id="page-title">Campus Events</h1>
                <p class="page-hero__lead">Explore annual sports meets, cultural festivals, World Pharmacist Day celebrations, awareness drives and community health camps at Rathinam College of Pharmacy.</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="#events-register">Browse Events</a>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'infrastructure') }}">Explore Infrastructure</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('images/campus-life.jpg') }}" alt="Campus events and celebrations at Rathinam College of Pharmacy" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats">
            <div>
                <strong>{{ str_pad((string) $totalEvents, 2, '0', STR_PAD_LEFT) }}</strong>
                <span>Recorded campus events</span>
            </div>
            <div>
                <strong>{{ $yearSpan }}</strong>
                <span>Academic years</span>
            </div>
            <div>
                <strong>Cultural &amp; Sports</strong>
                <span>Pharma Wars, Anugraha &amp; festivals</span>
            </div>
            <div>
                <strong>PDF Reports</strong>
                <span>Verified event highlights</span>
            </div>
        </div>
    </div>
</section>

{{-- 1. Year-Filterable Campus Events Table --}}
<section class="section" id="events-register" aria-labelledby="events-register-title" data-sortable-table data-unit-label="campus events">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Event Archive</p>
                <h2 class="section-heading__title" id="events-register-title">Campus Events &amp; Celebrations</h2>
            </div>
            <div class="section-bar__aside">
                <p>Filter by year to browse sports meets, festivals, World Pharmacist Day and outreach reports.</p>
            </div>
        </div>

        @if (count($eventYears) > 1)
            <div class="faculty-controls faculty-controls--compact">
                <div class="faculty-filter-pills" role="group" aria-label="Filter events by year">
                    <button class="faculty-pill is-active" type="button" data-table-filter="all" aria-pressed="true">
                        All Years <span>{{ $totalEvents }}</span>
                    </button>
                    @foreach ($eventYears as $year)
                        <button class="faculty-pill" type="button" data-table-filter="{{ $year }}" aria-pressed="false">
                            {{ $year }}
                        </button>
                    @endforeach
                </div>
            </div>

            <p class="faculty-status" data-table-status aria-live="polite">Showing all {{ $totalEvents }} campus events</p>
        @endif

        <div class="roster-table-wrap" tabindex="0" role="region" aria-label="Campus events register">
            <table class="roster-table">
                <thead>
                    <tr>
                        @foreach ($eventsTable['headers'] as $header)
                            <th>{{ $header }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($eventsTable['rows'] as $row)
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

        <p class="faculty-empty" data-table-empty hidden>No campus events recorded for this year.</p>
    </div>
</section>

{{-- 2. Dark Ocean-Teal Campus Life Pillars --}}
<section class="section section--panel section--teal-dark" id="campus-spirit" aria-labelledby="campus-spirit-title">
    <div class="panel-inset">
        <div class="section-bar section-bar--light">
            <div>
                <p class="eyebrow eyebrow--light">Beyond Classrooms</p>
                <h2 class="section-heading__title section-heading__title--light" id="campus-spirit-title">Celebrations, Sports &amp; Community Service</h2>
            </div>
            <div class="section-bar__aside section-bar__aside--light">
                <p>Holistic development through cultural festivals, athletic competitions and public health awareness initiatives.</p>
            </div>
        </div>

        <div class="about-pillars__grid">
            <article class="about-pillar-card">
                <span class="about-pillar-card__num">01</span>
                <h3>Cultural Festivals &amp; Anugraha</h3>
                <p>Fresher’s Day, Pongal, Diwali, Onam, Christmas and Anugraha bring students and faculty together in celebration.</p>
            </article>
            <article class="about-pillar-card about-pillar-card--featured">
                <span class="about-pillar-card__num">02</span>
                <h3>Pharma Wars &amp; Sports</h3>
                <p>Annual sports meets and inter-collegiate athletics building teamwork, resilience and campus spirit.</p>
            </article>
            <article class="about-pillar-card">
                <span class="about-pillar-card__num">03</span>
                <h3>Public Health &amp; Pharmacist Day</h3>
                <p>World Pharmacist Day, AIDS awareness pledges, yoga drives and free community medical camps.</p>
            </article>
        </div>
    </div>
</section>
