<?php

namespace App\Http\Controllers;

use App\Models\BrandLogo;
use App\Models\Career;
use App\Models\CareerApplication;
use App\Models\HeroSlide;
use App\Models\MediaFeatured;
use App\Models\PressClipping;
use App\Models\Project;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Fluent;

class PageController extends Controller
{
    public function home()
    {
        try {
            $totalSlides = HeroSlide::count();
            $heroSlides = HeroSlide::where('is_active', 1)->orderBy('sort_order')->orderByDesc('id')->get();
        } catch (\Throwable $e) {
            $totalSlides = 0;
            $heroSlides = collect();
        }

        if ($totalSlides === 0) {
            $heroSlides = collect([
                new Fluent([
                    'media_type' => 'video',
                    'media_path' => 'assets/video/amrutsiddhi-v1.mp4',
                    'eyebrow' => 'Residential Land Developer · Nagpur',
                    'title' => 'Sanctioned Residential <br> <span>Plotted Layouts</span>',
                    'subtitle' => 'NMRDA & Town Planning sanctioned residential plots in Nagpur with clear 7/12 titles, ready paved roads, boundary demarcation, and bank loan approvals.',
                    'btn1_text' => 'Explore Layouts',
                    'btn1_url' => '/projects',
                    'btn2_text' => '18+ Years of Legacy',
                    'btn2_url' => '/about',
                    'stat1_val' => '24+',
                    'stat1_label' => 'Delivered Layouts',
                    'stat2_val' => '650+',
                    'stat2_label' => 'Acres Planned',
                    'stat3_val' => '100%',
                    'stat3_label' => 'Clear Titles',
                ]),
            ]);
        }

        try {
            $testimonials = Testimonial::orderBy('sort_order')->orderByDesc('id')->get();
        } catch (\Throwable $e) {
            $testimonials = $this->staticTestimonials();
        }

        try {
            $totalBrands = BrandLogo::count();
            $brands = BrandLogo::where('is_active', 1)->orderBy('id')->get();
        } catch (\Throwable $e) {
            $totalBrands = 0;
            $brands = collect();
        }
        if ($totalBrands === 0) {
            $brands = collect([
                ['name' => 'State Bank of India', 'image' => 'assets/img/brands/sbi.svg'],
                ['name' => 'HDFC Bank', 'image' => 'assets/img/brands/hdfc.svg'],
                ['name' => 'ICICI Bank', 'image' => 'assets/img/brands/icici.svg'],
                ['name' => 'Axis Bank', 'image' => 'assets/img/brands/axis.svg'],
                ['name' => 'UltraTech Cement', 'image' => 'assets/img/brands/ultratech.svg'],
                ['name' => 'Tata Steel', 'image' => 'assets/img/brands/tata-steel.svg'],
                ['name' => 'L&T Infra', 'image' => 'assets/img/brands/lt.svg'],
            ])->mapInto(Fluent::class);
        }

        try {
            $projects = Project::orderBy('sort_order')->orderByDesc('id')->get();
            if ($projects->isEmpty() && Project::count() === 0) {
                $projects = $this->staticProjects();
            }
        } catch (\Throwable $e) {
            $projects = $this->staticProjects();
        }

        return view('pages.home', [
            'home' => \App\Models\HomeSetting::current(),
            'heroSlides' => $heroSlides,
            'projects' => $projects,
            'testimonials' => $testimonials,
            'brands' => $brands,
        ]);
    }

    public function about()
    {
        try {
            $about = \App\Models\AboutSetting::current();
            $teamQuery = TeamMember::query();
            if (\Illuminate\Support\Facades\Schema::hasColumn('team_members', 'is_active')) {
                $teamQuery->where('is_active', 1);
            }
            $teamMembers = $teamQuery->orderBy('sort_order')->orderByDesc('id')->get();
            if ($teamMembers->isEmpty() && TeamMember::count() === 0) {
                $teamMembers = $this->staticTeamMembers();
            }
            $faqs = Faq::orderBy('sort_order')->orderBy('id')->get();
            if ($faqs->isEmpty() && Faq::count() === 0) {
                $faqs = $this->staticFaqs();
            }
        } catch (\Throwable $e) {
            $about = null;
            $teamMembers = $this->staticTeamMembers();
            $faqs = $this->staticFaqs();
        }

        return view('pages.about', [
            'about' => $about,
            'teamMembers' => $teamMembers,
            'faqs' => $faqs,
        ]);
    }

    public function projects()
    {
        try {
            $projects = Project::orderBy('sort_order')->orderByDesc('id')->get();
            if ($projects->isEmpty() && Project::count() === 0) {
                $projects = $this->staticProjects();
            }
        } catch (\Throwable $e) {
            $projects = $this->staticProjects();
        }

        return view('pages.projects', [
            'projects' => $projects,
        ]);
    }

