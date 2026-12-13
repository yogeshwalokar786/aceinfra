<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'projects' => $this->staticProjects(),
            'testimonials' => $this->staticTestimonials(),
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'teamMembers' => $this->staticTeamMembers(),
            'faqs' => $this->staticFaqs(),
        ]);
    }

    public function projects()
    {
        return view('pages.projects', [
            'projects' => $this->staticProjects(),
        ]);
    }

    public function projectDetails(string $slug = 'amrutsiddhi')
    {
        $project = $this->staticProjects()->firstWhere('slug', $slug);

        if (! $project) {
            abort(404);
        }

        return view('pages.project-details', [
            'project' => $project,
        ]);
    }

    public function media()
    {
        $clippings = $this->staticPressClippings();
        $publications = $clippings->groupBy('publication')->map->count();

        return view('pages.media', [
            'clippings' => $clippings,
            'publications' => $publications,
        ]);
    }

    public function careers()
    {
        return view('pages.career', [
            'careers' => $this->staticCareers(),
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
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
            [
                'id' => 2,
                'slug' => 'emerald-enclave',
                'name' => 'Ace Emerald Enclave',
                'category' => 'ready',
                'status' => 'Ready to Register',
                'location' => 'Wardha Road Corridor · Nagpur',
                'price' => '₹4,499 / sq.ft',
                'acres' => '28 Acres · 340 Villa Plots',
                'sizes' => '1,200 – 2,400 Sq.Ft',
                'approval' => 'MahaRERA & NMRDA Sanctioned',
                'rera' => 'P50500048210',
                'image' => 'assets/img/hero-layout-1.jpg',
                'overview' => 'Spread across 28 lush acres off Wardha Road, Ace Emerald Enclave offers 340 MahaRERA-approved villa plots with 40ft & 60ft RCC roads, underground power & fiber, and immediate registration readiness.',
                'sort_order' => 2,
            ],
            [
                'id' => 3,
                'slug' => 'meridian-greens',
                'name' => 'Ace Meridian Greens',
                'category' => 'ready',
                'status' => 'Ready to Register',
                'location' => 'MIHAN Growth Corridor · Nagpur',
                'price' => '₹3,850 / sq.ft',
                'acres' => '42 Acres · 490 Gated Plots',
                'sizes' => '1,500 – 3,000 Sq.Ft',
                'approval' => 'MahaRERA & NMRDA Sanctioned',
                'rera' => 'P50500049104',
                'image' => 'assets/img/hero-layout-2.jpg',
                'overview' => 'Strategically located in the high-appreciation MIHAN Airport Corridor, Ace Meridian Greens spans 42 acres with grand entrance boulevards, landscaped parks, and pre-approved loans from SBI, HDFC, and ICICI.',
                'sort_order' => 3,
            ],
            [
                'id' => 4,
                'slug' => 'crest-boulevard',
                'name' => 'Ace Crest Boulevard',
                'category' => 'ongoing',
                'status' => 'Ongoing Phase II',
                'location' => 'Besa-Beltarodi Belt · Nagpur',
                'price' => '₹4,150 / sq.ft',
                'acres' => '19 Acres · 210 Villa Plots',
                'sizes' => '1,200 – 4,000 Sq.Ft',
                'approval' => 'MahaRERA Sanctioned',
                'rera' => 'P50500051218',
                'image' => 'assets/img/feature-plot.jpg',
                'overview' => 'Nestled in the Besa-Beltarodi residential belt, Ace Crest Boulevard features Phase II villa plots with a completed community clubhouse, jogging tracks, and 100% underground utilities.',
                'sort_order' => 4,
            ],
            [
                'id' => 5,
                'slug' => 'horizon-estates',
                'name' => 'Ace Horizon Estates',
                'category' => 'upcoming',
                'status' => 'New Launch',
                'location' => 'Samruddhi Expressway Junction · Nagpur',
                'price' => '₹3,499 / sq.ft',
                'acres' => '35 Acres · 410 Corner & Park Plots',
                'sizes' => '1,500 – 2,400 Sq.Ft',
                'approval' => 'MahaRERA Approved',
                'rera' => 'P50500054622',
                'image' => 'assets/img/hero-layout-1.jpg',
                'overview' => 'Positioned at the Samruddhi Expressway Junction growth node, Ace Horizon Estates brings 35 acres of master-planned corner and park-facing plots engineered for strong capital appreciation.',
                'sort_order' => 5,
            ],
            [
                'id' => 6,
                'slug' => 'royal-orchards',
                'name' => 'Ace Royal Orchards',
                'category' => 'ongoing',
                'status' => 'Ongoing Phase I',
                'location' => 'Outer Ring Road, Hingna · Nagpur',
                'price' => '₹3,699 / sq.ft',
                'acres' => '24 Acres · 280 Villa Plots',
                'sizes' => '1,200 – 2,800 Sq.Ft',
                'approval' => 'MahaRERA & NMRDA Sanctioned',
                'rera' => 'P50500056190',
                'image' => 'assets/img/hero-layout-2.jpg',
                'overview' => 'Located along the Hingna Outer Ring Road corridor, Ace Royal Orchards blends tree-lined 40ft concrete avenues, underground utilities, and landscaped civic parks for serene residential living.',
                'sort_order' => 6,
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
                'project_name' => 'Emerald Enclave',
                'initials' => 'RK',
                'quote' => '“Buying a corner plot was effortless. Their legal team shared every 30-year parent deed upfront, and our SBI loan cleared in 10 days.”',
                'rating' => 5,
            ],
            [
                'id' => 2,
                'name' => 'Ananya Deshmukh',
                'role' => 'Villa Investor',
                'project_name' => 'Meridian Greens',
                'initials' => 'AD',
                'quote' => '“Unlike developers who promise amenities later, Ace Infra completed the 40ft concrete roads and clubhouse well before our registration date.”',
                'rating' => 5,
            ],
            [
                'id' => 3,
                'name' => 'Siddharth Kapoor',
                'role' => 'Plot Owner',
                'project_name' => 'Crest Boulevard',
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
                'bio' => '18+ years spearheading land acquisition, township planning, and statutory governance.',
                'photo' => 'assets/img/director-placeholder.svg',
            ],
            [
                'id' => 2,
                'name' => 'Arjun Kulkarni',
                'role' => 'Head of Civil Engineering',
                'bio' => 'Oversees 40ft & 60ft RCC roads, underground power grids, and STP infrastructure.',
                'photo' => 'assets/img/director-placeholder.svg',
            ],
            [
                'id' => 3,
                'name' => 'Priya Deshmukh',
                'role' => 'VP — Legal & RERA',
                'bio' => 'Leads 30-year parent-deed audits, NMRDA/MahaRERA approvals, and bank empanelment.',
                'photo' => 'assets/img/director-placeholder.svg',
            ],
            [
                'id' => 4,
                'name' => 'Rohan Sharma',
                'role' => 'Director — Advisory',
                'bio' => 'Guides plot buyers and NRI investors on corridor appreciation and site selection.',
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
            ['id' => 1, 'publication' => 'The Times of India', 'published_date' => '14 October 2025', 'title' => 'The Times of India — 14 October 2025', 'image' => 'assets/img/press/press-1.svg'],
            ['id' => 2, 'publication' => 'The Economic Times', 'published_date' => '02 August 2025', 'title' => 'The Economic Times — 02 August 2025', 'image' => 'assets/img/press/press-2.svg'],
            ['id' => 3, 'publication' => 'Dainik Bhaskar', 'published_date' => '19 May 2025', 'title' => 'Dainik Bhaskar — 19 May 2025', 'image' => 'assets/img/press/press-3.svg'],
            ['id' => 4, 'publication' => 'Deccan Herald', 'published_date' => '11 February 2025', 'title' => 'Deccan Herald — 11 February 2025', 'image' => 'assets/img/press/press-4.svg'],
            ['id' => 5, 'publication' => 'Lokmat', 'published_date' => '26 November 2024', 'title' => 'Lokmat — 26 November 2024', 'image' => 'assets/img/press/press-5.svg'],
            ['id' => 6, 'publication' => 'The Times of India', 'published_date' => '08 August 2024', 'title' => 'The Times of India — 08 August 2024', 'image' => 'assets/img/press/press-6.svg'],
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
