@php
    $metaMap = [
        'publications' => [
            'eyebrow' => 'Research Output · Journals, Books & Chapters',
            'heading' => 'Research Publications',
            'lead' => 'Peer-reviewed journal articles, published pharmacy textbooks and book chapters authored by faculty members of Rathinam College of Pharmacy.',
            'image' => asset('media/9b572a8f75-analysis.jpg'),
            'unit' => 'publications',
            'tableTitles' => [
                ['id' => 'journal-publications', 'eyebrow' => 'Peer-Reviewed Journals', 'title' => 'Journal Publications'],
                ['id' => 'books-published', 'eyebrow' => 'Textbooks & Monographs', 'title' => 'Books Published'],
                ['id' => 'book-chapters', 'eyebrow' => 'Edited Volumes', 'title' => 'Book Chapters'],
            ],
        ],
        'grants' => [
            'eyebrow' => 'Sponsored Research & Funding',
            'heading' => 'Research Grants & Sponsored Seminars',
            'lead' => 'Funded research consultancy projects, international seminars and national symposia supported by AIC RAISE and academic sponsors.',
            'image' => asset('images/research-lab.jpg'),
            'unit' => 'grants',
            'tableTitles' => [
                ['id' => 'records-section', 'eyebrow' => 'Funded Initiatives', 'title' => 'Sanctioned Grants & Sponsored Programmes'],
            ],
        ],
        'patents' => [
            'eyebrow' => 'Intellectual Property & Innovation',
            'heading' => 'Patents Filed & Published',
            'lead' => 'Pharmaceutical formulations, AI-assisted drug delivery devices and scientific instrumentation patents contributed by our faculty.',
            'image' => asset('media/dc592e424a-pharmaceutics.jpg'),
            'unit' => 'patents',
            'tableTitles' => [
                ['id' => 'records-section', 'eyebrow' => 'IP Register', 'title' => 'Faculty Patent Filings'],
            ],
        ],
        'seminar-conference-workshop-conducted' => [
            'eyebrow' => 'Campus Academic Events',
            'heading' => 'Seminars, Conferences & Workshops Conducted',
            'lead' => 'Technical workshops, summer laboratory training programmes, national seminars and guest lectures organized on campus at Rathinam College of Pharmacy.',
            'image' => asset('images/campus-life.jpg'),
            'unit' => 'events',
            'tableTitles' => [
                ['id' => 'records-section', 'eyebrow' => 'Activities Register', 'title' => 'Seminars, Conferences & Workshops Conducted'],
            ],
        ],
        'seminar-conference-attended-presented' => [
            'eyebrow' => 'External Participation & Presentations',
            'heading' => 'Seminars & Conferences Attended / Presented',
            'lead' => 'National seminars, leadership programmes, inter-college fests, ideathons and scientific conferences attended and presented by RPH faculty and students.',
            'image' => asset('images/college-feature.jpg'),
            'unit' => 'records',
            'tableTitles' => [
                ['id' => 'records-section', 'eyebrow' => 'Participation Register', 'title' => 'Conferences Attended & Papers Presented'],
            ],
        ],
        'awards' => [
            'eyebrow' => 'Merit & Competition Honours',
            'heading' => 'Awards & Recognitions',
            'lead' => 'Competition prizes, model exhibition honours and e-poster awards earned by Rathinam College of Pharmacy students and faculty.',
            'image' => asset('images/campus-students.png'),
            'unit' => 'awards',
            'tableTitles' => [
                ['id' => 'records-section', 'eyebrow' => 'Honours Register', 'title' => 'Awards & Distinctions'],
            ],
        ],
        'achievements' => [
            'eyebrow' => 'Campus Milestones & Wins',
            'heading' => 'Student & Faculty Achievements',
            'lead' => 'Celebrating national contest victories, cash prizes, inter-college trophies and pharmaceutical innovation achievements.',
            'image' => asset('media/064d5f435a-III-SEM-TOPPERS-MARCH-2026.jpeg'),
            'unit' => 'achievements',
            'tableTitles' => [
                ['id' => 'records-section', 'eyebrow' => 'Achievements Register', 'title' => 'Recorded Achievements'],
            ],
        ],
        'certificate-course-faculty' => [
            'eyebrow' => 'Faculty Upskilling · NPTEL & Skill India',
            'heading' => 'Faculty Certificate Courses',
            'lead' => 'NPTEL, SWAYAM, NCVET and specialized pharmaceutical training certifications completed by faculty members.',
            'image' => asset('media/7f91464be8-TECHNOLOGY-LABORATORIES2.jpg'),
            'unit' => 'certificates',
            'tableTitles' => [
                ['id' => 'records-section', 'eyebrow' => 'Certification Register', 'title' => 'Faculty Certifications'],
            ],
        ],
        'certificate-course-student' => [
            'eyebrow' => 'Student Upskilling · NPTEL & SWAYAM',
            'heading' => 'Student Certificate Courses',
            'lead' => 'Value-added NPTEL, SWAYAM and skill development certifications completed by B. Pharmacy students alongside their university curriculum.',
            'image' => asset('images/pharmacy-course.jpg'),
            'unit' => 'certificates',
            'tableTitles' => [
                ['id' => 'records-section', 'eyebrow' => 'Certification Register', 'title' => 'Student Certifications'],
            ],
        ],
        'resource-persons' => [
            'eyebrow' => 'Academic Outreach & Invited Talks',
            'heading' => 'Invited Resource Persons',
            'lead' => 'Keynote talks, guest lectures and technical sessions delivered by Rathinam College of Pharmacy leadership and faculty at external universities and colleges.',
            'image' => asset('media/90ee4ad4fd-PRINCIPAL-PHOTO.jpeg'),
            'unit' => 'sessions',
            'tableTitles' => [
                ['id' => 'records-section', 'eyebrow' => 'Outreach Register', 'title' => 'Invited Lectures & Resource Person Sessions'],
            ],
        ],
        'industrial-visit' => [
            'eyebrow' => 'Industry Connect & Practical Exposure',
            'heading' => 'Industrial Visits',
            'lead' => 'Curated pharmaceutical and life-science plant visits connecting B. Pharmacy students directly with real-world manufacturing and quality environments.',
            'image' => asset('images/campus-building.jpg'),
            'unit' => 'industrial visits',
            'tableTitles' => [
                ['id' => 'records-section', 'eyebrow' => 'Visit Register', 'title' => 'Recorded Industrial Visits'],
            ],
        ],
    ];

    $meta = $metaMap[$page['slug']] ?? [
        'eyebrow' => 'Research & Innovation',
        'heading' => $page['title'],
        'lead' => 'Verified academic and research records at Rathinam College of Pharmacy, Coimbatore.',
        'image' => asset('images/research-lab.jpg'),
        'unit' => 'records',
        'tableTitles' => [
            ['id' => 'records-section', 'eyebrow' => 'Official Register', 'title' => $page['title']],
        ],
    ];

    $totalRecords = collect($researchTables)->sum(fn (array $t): int => count($t['rows']));
    $allYears = collect($researchTables)->flatMap(fn (array $t): array => $t['years'])->unique()->sortDesc()->values();
    $yearSpan = $allYears->count() > 1
        ? $allYears->last() . '–' . $allYears->first()
        : ($allYears->first() ?? '2023–2026');
    $hasMultipleTables = count($researchTables) > 1;