    public function projectDetails(string $slug = 'amrutsiddhi')
    {
        try {
            $project = Project::where('slug', $slug)->first();
            if (! $project && Project::count() === 0) {
                $project = $this->staticProjects()->firstWhere('slug', $slug);
            }
        } catch (\Throwable $e) {
            $project = $this->staticProjects()->firstWhere('slug', $slug);
        }

        if (! $project) {
            abort(404);
        }

        return view('pages.project-details', [
            'project' => $project,
        ]);
    }

    public function media()
    {
        $videos = PressClipping::where('media_type', 'video')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $clippings = PressClipping::where('media_type', 'clipping')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $publications = $clippings->groupBy('publication')->map->count();

        return view('pages.media', [
            'videos' => $videos,
            'clippings' => $clippings,
            'publications' => $publications,
        ]);
    }

    public function careers()
    {
        $careers = Career::where('is_active', 1)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('pages.career', [
            'careers' => $careers,
        ]);
    }

    public function applyCareer(Request $request)
    {
        $data = $request->validate([
            'career_id' => ['nullable', 'integer'],
            'role' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:60'],
            'email' => ['required', 'email', 'max:255'],
            'experience' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:2000'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $dir = public_path('assets/docs/resumes');
            File::ensureDirectoryExists($dir);
            $file = $request->file('resume');
            $fname = 'resume-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $fname);
            $resumePath = 'assets/docs/resumes/' . $fname;
        }

        CareerApplication::create([
            'career_id' => $data['career_id'] ?: null,
            'role_title' => trim($data['role']),
            'full_name' => trim($data['name']),
            'phone' => trim($data['phone']),
            'email' => strtolower(trim($data['email'])),
            'experience' => trim((string) ($data['experience'] ?? '')) ?: null,
            'resume_path' => $resumePath,
            'note' => trim((string) ($data['note'] ?? '')) ?: null,
            'status' => 'new',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Application received for ' . trim($data['role']) . '. Our HR desk will reach out shortly.',
        ]);
    }

    public function policy(string $slug)
    {
        $policy = \App\Models\PolicyPage::where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        $allPolicies = \App\Models\PolicyPage::where('is_active', 1)
            ->orderBy('id')
            ->get();

        return view('pages.policy', [
            'policy' => $policy,
            'allPolicies' => $allPolicies,
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function nri()
    {
        return view('pages.nri-corner', [
            'nri' => \App\Models\NriSetting::current(),
        ]);
    }

    public function aceeInclusive()
    {
        return view('pages.acee-inclusive', [
            'ai' => \App\Models\AceeInclusiveSetting::current(),
        ]);
    }

    private function staticProjects(): Collection
    {
        return collect([
            [
                'id' => 1,
                'slug' => 'amrutsiddhi',
                'name' => 'Amrutsiddhi',
                'category' => 'ready',
                'status' => 'Flagship Township',
                'location' => 'Mouza Deoli (Nistane), Kh. No. 21/1,4,5 · Butibori / MIHAN, Nagpur',
                'price' => 'On Request',
                'acres' => '47 Acres · 463 Premium Plots',
                'sizes' => '1,440 – 6,000+ Sq.Ft',
                'approval' => 'Town Planning Sanctioned · CREDAI Nagpur Metro',
                'rera' => 'Mouza Deoli (Nistane) Kh. No. 21/1, 21/4, 21/5',
                'image' => 'assets/img/hero-layout-1.jpg',
                'overview' => 'Welcome to Amrutsiddhi, a sprawling 47-acre gated community of 463 premium plots at Mouza Deoli (Nistane), Kh. No. 21/1,4,5. Positioned 5 mins from Butibori Metro Station and 15 mins from Samruddhi Circle near the 1,710-acre New Nagpur IBFC and 3,846-acre Butibori MIDC-II, Amrutsiddhi offers 12m & 15m wide tar roads, electricity, common water well supply, 20% open space & public utility land, and Town Planning sanction.',
                'sort_order' => 1,
            ],
        ])->mapInto(Fluent::class);
    }

    private function staticTestimonials(): Collection
    {
        return collect([
            [
                'id' => 1,
                'name' => 'Rajesh Kulkarni',
                'role' => 'Corner Plot Owner',
                'project_name' => 'Amrutsiddhi',
                'initials' => 'RK',
                'quote' => '“Buying a corner plot was effortless. Their legal team shared every 30-year parent deed upfront, and our SBI loan cleared in 10 days.”',
                'rating' => 5,
            ],
            [
                'id' => 2,
                'name' => 'Ananya Deshmukh',
                'role' => 'Villa Investor',
                'project_name' => 'Amrutsiddhi',
                'initials' => 'AD',
                'quote' => '“Unlike developers who promise amenities later, Ace Infra completed the 40ft concrete roads and clubhouse well before our registration date.”',
                'rating' => 5,
            ],
            [
                'id' => 3,
                'name' => 'Siddharth Kapoor',
                'role' => 'Plot Owner',
                'project_name' => 'Amrutsiddhi',
                'initials' => 'SK',
                'quote' => '“Transparent pricing with zero hidden charges. The underground power, demarcated boundary stones, and title handover were seamless.”',
                'rating' => 5,
            ],
            [
                'id' => 4,
                'name' => 'Meera Patwardhan',
                'role' => 'NRI Investor',
                'project_name' => 'Horizon Estates',
                'initials' => 'MP',
                'quote' => '“Great appreciation potential near the expressway. Their advisory team helped us pick a sunlit east-facing plot facing the landscaped park.”',
                'rating' => 5,
            ],
        ])->mapInto(Fluent::class);
    }

    private function staticTeamMembers(): Collection
    {
        return collect([
            [
                'id' => 1,
                'name' => 'Mr. Mahesh Balpande',
                'role' => 'Managing Director',
                'education' => 'B.E. Civil, MBA',
                'bio' => '18+ years spearheading land acquisition, township planning, and statutory governance.',
                'photo' => 'assets/img/director-placeholder.svg',
            ],
            [
                'id' => 2,
                'name' => 'Arjun Kulkarni',
                'role' => 'Head of Civil Engineering',
                'education' => 'M.Tech Structural Engineering',
                'bio' => 'Oversees 40ft & 60ft RCC roads, underground power grids, and STP infrastructure.',
                'photo' => 'assets/img/director-placeholder.svg',
            ],
            [
                'id' => 3,
                'name' => 'Priya Deshmukh',
                'role' => 'VP — Legal & RERA',
                'education' => 'B.Com, LL.B (Real Estate Law)',
                'bio' => 'Leads 30-year parent-deed audits, NMRDA/MahaRERA approvals, and bank empanelment.',
                'photo' => 'assets/img/director-placeholder.svg',
            ],
            [
                'id' => 4,
                'name' => 'Rohan Sharma',
                'role' => 'Director — Advisory',
                'education' => 'MBA Finance & Real Estate',
                'bio' => 'Guides plot buyers and NRI investors on corridor appreciation and site selection.',
                'photo' => 'assets/img/director-placeholder.svg',
            ],
            [
                'id' => 5,
                'name' => 'Sneha Joshi',
                'role' => 'Chief Urban Planner',
                'education' => 'B.Arch, M.Plan (Urban Design)',
                'bio' => 'Designs Town Planning compliant layout master plans, green belts, and road networks.',
                'photo' => 'assets/img/director-placeholder.svg',
            ],
            [
                'id' => 6,
                'name' => 'Vikram Patil',
                'role' => 'Head of Land Acquisition',
                'education' => 'MBA Operations',
                'bio' => 'Evaluates growth corridors around Butibori, MIHAN, and Samruddhi Expressway.',
                'photo' => 'assets/img/director-placeholder.svg',
            ],
            [
                'id' => 7,
                'name' => 'Neha Choudhary',
                'role' => 'Head — Client Relations',
                'education' => 'BBA, PGDM Marketing',
                'bio' => 'Manages buyer onboarding, bank loan disbursements, and sub-registrar handover.',
                'photo' => 'assets/img/director-placeholder.svg',
            ],
        ])->mapInto(Fluent::class);
    }

    private function staticFaqs(): Collection
    {
        return collect([
            [
                'id' => 1,
                'question' => 'Are all Ace Infra layouts MahaRERA and NMRDA approved?',
                'answer' => 'Yes. Every active township developed by Ace Infra Private Limited carries valid MahaRERA registration along with statutory NMRDA layout sanction and NA conversion orders.',
            ],
            [
                'id' => 2,
                'question' => 'How can I verify the 30-year legal title before booking?',
                'answer' => 'Upon plot blocking or during your site visit, our legal desk shares the complete 30-year search report, mother deeds, 7/12 extracts, and advocate opinion for your independent verification.',
            ],
            [
                'id' => 3,
                'question' => 'Which banks provide plot loans for Ace Infra layouts?',
                'answer' => 'Our layouts are pre-approved by SBI, HDFC Bank, ICICI Bank, and Axis Bank for up to 80% plot and plot-plus-construction financing with fast-track disbursal.',
            ],
            [
                'id' => 4,
                'question' => 'Is infrastructure completed before registration handover?',
                'answer' => 'Yes. We complete 40ft & 60ft concrete roads, underground power cabling, water supply lines, stormwater drains, and boundary stone demarcation before handover so you can start building immediately.',
            ],
            [
                'id' => 5,
                'question' => 'How do I schedule a guided site visit?',
                'answer' => 'Call our advisory desk at +91 84469 15896 or message us on WhatsApp. Complimentary site tours are available Monday through Sunday from 9:30 AM to 7:00 PM.',
            ],
        ])->mapInto(Fluent::class);
    }

    private function staticPressClippings(): Collection
    {
        return collect([
            ['id' => 1, 'publication' => 'The Times of India', 'published_date' => '14 October 2025', 'title' => 'The Times of India — 14 October 2025', 'image' => 'assets/img/press-placeholder.svg'],
            ['id' => 2, 'publication' => 'The Economic Times', 'published_date' => '02 August 2025', 'title' => 'The Economic Times — 02 August 2025', 'image' => 'assets/img/press-placeholder.svg'],
            ['id' => 3, 'publication' => 'Dainik Bhaskar', 'published_date' => '19 May 2025', 'title' => 'Dainik Bhaskar — 19 May 2025', 'image' => 'assets/img/press-placeholder.svg'],
            ['id' => 4, 'publication' => 'Deccan Herald', 'published_date' => '11 February 2025', 'title' => 'Deccan Herald — 11 February 2025', 'image' => 'assets/img/press-placeholder.svg'],
            ['id' => 5, 'publication' => 'Lokmat', 'published_date' => '26 November 2024', 'title' => 'Lokmat — 26 November 2024', 'image' => 'assets/img/press-placeholder.svg'],
            ['id' => 6, 'publication' => 'The Times of India', 'published_date' => '08 August 2024', 'title' => 'The Times of India — 08 August 2024', 'image' => 'assets/img/press-placeholder.svg'],
        ])->mapInto(Fluent::class);
    }

    private function staticCareers(): Collection
    {
        return collect([
            ['id' => 1, 'title' => 'Senior Civil Site Engineer', 'department' => 'engineering', 'department_label' => 'Engineering', 'description' => 'Lead layout road execution, stormwater drainage, underground utility trenches, and quality audits.', 'employment_type' => 'Full-Time', 'location' => 'Nagpur', 'experience' => '5+ Years Exp', 'search_keywords' => 'senior civil site engineer nagpur roads'],
            ['id' => 2, 'title' => 'Urban Layout & CAD Planner', 'department' => 'engineering', 'department_label' => 'Engineering', 'description' => 'Design NMRDA/RERA-compliant master plans, road geometries, park zoning, and plot demarcation drawings.', 'employment_type' => 'Full-Time', 'location' => 'Wardha Road Office', 'experience' => '3+ Years Exp', 'search_keywords' => 'autocad urban layout planner cad design nagpur'],
            ['id' => 3, 'title' => 'Senior Property Advisor (Plotted Sales)', 'department' => 'sales', 'department_label' => 'Sales & Advisory', 'description' => 'Guide HNI families and investors through site visits, plot selection, and bank loan coordination.', 'employment_type' => 'Full-Time', 'location' => 'Wardha Road / MIHAN', 'experience' => '3+ Years Exp', 'search_keywords' => 'senior property advisor plotted sales wardha road mihan'],
            ['id' => 4, 'title' => 'Client Relations & Handover Executive', 'department' => 'sales', 'department_label' => 'Sales & Advisory', 'description' => 'Coordinate post-booking documentation, bank disbursements, sub-registrar scheduling, and title handover.', 'employment_type' => 'Full-Time', 'location' => 'Nagpur', 'experience' => '2+ Years Exp', 'search_keywords' => 'crm client relations executive registration handover'],
            ['id' => 5, 'title' => 'Legal & RERA Compliance Executive', 'department' => 'legal', 'department_label' => 'Legal & RERA', 'description' => 'Manage 30-year title due diligence, NMRDA sanctioning, MahaRERA filings, and sale deed execution.', 'employment_type' => 'Full-Time', 'location' => 'Wardha Road Office', 'experience' => '4+ Years Exp', 'search_keywords' => 'legal rera compliance executive deeds nmrda maharera'],
            ['id' => 6, 'title' => 'Land Acquisition Manager', 'department' => 'acquisition', 'department_label' => 'Land Acquisition', 'description' => 'Identify high-growth urban land parcels, evaluate zoning norms, and structure joint development terms.', 'employment_type' => 'Full-Time', 'location' => 'Nagpur', 'experience' => '6+ Years Exp', 'search_keywords' => 'land acquisition manager joint development nagpur'],
        ])->mapInto(Fluent::class);
    }
}
