<?php

namespace Database\Seeders;

use App\Models\Career;
use App\Models\Faq;
use App\Models\PressClipping;
use App\Models\Project;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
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
                'image' => 'assets/img/hero-layout-1.webp',
                'overview' => 'Welcome to Amrutsiddhi, a sprawling 47-acre gated community of 463 premium plots at Mouza Deoli (Nistane), Kh. No. 21/1,4,5. Positioned 5 mins from Butibori Metro Station and 15 mins from Samruddhi Circle near the 1,710-acre New Nagpur IBFC and 3,846-acre Butibori MIDC-II, Amrutsiddhi offers 12m & 15m wide tar roads, electricity, common water well supply, 20% open space & public utility land, and Town Planning sanction.',
                'sort_order' => 1,
            ],
        ];
        Project::where('slug', '!=', 'amrutsiddhi')->delete();
        foreach ($projects as $item) {
            Project::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $testimonials = [
            ['name' => 'Rajesh Kulkarni', 'role' => 'Corner Plot Owner', 'project_name' => 'Emerald Enclave', 'initials' => 'RK', 'quote' => '“Buying a corner plot was effortless. Their legal team shared every 30-year parent deed upfront, and our SBI loan cleared in 10 days.”', 'sort_order' => 1],
            ['name' => 'Ananya Deshmukh', 'role' => 'Villa Investor', 'project_name' => 'Meridian Greens', 'initials' => 'AD', 'quote' => '“Unlike developers who promise amenities later, Ace Infra completed the 40ft concrete roads and clubhouse well before our registration date.”', 'sort_order' => 2],
            ['name' => 'Siddharth Kapoor', 'role' => 'Plot Owner', 'project_name' => 'Crest Boulevard', 'initials' => 'SK', 'quote' => '“Transparent pricing with zero hidden charges. The underground power, demarcated boundary stones, and title handover were seamless.”', 'sort_order' => 3],
            ['name' => 'Meera Patwardhan', 'role' => 'NRI Investor', 'project_name' => 'Horizon Estates', 'initials' => 'MP', 'quote' => '“Great appreciation potential near the expressway. Their advisory team helped us pick a sunlit east-facing plot facing the landscaped park.”', 'sort_order' => 4],
        ];
        foreach ($testimonials as $item) {
            Testimonial::updateOrCreate(['name' => $item['name'], 'project_name' => $item['project_name']], $item);
        }

        $press = [
            ['publication' => 'The Times of India', 'published_date' => '14 October 2025', 'title' => 'The Times of India — 14 October 2025', 'image' => 'assets/img/press/press-1.svg', 'sort_order' => 1],
            ['publication' => 'The Economic Times', 'published_date' => '02 August 2025', 'title' => 'The Economic Times — 02 August 2025', 'image' => 'assets/img/press/press-2.svg', 'sort_order' => 2],
            ['publication' => 'Dainik Bhaskar', 'published_date' => '19 May 2025', 'title' => 'Dainik Bhaskar — 19 May 2025', 'image' => 'assets/img/press/press-3.svg', 'sort_order' => 3],
            ['publication' => 'Deccan Herald', 'published_date' => '11 February 2025', 'title' => 'Deccan Herald — 11 February 2025', 'image' => 'assets/img/press/press-4.svg', 'sort_order' => 4],
            ['publication' => 'Lokmat', 'published_date' => '26 November 2024', 'title' => 'Lokmat — 26 November 2024', 'image' => 'assets/img/press/press-5.svg', 'sort_order' => 5],
            ['publication' => 'The Times of India', 'published_date' => '08 August 2024', 'title' => 'The Times of India — 08 August 2024', 'image' => 'assets/img/press/press-6.svg', 'sort_order' => 6],
        ];
        foreach ($press as $item) {
            PressClipping::updateOrCreate(['image' => $item['image']], $item);
        }

        $careers = [
            ['title' => 'Senior Civil Site Engineer', 'department' => 'engineering', 'department_label' => 'Engineering', 'description' => 'Lead layout road execution, stormwater drainage, underground utility trenches, and quality audits.', 'location' => 'Nagpur', 'experience' => '5+ Years Exp', 'search_keywords' => 'senior civil site engineer nagpur roads', 'sort_order' => 1],
            ['title' => 'Urban Layout & CAD Planner', 'department' => 'engineering', 'department_label' => 'Engineering', 'description' => 'Design NMRDA/RERA-compliant master plans, road geometries, park zoning, and plot demarcation drawings.', 'location' => 'Wardha Road Office', 'experience' => '3+ Years Exp', 'search_keywords' => 'autocad urban layout planner cad design nagpur', 'sort_order' => 2],
            ['title' => 'Senior Property Advisor (Plotted Sales)', 'department' => 'sales', 'department_label' => 'Sales & Advisory', 'description' => 'Guide HNI families and investors through site visits, plot selection, and bank loan coordination.', 'location' => 'Wardha Road / MIHAN', 'experience' => '3+ Years Exp', 'search_keywords' => 'senior property advisor plotted sales wardha road mihan', 'sort_order' => 3],
            ['title' => 'Client Relations & Handover Executive', 'department' => 'sales', 'department_label' => 'Sales & Advisory', 'description' => 'Coordinate post-booking documentation, bank disbursements, sub-registrar scheduling, and title handover.', 'location' => 'Nagpur', 'experience' => '2+ Years Exp', 'search_keywords' => 'crm client relations executive registration handover', 'sort_order' => 4],
            ['title' => 'Legal & RERA Compliance Executive', 'department' => 'legal', 'department_label' => 'Legal & RERA', 'description' => 'Manage 30-year title due diligence, NMRDA sanctioning, MahaRERA filings, and sale deed execution.', 'location' => 'Wardha Road Office', 'experience' => '4+ Years Exp', 'search_keywords' => 'legal rera compliance executive deeds nmrda maharera', 'sort_order' => 5],
            ['title' => 'Land Acquisition Manager', 'department' => 'acquisition', 'department_label' => 'Land Acquisition', 'description' => 'Identify high-growth urban land parcels, evaluate zoning norms, and structure joint development terms.', 'location' => 'Nagpur', 'experience' => '6+ Years Exp', 'search_keywords' => 'land acquisition manager joint development nagpur', 'sort_order' => 6],
        ];
        foreach ($careers as $item) {
            Career::updateOrCreate(['title' => $item['title']], $item);
        }

        $team = [
            ['name' => 'Mr. Mahesh Balpande', 'role' => 'Managing Director', 'education' => 'B.E. Civil, MBA', 'bio' => '18+ years spearheading land acquisition, township planning, and statutory governance.', 'is_active' => 1, 'sort_order' => 1],
            ['name' => 'Arjun Kulkarni', 'role' => 'Head of Civil Engineering', 'education' => 'M.Tech Structural Engineering', 'bio' => 'Oversees 40ft & 60ft RCC roads, underground power grids, and STP infrastructure.', 'is_active' => 1, 'sort_order' => 2],
            ['name' => 'Priya Deshmukh', 'role' => 'VP — Legal & RERA', 'education' => 'B.Com, LL.B (Real Estate Law)', 'bio' => 'Leads 30-year parent-deed audits, NMRDA/MahaRERA approvals, and bank empanelment.', 'is_active' => 1, 'sort_order' => 3],
            ['name' => 'Rohan Sharma', 'role' => 'Director — Advisory', 'education' => 'MBA Finance & Real Estate', 'bio' => 'Guides plot buyers and NRI investors on corridor appreciation and site selection.', 'is_active' => 1, 'sort_order' => 4],
            ['name' => 'Sneha Joshi', 'role' => 'Chief Urban Planner', 'education' => 'B.Arch, M.Plan (Urban Design)', 'bio' => 'Designs Town Planning compliant layout master plans, green belts, and road networks.', 'is_active' => 1, 'sort_order' => 5],
            ['name' => 'Vikram Patil', 'role' => 'Head of Land Acquisition', 'education' => 'MBA Operations', 'bio' => 'Evaluates growth corridors around Butibori, MIHAN, and Samruddhi Expressway.', 'is_active' => 1, 'sort_order' => 6],
            ['name' => 'Neha Choudhary', 'role' => 'Head — Client Relations', 'education' => 'BBA, PGDM Marketing', 'bio' => 'Manages buyer onboarding, bank loan disbursements, and sub-registrar handover.', 'is_active' => 1, 'sort_order' => 7],
        ];
        foreach ($team as $item) {
            TeamMember::updateOrCreate(['name' => $item['name']], $item);
        }

        $faqs = [
            ['question' => 'Are all Ace Infra layouts MahaRERA and NMRDA approved?', 'answer' => 'Yes. Every active township developed by Ace Infra Private Limited carries valid MahaRERA registration along with statutory NMRDA layout sanction and NA conversion orders.', 'sort_order' => 1],
            ['question' => 'How can I verify the 30-year legal title before booking?', 'answer' => 'Upon plot blocking or during your site visit, our legal desk shares the complete 30-year search report, mother deeds, 7/12 extracts, and advocate opinion for your independent verification.', 'sort_order' => 2],
            ['question' => 'Which banks provide plot loans for Ace Infra layouts?', 'answer' => 'Our layouts are pre-approved by SBI, HDFC Bank, ICICI Bank, and Axis Bank for up to 80% plot and plot-plus-construction financing with fast-track disbursal.', 'sort_order' => 3],
            ['question' => 'Is infrastructure completed before registration handover?', 'answer' => 'Yes. We complete 40ft & 60ft concrete roads, underground power cabling, water supply lines, stormwater drains, and boundary stone demarcation before handover so you can start building immediately.', 'sort_order' => 4],
            ['question' => 'How do I schedule a guided site visit?', 'answer' => 'Call our advisory desk at +91 84469 15896 or message us on WhatsApp. Complimentary site tours are available Monday through Sunday from 9:30 AM to 7:00 PM.', 'sort_order' => 5],
        ];
        foreach ($faqs as $item) {
            Faq::updateOrCreate(['question' => $item['question']], $item);
        }
    }
}