@endphp

{{-- Sticky On-Page Section Sub-Nav (Shown only for multi-table pages like Publications) --}}
@if ($hasMultipleTables)
    <nav class="section-nav" aria-label="{{ $meta['heading'] }} sections" data-section-nav>
        <div class="container-site section-nav__inner">
            @foreach ($researchTables as $tIndex => $tableData)
                @php
                    $tMeta = $meta['tableTitles'][$tIndex] ?? ['id' => 'records-section-' . $tIndex, 'title' => 'Section ' . ($tIndex + 1)];
                @endphp
                <a class="{{ $tIndex === 0 ? 'is-active' : '' }}" href="#{{ $tMeta['id'] }}">{{ $tMeta['title'] }}</a>
            @endforeach
        </div>
    </nav>
@endif

{{-- Dark Ocean-Teal Inset Hero + 4-Column Stats Bar --}}
<section class="page-hero" aria-labelledby="page-title">
    <div class="page-hero__panel">
        <div class="page-hero__grid">
            <div class="page-hero__copy">
                <nav class="breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('pages.show', 'research') }}">Research</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">{{ $page['title'] }}</span>
                </nav>
                <p class="eyebrow eyebrow--light">{{ $meta['eyebrow'] }} · {{ $page['title'] }}</p>
                <h1 id="page-title">{{ $meta['heading'] }}</h1>
                <p class="page-hero__lead">{{ $meta['lead'] }}</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="#{{ $meta['tableTitles'][0]['id'] ?? 'records-section' }}">View Records</a>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'research') }}">Research &amp; Development</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ $meta['image'] }}" alt="{{ $meta['heading'] }} at Rathinam College of Pharmacy" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats">
            <div>
                <strong>{{ str_pad((string) $totalRecords, 2, '0', STR_PAD_LEFT) }}</strong>
                <span>Verified {{ $meta['unit'] }}</span>
            </div>
            <div>
                <strong>{{ $yearSpan }}</strong>
                <span>Academic span</span>
            </div>
            <div>
                <strong>RPH R&amp;D</strong>
                <span>Departmental documentation</span>
            </div>
            <div>
                <strong>PDF / Proof</strong>
                <span>Downloadable certificates &amp; records</span>
            </div>
        </div>
    </div>
