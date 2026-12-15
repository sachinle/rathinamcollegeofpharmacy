@extends('layouts.app')

@section('title', $page['title'].' | Rathinam College of Pharmacy')

@section('description', 'Explore '.$page['title'].' at Rathinam College of Pharmacy, Coimbatore.')

@section('content')
    @php
        $departmentSlugs = [
            'pharmacognosy',
            'pharmacology',
            'pharmaceutics',
            'pharmacy-practice',
            'pharmaceutical-chemistry',
        ];

        $researchRegisterSlugs = [
            'publications',
            'grants',
            'patents',
            'seminar-conference-workshop-conducted',
            'seminar-conference-attended-presented',
            'certificate-course-faculty',
            'certificate-course-student',
            'resource-persons',
            'industrial-visit',
        ];
    @endphp

    @if ($page['slug'] === 'about-us')
        @include('pages.about-us')
    @elseif ($page['slug'] === 'contact-us')
        @include('pages.contact-us')
    @elseif ($page['slug'] === 'affiliation')
        @include('pages.affiliation')
    @elseif ($page['slug'] === 'faculty-details')
        @include('pages.faculty-details')
    @elseif ($page['slug'] === 'academics')
        @include('pages.academics')
    @elseif ($page['slug'] === 'departments')
        @include('pages.departments')
    @elseif (in_array($page['slug'], $departmentSlugs, true))
        @include('pages.department-detail')
    @elseif ($page['slug'] === 'research')
        @include('pages.research')
    @elseif ($page['slug'] === 'university-toppers')
        @include('pages.university-toppers')
    @elseif (in_array($page['slug'], ['awards', 'achievements'], true))
        @include('pages.awards-achievements')
    @elseif (in_array($page['slug'], $researchRegisterSlugs, true))
        @include('pages.research-register')
    @elseif ($page['slug'] === 'fdp')
        @include('pages.fdp')
    @elseif ($page['slug'] === 'infrastructure')
        @include('pages.infrastructure')
    @elseif ($page['slug'] === 'events')
        @include('pages.events')
    @elseif ($page['slug'] === 'placements')
        @include('pages.placements')
    @elseif ($page['slug'] === 'careers')
        @include('pages.careers')
    @elseif ($page['slug'] === 'results')
        @include('pages.results')
    @elseif ($page['slug'] === 'accreditation')
        @include('pages.accreditation')
    @elseif ($page['slug'] === 'mou')
        @include('pages.mou')
    @elseif ($page['slug'] === 'practical-manuals')
        @include('pages.practical-manuals')
    @elseif ($page['slug'] === 'r-connect')
        @include('pages.r-connect')
    @elseif ($page['slug'] === 'admission')
        @include('pages.admission')
    @elseif (in_array($page['slug'], ['registration-form-5', 'feedback-form'], true))
        @include('pages.alumni')
    @else
        <section class="page-hero" aria-labelledby="page-title">
            <div class="page-hero__panel">
                <div class="page-hero__grid">
                    <div class="page-hero__copy">
                        <nav class="breadcrumbs" aria-label="Breadcrumb">
                            <a href="{{ route('home') }}">Home</a>
                            <span aria-hidden="true">/</span>
                            <span aria-current="page">{{ $page['title'] }}</span>
                        </nav>
                        <p class="eyebrow eyebrow--light">Rathinam College of Pharmacy</p>
                        <h1 id="page-title">{{ $page['title'] }}</h1>
                        <p class="page-hero__lead">Affiliated with The Tamil Nadu Dr. M.G.R. Medical University · Approved by Pharmacy Council of India (PCI).</p>
                        <div class="page-hero__actions">
                            <button class="button button--white" type="button" data-admissions-open aria-haspopup="dialog" aria-controls="admissions-drawer">
                                Enquire Now
                            </button>
                            <a class="button button--outline-light" href="{{ route('pages.show', 'contact-us') }}">Contact Admissions</a>
                        </div>
                    </div>
                    <div class="page-hero__aside">
                        <img src="{{ asset('images/campus-building.jpg') }}" alt="Rathinam College of Pharmacy campus" loading="lazy">
                    </div>
                </div>
            </div>
        </section>

        <section class="page-content">
            <div class="container-site">
                <article class="source-content">
                    @if ($page['slug'] === 'infrastructure')
                        @include('pages.infrastructure')
                    @elseif ($page['slug'] === 'careers')
                        @include('pages.careers')
                    @else
                        {!! $page['content'] !!}
                    @endif

                    @if ($page['slug'] === 'registration-form-5')
                        @include('pages.forms.alumni-registration')
                    @elseif ($page['slug'] === 'feedback-form')
                        @include('pages.forms.alumni-feedback')
                    @endif
                </article>
            </div>
        </section>
    @endif
@endsection
