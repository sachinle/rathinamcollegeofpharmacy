@php
    $records = [
        [
            'sno' => '01',
            'year' => '2026',
            'type' => 'Reels Challenge',
            'title' => 'India’s First Post Biometric Reels Challenge',
            'recipients' => [
                ['label' => 'Winners (Cash Prize · ₹10,000)', 'names' => 'Ms. Santhiya S, Mr. Shreeram S, Ms. Sanjitha R, Ms. Valarmathi K'],
            ],
            'place' => 'THIRDBIOME Healthcare Pvt. Ltd.',
            'date' => '26.03.2026',
            'pdf' => 'https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/Indias-First-Post-Biotic-1.pdf',
        ],
        [
            'sno' => '02',
            'year' => '2026',
            'type' => 'Short Film Contest',
            'title' => 'SARVAM 2026 – Inter College Fest',
            'recipients' => [
                ['label' => 'Winner (Cash Prize · ₹10,000)', 'names' => 'Mr. Sunilkumar M. P.'],
            ],
            'place' => 'Easa College of Engineering and Technology',
            'date' => '26.03.2026',
            'pdf' => 'https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/Sarvam-2026-Inter-College-Fest-1.pdf',
        ],
        [
            'sno' => '03',
            'year' => '2025',
            'type' => 'National Level Seminar',
            'title' => 'Artificial Intelligence in Drug Discovery and Healthcare',
            'recipients' => [
                ['label' => '2nd Prize · Faculty: Dr. C. Buvana', 'names' => 'Ms. Sathiya Sri, Mr. Veera Ganesh Varun, Mr. Surya'],
                ['label' => '3rd Prize · Faculty: Mr. CH. Venkat Subbarao Choudary', 'names' => 'Ms. Dharani P, Ms. Santhiya'],
            ],
            'place' => 'Rathinam College of Pharmacy, Coimbatore',
            'date' => '15.03.2025',
            'pdf' => 'https://rathinamcollegeofpharmacy.com/wp-content/uploads/2025/03/3.AI-E-poster.pdf',
        ],
        [
            'sno' => '04',
            'year' => '2025',
            'type' => 'Model Exhibit Competition',
            'title' => 'Solid Model Exhibit Competition',
            'recipients' => [
                ['label' => 'Faculty: Mrs. S. Malathi & Mr. S. Faisul Rahman', 'names' => 'Ms. Swathi S, Ms. Rousha Begum S, Ms. Kousalya M'],
            ],
            'place' => 'Ennam College of Pharmacy, Coimbatore',
            'date' => '06.02.2025 – 07.02.2025',
            'pdf' => 'https://rathinamcollegeofpharmacy.com/wp-content/uploads/2025/03/2.Soli-model-exhibition-competition-.pdf',
        ],
        [
            'sno' => '05',
            'year' => '2023',
            'type' => 'National Level Seminar',
            'title' => 'Current Trends in Nano-Based Drug Delivery Research',
            'recipients' => [
                ['label' => '2nd Prize · Faculty: Dr. C. Buvana, Mrs. S. Malathi & Mrs. Hardha B', 'names' => 'Ms. Santhiya'],
            ],
            'place' => 'Sree Abirami College of Pharmacy, Coimbatore',
            'date' => '09.12.2023',
            'pdf' => 'https://rathinamcollegeofpharmacy.com/wp-content/uploads/2025/03/1.-SANTHIYA.pdf',
        ],
    ];

    $years = collect($records)->pluck('year')->unique()->values();
@endphp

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
                <p class="eyebrow eyebrow--light">Honours, Prizes &amp; Milestones · {{ $page['title'] }}</p>
                <h1 id="page-title">Awards &amp; Achievements</h1>
                <p class="page-hero__lead">Celebrating competition prizes, national seminar awards, model exhibition honours and cash-prize victories earned by Rathinam College of Pharmacy students and faculty.</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="#awards-achievements-table">View Honours</a>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'university-toppers') }}">University Toppers</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('media/064d5f435a-III-SEM-TOPPERS-MARCH-2026.jpeg') }}" alt="Student awards and achievements at Rathinam College of Pharmacy" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats">
            <div>
                <strong>{{ str_pad((string) count($records), 2, '0', STR_PAD_LEFT) }}</strong>
                <span>Verified awards &amp; wins</span>
            </div>
            <div>
                <strong>₹20,000</strong>
                <span>Cash prizes won in 2026</span>
            </div>
            <div>
                <strong>2023–2026</strong>
                <span>Continuous student honours</span>
            </div>
            <div>
                <strong>PDF Proof</strong>
                <span>Verified event certificates</span>
            </div>
        </div>
    </div>
</section>

{{-- Merged Awards & Achievements Filterable Table --}}
<section class="section" id="awards-achievements-table" aria-labelledby="awards-achievements-heading" data-sortable-table data-unit-label="awards &amp; achievements">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Roll of Distinction</p>
                <h2 class="section-heading__title" id="awards-achievements-heading">Student &amp; Faculty Awards &amp; Achievements</h2>
            </div>
            <div class="section-bar__aside">
                <p>Unified register combining national seminar prizes, model exhibitions and inter-college competition wins.</p>
            </div>
        </div>

        <div class="faculty-controls faculty-controls--compact">
            <div class="faculty-filter-pills" role="group" aria-label="Filter awards and achievements by year">
                <button class="faculty-pill is-active" type="button" data-table-filter="all" aria-pressed="true">
                    All Years <span>{{ count($records) }}</span>
                </button>
                @foreach ($years as $year)
                    <button class="faculty-pill" type="button" data-table-filter="{{ $year }}" aria-pressed="false">
                        {{ $year }}
                    </button>
                @endforeach
            </div>
        </div>

        <p class="faculty-status" data-table-status aria-live="polite">Showing all {{ count($records) }} awards &amp; achievements</p>

        <div class="roster-table-wrap" tabindex="0" role="region" aria-label="Awards and achievements register">
            <table class="roster-table roster-table--balanced">
                <thead>
                    <tr>
                        <th style="width: 4.2rem;">S.No</th>
                        <th style="width: 11rem;">Activity</th>
                        <th style="width: 17rem;">Event Title</th>
                        <th>Awardees &amp; Faculty Mentors</th>
                        <th style="width: 14rem;">Venue / Organiser</th>
                        <th style="width: 8.5rem;">Date</th>
                        <th style="width: 7.8rem;">Proof</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($records as $item)
                        <tr data-table-row data-filter-value="{{ $item['year'] }}">
                            <td class="roster-table__sno" data-table-sno>{{ $loop->iteration }}</td>
                            <td><span class="roster-dept-pill">{{ $item['type'] }}</span></td>
                            <td><strong class="roster-name">{{ $item['title'] }}</strong></td>
                            <td>
                                <div class="awardee-stack">
                                    @foreach ($item['recipients'] as $group)
                                        <div class="awardee-group">
                                            <strong>{{ $group['names'] }}</strong>
                                            <small>{{ $group['label'] }}</small>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td>{{ $item['place'] }}</td>
                            <td><span class="roster-date">{{ $item['date'] }}</span></td>
                            <td>
                                <a class="roster-table__link" href="{{ $item['pdf'] }}" target="_blank" rel="noopener noreferrer">
                                    View PDF
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="faculty-empty" data-table-empty hidden>No awards or achievements recorded for this year.</p>
    </div>
</section>