</section>

{{-- Parsed Data Table Sections --}}
@foreach ($researchTables as $tIndex => $tableData)
    @php
        $tMeta = $meta['tableTitles'][$tIndex] ?? [
            'id' => 'records-section-' . $tIndex,
            'eyebrow' => 'Official Register',
            'title' => $meta['heading'],
        ];
        $tableYears = $tableData['years'];
        $showYearFilter = count($tableYears) > 1;
        $isTintedBand = $tIndex % 2 === 1;
    @endphp

    <section
        class="section {{ $isTintedBand ? 'section--tint' : '' }}"
        id="{{ $tMeta['id'] }}"
        aria-labelledby="{{ $tMeta['id'] }}-title"
        @if ($showYearFilter) data-sortable-table data-unit-label="{{ $meta['unit'] }}" @endif
    >
        <div class="container-site">
            <div class="section-bar">
                <div>
                    <p class="eyebrow">{{ $tMeta['eyebrow'] }}</p>
                    <h2 class="section-heading__title" id="{{ $tMeta['id'] }}-title">{{ $tMeta['title'] }}</h2>
                </div>
                <div class="section-bar__aside">
                    <p>{{ count($tableData['rows']) }} verified {{ count($tableData['rows']) === 1 ? 'entry' : 'entries' }} with official supporting documents.</p>
                </div>
            </div>

            @if ($showYearFilter)
                <div class="faculty-controls faculty-controls--compact">
                    <div class="faculty-filter-pills" role="group" aria-label="Filter {{ $tMeta['title'] }} by year">
                        <button class="faculty-pill is-active" type="button" data-table-filter="all" aria-pressed="true">
                            All Years <span>{{ count($tableData['rows']) }}</span>
                        </button>
                        @foreach ($tableYears as $year)
                            <button class="faculty-pill" type="button" data-table-filter="{{ $year }}" aria-pressed="false">
                                {{ $year }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <p class="faculty-status" data-table-status aria-live="polite">Showing all {{ count($tableData['rows']) }} {{ $meta['unit'] }}</p>
            @endif

            <div class="roster-table-wrap" tabindex="0" role="region" aria-label="{{ $tMeta['title'] }} table">
                @php
                    $firstColHeader = trim($tableData['headers'][0] ?? '');
                    $firstColIsSno = $firstColHeader === ''
                        || (bool) preg_match('/^(s[ilr]?\.?\s*no\.?|no\.?|#)$/i', $firstColHeader)
                        || (count($tableData['rows']) > 0 && collect($tableData['rows'])->every(
                            fn (array $r): bool => (bool) preg_match('/^\d+\.?$/', trim($r['cells'][0]['text'] ?? ''))
                        ));
                @endphp
                <table class="roster-table">
                    @if ($tableData['headers'] !== [])
                        <thead>
                            <tr>
                                @foreach ($tableData['headers'] as $hIndex => $header)
                                    <th>{{ ($hIndex === 0 && $firstColIsSno) ? 'S.No' : $header }}</th>
                                @endforeach
                            </tr>
                        </thead>
                    @endif
                    <tbody>
                        @foreach ($tableData['rows'] as $row)
                            <tr
                                @if ($showYearFilter)
                                    data-table-row
                                    data-filter-value="{{ $row['year'] }}"
                                @endif
                            >
                                @foreach ($row['cells'] as $cIndex => $cell)
                                    @if ($cIndex === 0 && $firstColIsSno)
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

            @if ($showYearFilter)
                <p class="faculty-empty" data-table-empty hidden>No {{ $meta['unit'] }} recorded for this year.</p>
            @endif
        </div>
    </section>
@endforeach

{{-- Dark Ocean-Teal Back-to-Research Hub Inset Panel --}}
<section class="section section--panel section--teal-dark" aria-labelledby="research-hub-bridge-title">
    <div class="panel-inset">
        <div class="university-banner">
            <div>
                <p class="eyebrow eyebrow--light">RPH Research &amp; Innovation</p>
                <h2 class="section-heading__title section-heading__title--light" id="research-hub-bridge-title">Explore More Research &amp; Academic Records</h2>
                <p class="university-banner__text">Return to the Research &amp; Development hub to browse publications, patents, grants, seminars, university toppers and faculty development programmes.</p>
            </div>
            <div class="university-banner__actions">
                <a class="button button--white" href="{{ route('pages.show', 'research') }}">
                    Research &amp; Development Hub
                </a>
                <a class="button button--outline-light" href="{{ route('pages.show', 'publications') }}">
                    Publications
                </a>
            </div>
        </div>
    </div>
</section>
