@php
    $toppers = [
        [
            'title' => 'V Semester Toppers',
            'batch' => '2025 – 2026',
            'semester' => 'Semester V',
            'image' => asset('media/7e9fa87b5a-V-SEM-TOPPER-MARCH-2026.jpeg'),
        ],
        [
            'title' => 'III Semester Toppers',
            'batch' => '2025 – 2026',
            'semester' => 'Semester III',
            'image' => asset('media/064d5f435a-III-SEM-TOPPERS-MARCH-2026.jpeg'),
        ],
        [
            'title' => 'I Semester Toppers',
            'batch' => '2025 – 2026',
            'semester' => 'Semester I',
            'image' => asset('media/9bb446dacd-I-SEM-CLASS-TOPPERS.jpg'),
        ],
        [
            'title' => 'IV Semester Toppers',
            'batch' => '2024 – 2025',
            'semester' => 'Semester IV',
            'image' => asset('media/9ef4e9a9e9-IV-Semester-2024-2025.jpeg'),
        ],
        [
            'title' => 'III Semester Toppers',
            'batch' => '2024 – 2025',
            'semester' => 'Semester III',
            'image' => asset('media/8ba87b717e-III-Semester-2024-2025-scaled.jpg'),
        ],
        [
            'title' => 'II Semester Toppers',
            'batch' => '2024 – 2025',
            'semester' => 'Semester II',
            'image' => asset('media/a3c7b3eb29-II-Semester-2024-2025.jpeg'),
        ],
        [
            'title' => 'I Semester Toppers',
            'batch' => '2024 – 2025',
            'semester' => 'Semester I',
            'image' => asset('media/c897266fa5-I-Semester-2024-2025.jpeg'),
        ],
        [
            'title' => 'II Semester Toppers',
            'batch' => '2023 – 2024',
            'semester' => 'Semester II',
            'image' => asset('media/1a1e8cfce3-II-Semester-Toppers.jpeg'),
        ],
        [
            'title' => 'I Semester Toppers',
            'batch' => '2023 – 2024',
            'semester' => 'Semester I',
            'image' => asset('media/75c262fa42-I-Semester-Toppers.jpeg'),
        ],
    ];

    $batches = collect($toppers)->pluck('batch')->unique()->values();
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
                <p class="eyebrow eyebrow--light">Academic Distinctions · College Toppers</p>
                <h1 id="page-title">{{ $page['title'] }}</h1>
                <p class="page-hero__lead">Celebrating B. Pharmacy students who achieved top semester honours in examinations conducted by The Tamil Nadu Dr. M.G.R. Medical University.</p>
                <div class="page-hero__actions">
                    <a class="button button--white" href="#toppers-gallery">Browse Toppers</a>
                    <a class="button button--outline-light" href="{{ route('pages.show', 'achievements') }}">Student Achievements</a>
                </div>
            </div>
            <div class="page-hero__aside">
                <img src="{{ asset('media/064d5f435a-III-SEM-TOPPERS-MARCH-2026.jpeg') }}" alt="Rathinam College of Pharmacy University Toppers" fetchpriority="high">
            </div>
        </div>

        <div class="page-hero__stats">
            <div>
                <strong>{{ str_pad((string) count($toppers), 2, '0', STR_PAD_LEFT) }}</strong>
                <span>Semester topper editions</span>
            </div>
            <div>
                <strong>2023–2026</strong>
                <span>Academic years covered</span>
            </div>
            <div>
                <strong>Sem I – V</strong>
                <span>Consistent distinction results</span>
            </div>
            <div>
                <strong>TNMGRMU</strong>
                <span>University examinations</span>
            </div>
        </div>
    </div>
</section>

{{-- Batch-Filterable Toppers Poster Gallery --}}
<section class="section" id="toppers-gallery" aria-labelledby="toppers-gallery-title" data-sortable-table data-unit-label="semester topper boards">
    <div class="container-site">
        <div class="section-bar">
            <div>
                <p class="eyebrow">Roll of Honour</p>
                <h2 class="section-heading__title" id="toppers-gallery-title">Semester-Wise University Toppers</h2>
            </div>
            <div class="section-bar__aside">
                <p>Filter by academic year or open any honour board to view the full-resolution poster.</p>
            </div>
        </div>

        <div class="faculty-controls faculty-controls--compact">
            <div class="faculty-filter-pills" role="group" aria-label="Filter toppers by academic year">
                <button class="faculty-pill is-active" type="button" data-table-filter="all" aria-pressed="true">
                    All Years <span>{{ count($toppers) }}</span>
                </button>
                @foreach ($batches as $batch)
                    <button class="faculty-pill" type="button" data-table-filter="{{ strtolower($batch) }}" aria-pressed="false">
                        {{ $batch }}
                    </button>
                @endforeach
            </div>
        </div>

        <p class="faculty-status" data-table-status aria-live="polite">Showing all {{ count($toppers) }} semester topper boards</p>

        <div class="toppers-grid">
            @foreach ($toppers as $item)
                <article class="topper-card" data-table-row data-filter-value="{{ strtolower($item['batch']) }}">
                    <a
                        class="topper-card__media"
                        href="{{ $item['image'] }}"
                        data-lightbox-trigger
                        data-lightbox-src="{{ $item['image'] }}"
                        data-lightbox-title="{{ $item['title'] }} ({{ $item['batch'] }})"
                        data-lightbox-group="toppers"
                        aria-label="Open {{ $item['title'] }} ({{ $item['batch'] }}) full poster"
                    >
                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }} — {{ $item['batch'] }}" loading="lazy">
                    </a>
                    <div class="topper-card__body">
                        <span class="topper-card__batch">{{ $item['batch'] }}</span>
                        <h3>{{ $item['title'] }}</h3>
                        <div class="topper-card__footer">
                            <span>{{ $item['semester'] }}</span>
                            <a
                                class="roster-table__link"
                                href="{{ $item['image'] }}"
                                data-lightbox-trigger
                                data-lightbox-src="{{ $item['image'] }}"
                                data-lightbox-title="{{ $item['title'] }} ({{ $item['batch'] }})"
                                data-lightbox-group="toppers"
                            >
                                View Poster
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <p class="faculty-empty" data-table-empty hidden>No topper boards found for this academic year.</p>
    </div>
</section>
