<?php

namespace App\Http\Controllers;

use App\Support\ResearchTableParser;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class CollegePageController extends Controller
{
    /**
     * @var list<string>
     */
    private const RESEARCH_REGISTER_SLUGS = [
        'publications',
        'grants',
        'patents',
        'seminar-conference-workshop-conducted',
        'seminar-conference-attended-presented',
        'certificate-course-faculty',
        'certificate-course-student',
        'resource-persons',
        'industrial-visit',
        'events',
        'placements',
    ];

    /**
     * @var array<string, array{slug: string, title: string, content: string}>
     */
    private const CUSTOM_PAGES = [
        'results' => [
            'slug' => 'results',
            'title' => 'Results & Examination Galley',
            'content' => '',
        ],
        'accreditation' => [
            'slug' => 'accreditation',
            'title' => 'Accreditation & Institutional Quality',
            'content' => '',
        ],
        'mou' => [
            'slug' => 'mou',
            'title' => 'Memoranda of Understanding (MOU)',
            'content' => '',
        ],
        'practical-manuals' => [
            'slug' => 'practical-manuals',
            'title' => 'B. Pharmacy Practical Manuals',
            'content' => '',
        ],
        'r-connect' => [
            'slug' => 'r-connect',
            'title' => 'R-Connect & Rathinam Med',
            'content' => '',
        ],
        'admission' => [
            'slug' => 'admission',
            'title' => 'Admissions & Apply Now',
            'content' => '',
        ],
    ];

    public function __construct(public ResearchTableParser $researchTableParser) {}

    public function show(string $slug): View
    {
        $catalog = json_decode(
            file_get_contents(resource_path('data/college-pages.json')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        $page = Collection::make($catalog['pages'])->firstWhere('slug', $slug)
            ?? (self::CUSTOM_PAGES[$slug] ?? null);

        abort_if($page === null, 404);

        $researchTables = in_array($slug, self::RESEARCH_REGISTER_SLUGS, true)
            ? $this->researchTableParser->extractTables($page['content'])
            : [];

        return view('pages.show', [
            'page' => $page,
            'footerGroups' => config('college-pages.footer'),
            'researchTables' => $researchTables,
        ]);
    }
}
