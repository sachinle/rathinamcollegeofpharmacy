<?php

return [
    'form_recipient' => env('COLLEGE_FORM_RECIPIENT', 'admission@rathinam.in'),
    'alumni_form_recipient' => env('ALUMNI_FORM_RECIPIENT', 'principal.rph@rathinam.in'),

    'navigation' => [
        [
            'label' => 'Home',
            'route' => 'home',
        ],
        [
            'label' => 'About Us',
            'slug' => 'about-us',
        ],
        [
            'label' => 'Academics',
            'slug' => 'academics',
            'intro' => 'A 4-year PCI-compliant B. Pharmacy curriculum supported by experienced faculty, academic calendars, newsletters and practical laboratory manuals.',
            'columns' => [
                [
                    'heading' => 'Programme & Resources',
                    'links' => [
                        ['label' => 'B. Pharmacy Programme', 'slug' => 'academics'],
                        ['label' => 'Faculty Details', 'slug' => 'faculty-details'],
                        [
                            'label' => 'Academic Calendar',
                            'url' => 'https://rathinamcollegeofpharmacy.com/wp-content/uploads/2025/01/ACADEMIC-CALENDAR-RPh-2025-Jan-to-Account.xlsx',
                            'external' => true,
                        ],
                        [
                            'label' => 'Students Admission Details',
                            'url' => 'https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/Admission-details-Rathinam-college-of-pharmacy.pdf',
                            'external' => true,
                        ],
                    ],
                ],
                [
                    'heading' => 'Publications & Manuals',
                    'links' => [
                        ['label' => 'R-Connect Newsletters', 'slug' => 'r-connect'],
                        ['label' => 'Rathinam Med (2025)', 'slug' => 'r-connect', 'anchor' => 'rathinam-med'],
                        ['label' => 'University Practical Manuals (I–VI Sem)', 'slug' => 'practical-manuals', 'anchor' => 'university-practical'],
                        ['label' => 'Non-University Practical', 'slug' => 'practical-manuals', 'anchor' => 'non-university-practical'],
                    ],
                ],
            ],
            'feature' => [
                'image' => 'images/pharmacy-course.jpg',
                'title' => 'Bachelor of Pharmacy (B. Pharmacy)',
                'text' => '4-year full-time undergraduate degree with 60 approved seats and modern laboratory training.',
                'cta' => 'Explore Academics',
                'slug' => 'academics',
            ],
        ],
        [
            'label' => 'Departments',
            'slug' => 'departments',
            'layout' => 'grouped',
            'groupHeading' => 'Departments',
            'intro' => 'Five specialised pharmaceutical science departments dedicated to formulation, pharmacology, chemistry, pharmacognosy and clinical practice.',
            'columns' => [
                [
                    'heading' => 'Departments',
                    'links' => [
                        ['label' => 'Pharmacognosy', 'slug' => 'pharmacognosy'],
                        ['label' => 'Pharmacology', 'slug' => 'pharmacology'],
                        ['label' => 'Pharmaceutics', 'slug' => 'pharmaceutics'],
                    ],
                ],
                [
                    'heading' => 'Specialisations',
                    'links' => [
                        ['label' => 'Pharmacy Practice', 'slug' => 'pharmacy-practice'],
                        ['label' => 'Pharmaceutical Chemistry', 'slug' => 'pharmaceutical-chemistry'],
                        ['label' => 'All Five Departments', 'slug' => 'departments'],
                    ],
                ],
            ],
            'feature' => [
                'image' => 'images/departments/pharmaceutics.jpg',
                'title' => 'Five Core Laboratories',
                'text' => 'Purpose-built pharmaceutical labs aligned with PCI norms and Dr. M.G.R. Medical University syllabi.',
                'cta' => 'Explore Departments',
                'slug' => 'departments',
            ],
        ],
        [
            'label' => 'Alumni',
            'intro' => 'Stay connected with Rathinam College of Pharmacy, share your career progress and contribute feedback for upcoming cohorts.',
            'columns' => [
                [
                    'heading' => 'Alumni Forms',
                    'links' => [
                        ['label' => 'Registration Form', 'slug' => 'registration-form-5'],
                        ['label' => 'Feedback Form', 'slug' => 'feedback-form'],
                    ],
                ],
                [
                    'heading' => 'Community',
                    'links' => [
                        ['label' => 'College Toppers', 'slug' => 'university-toppers'],
                        ['label' => 'R-Connect Newsletters', 'slug' => 'r-connect'],
                    ],
                ],
            ],
            'feature' => [
                'image' => 'images/college-feature.jpg',
                'title' => 'RPH Alumni Community',
                'text' => 'Join graduates advancing healthcare, clinical pharmacy and pharmaceutical manufacturing.',
                'cta' => 'Alumni Registration',
                'slug' => 'registration-form-5',
            ],
        ],
        [
            'label' => 'Results',
            'slug' => 'results',
            'intro' => 'Access TNMGRMU university examination results, official semester result galleys and our college topper honours.',
            'columns' => [
                [
                    'heading' => 'Portals & Honours',
                    'links' => [
                        [
                            'label' => 'University Results Portal',
                            'url' => 'https://cms2results.tnmgrmuexam.ac.in/#/ExamResult',
                            'external' => true,
                        ],
                        ['label' => 'University Result Galley (All PDFs)', 'slug' => 'results', 'anchor' => 'result-galley'],
                        ['label' => 'College Toppers', 'slug' => 'university-toppers'],
                    ],
                ],
                [
                    'heading' => 'Recent Result Galleys',
                    'links' => [
                        [
                            'label' => 'I – Semester Results (March 2026)',
                            'url' => 'https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/07/FIRST-SEM-B.PHARM-RESULT-MARCH-2026-SESSION.pdf',
                            'external' => true,
                        ],
                        [
                            'label' => 'III – Semester Results (March 2026)',
                            'url' => 'https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/07/B.Pharm-III-sem-results-March-2026.pdf',
                            'external' => true,
                        ],
                        [
                            'label' => 'III – Semester LE (March 2026)',
                            'url' => 'https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/07/B.pharm-III-sem-LE-Results-Mar2026.pdf',
                            'external' => true,
                        ],
                        [
                            'label' => 'V – Semester Results (March 2026)',
                            'url' => 'https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/07/V-Sem-March-2026.pdf',
                            'external' => true,
                        ],
                    ],
                ],
            ],
            'feature' => [
                'image' => 'images/pharmacy-learning.png',
                'title' => 'University Result Galley',
                'text' => 'Download all 11 official B. Pharmacy semester result galleys from March 2024 to March 2026.',
                'cta' => 'View All Results',
                'slug' => 'results',
            ],
        ],
        [
            'label' => 'Accreditation',
            'slug' => 'accreditation',
            'intro' => 'Institutional quality benchmarks, Ministry of Education IIC innovation records, NIRF/NAAC readiness and statutory approvals.',
            'columns' => [
                [
                    'heading' => 'IIC & Quality',
                    'links' => [
                        ['label' => 'Accreditation Overview', 'slug' => 'accreditation'],
                        [
                            'label' => 'IIC Establishment Certificate',
                            'url' => 'https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/IIC-EstablismentCertificate.pdf',
                            'external' => true,
                        ],
                        [
                            'label' => 'IIC 7.0 Annual Report',
                            'url' => 'https://rathinamcollegeofpharmacy.com/wp-content/uploads/2026/03/IIC-7.0-Report.pdf',
                            'external' => true,
                        ],
                    ],
                ],
                [
                    'heading' => 'Frameworks & Approvals',
                    'links' => [
                        ['label' => 'NIRF Disclosures', 'slug' => 'accreditation', 'anchor' => 'nirf'],
                        ['label' => 'NAAC Readiness', 'slug' => 'accreditation', 'anchor' => 'naac'],
                        ['label' => 'Affiliation & Approval (PCI / SIF)', 'slug' => 'affiliation'],
                    ],
                ],
            ],
            'feature' => [
                'image' => 'images/campus-building.jpg',
                'title' => 'PCI Approved & IIC 7.0',
                'text' => 'Recognised by the Pharmacy Council of India and affiliated with The Tamil Nadu Dr. M.G.R. Medical University.',
                'cta' => 'View Accreditation',
                'slug' => 'accreditation',
            ],
        ],
        [
            'label' => 'Research',
            'slug' => 'research',
            'intro' => 'Advancing pharmaceutical discovery through faculty publications, patents, funded grants, workshops, FDP and academic laurels.',
            'columns' => [
                [
                    'heading' => 'Research & IP',
                    'links' => [
                        ['label' => 'Research & Development Hub', 'slug' => 'research'],
                        ['label' => 'Publications', 'slug' => 'publications'],
                        ['label' => 'Grants', 'slug' => 'grants'],
                        ['label' => 'Patents', 'slug' => 'patents'],
                        ['label' => 'Awards & Achievements', 'slug' => 'achievements'],
                    ],
                ],
                [
                    'heading' => 'Seminars & Upskilling',
                    'links' => [
                        ['label' => 'Seminars & Workshops Conducted', 'slug' => 'seminar-conference-workshop-conducted'],
                        ['label' => 'Seminars Attended / Presented', 'slug' => 'seminar-conference-attended-presented'],
                        ['label' => 'Invited Resource Persons', 'slug' => 'resource-persons'],
                        ['label' => 'Certificate Course – Faculty', 'slug' => 'certificate-course-faculty'],
                        ['label' => 'Certificate Course – Students', 'slug' => 'certificate-course-student'],
                        ['label' => 'Faculty Development (FDP)', 'slug' => 'fdp'],
                    ],
                ],
            ],
            'feature' => [
                'image' => 'images/research-lab.jpg',
                'title' => 'Research & Development',
                'text' => 'Explore peer-reviewed journal articles, books, published patents and funded academic grants.',
                'cta' => 'Explore Research',
                'slug' => 'research',
            ],
        ],
    ],

    'footer' => [
        'College' => [
            ['label' => 'About the College', 'slug' => 'about-us'],
            ['label' => 'Academics', 'slug' => 'academics'],
            ['label' => 'Departments', 'slug' => 'departments'],
            ['label' => 'Faculty Details', 'slug' => 'faculty-details'],
            ['label' => 'Affiliation & Approval', 'slug' => 'affiliation'],
            ['label' => 'Accreditation & IIC', 'slug' => 'accreditation'],
        ],
        'Campus & Industry' => [
            ['label' => 'Placements', 'slug' => 'placements'],
            ['label' => 'Events', 'slug' => 'events'],
            ['label' => 'Industrial Visit', 'slug' => 'industrial-visit'],
            ['label' => 'MOU Partnerships', 'slug' => 'mou'],
            ['label' => 'Infrastructure', 'slug' => 'infrastructure'],
            ['label' => 'Careers', 'slug' => 'careers'],
        ],
        'Results & Research' => [
            ['label' => 'Results & Galley', 'slug' => 'results'],
            ['label' => 'College Toppers', 'slug' => 'university-toppers'],
            ['label' => 'Practical Manuals', 'slug' => 'practical-manuals'],
            ['label' => 'R-Connect & RathinaMED', 'slug' => 'r-connect'],
            ['label' => 'Research & Publications', 'slug' => 'research'],
            ['label' => 'Contact Us', 'slug' => 'contact-us'],
        ],
    ],
];
