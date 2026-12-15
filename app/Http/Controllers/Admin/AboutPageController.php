<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AboutPageController extends Controller
{
    private function ensureSettingsTable(): void
    {
        if (! Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->longText('value')->nullable();
                $table->timestamps();
            });
        }
    }

    public static function defaults(): array
    {
        return [
            'overview_image' => 'assets/project-empire.jpg',
            'overview_badge_year' => '1987',
            'overview_badge_caption' => 'Year Founded · Nagpur, Maharashtra',
            'overview_tag' => 'COMPANY PROFILE',
            'overview_title' => 'A Legacy Built on Quality, Integrity & Sustainability',
            'overview_body' => "Himalaya Infraprojects Pvt. Ltd. is one of the leading real estate developers in Central India. For nearly four decades, we persist with our responsibility to excellence by striving for quality in every project. The high quality and luxurious residential projects make us one of the most trusted brands of Nagpur. We preserve the foundation of quality, integrity and sustainability, which has made the business an ever-expanding success for our organization. Embracing a dedicated commitment to quality and customer service, we create valuable assets for our customers.\n\nOur people are essential to our success. Leveraging the creativity, entrepreneurship and innovation, we collaborate across disciplines to consistently create real estate landmarks of enduring value around our city. We pride ourselves on being accomplished and knowledgeable in all aspects of civil work and this has established us as major players in this industry.",
            'overview_quote' => 'Our vision is to build beautiful and sustainable cities, thereby improving the quality of public life.',
            'overview_metrics' => [
                ['value' => '37+', 'label' => 'Years of Experience'],
                ['value' => '30+', 'label' => 'Delivered Landmarks'],
                ['value' => '3,500+', 'label' => 'Happy Families'],
            ],
            'vision_pill' => 'PURPOSE & VALUES',
            'vision_title' => 'Our Vision, Mission & Core Values',
            'vision_lead' => "Guided by Prestige-grade corporate governance and Himalaya Infra's lifelong commitment to quality, integrity, and sustainability.",
            'vision_bg_image' => 'assets/bg-colony-elevation.png',
            'vision_pillars' => [
                ['number' => '01', 'title' => 'Our Vision', 'description' => 'To set the benchmark for sustainable residential and commercial real estate across Central India through timeless design and engineering excellence.'],
                ['number' => '02', 'title' => 'Our Mission', 'description' => 'To craft thoughtfully ventilated homes and Grade-A workspaces delivered on schedule with complete RERA transparency and customer-first care.'],
                ['number' => '03', 'title' => 'Core Values', 'description' => 'Quality in every structural detail, Integrity in every commitment, and Sustainability aligned with CII-IGBC green standards.'],
            ],
            'milestones_tag' => 'JOURNEY OF EXCELLENCE',
            'milestones_title' => 'Milestones by Decade',
            'milestones' => [
                ['decade' => '1980s', 'decade_title' => 'The Foundation', 'year' => '1987', 'title' => 'Himalaya Infra Founded in Nagpur', 'description' => 'Civil engineer Sunil Duddalwar establishes the group with a focus on structural integrity and customer trust.'],
                ['decade' => '1990s', 'decade_title' => 'Early Landmarks', 'year' => '1992', 'title' => 'Himalaya Apartments', 'description' => "Delivered one of Nagpur's foundational multi-unit residential communities on schedule."],
                ['decade' => '1990s', 'decade_title' => 'Early Landmarks', 'year' => '1998', 'title' => 'Him Sai & Manoshanti', 'description' => 'Completed twin heritage residential landmarks known for enduring construction quality.'],
                ['decade' => '2000s', 'decade_title' => 'Expanding Trust', 'year' => '2004', 'title' => 'Him Gauri', 'description' => 'Completed classic urban residences in West Nagpur, strengthening multi-generational homeowner trust.'],
                ['decade' => '2000s', 'decade_title' => 'Expanding Trust', 'year' => '2008', 'title' => 'CREDAI & Quality Systems', 'description' => 'Expanded engineering governance and regional industry leadership across Vidarbha.'],
                ['decade' => '2010s', 'decade_title' => 'Urban Communities', 'year' => '2010', 'title' => 'Himalaya Himsagar', 'description' => 'Delivered modern urban apartments in Central Nagpur with spacious ventilated layouts.'],
                ['decade' => '2010s', 'decade_title' => 'Urban Communities', 'year' => '2015', 'title' => 'Himalaya Paradise', 'description' => 'Completed a landmark residential enclave in South-West Nagpur with community amenities.'],
                ['decade' => '2020s', 'decade_title' => 'Flagship & Commercial Era', 'year' => '2021', 'title' => 'Himalaya Empire', 'description' => 'Delivered luxury 2 & 3 BHK residences in Narendra Nagar, Nagpur.'],
                ['decade' => '2020s', 'decade_title' => 'Flagship & Commercial Era', 'year' => '2023', 'title' => 'Himalaya Capital', 'description' => 'Launched a Grade-A commercial office and retail destination in Central Nagpur.'],
                ['decade' => '2020s', 'decade_title' => 'Flagship & Commercial Era', 'year' => '2024', 'title' => 'Himalaya Sunshine', 'description' => 'Introduced an expansive integrated enclave of twin bungalows, row houses, and 2/3 BHK homes in Dabha.'],
                ['decade' => '2020s', 'decade_title' => 'Flagship & Commercial Era', 'year' => '2025', 'title' => 'Himalaya Signature', 'description' => 'Unveiled flagship luxury residences featuring spacious Flat No. 101–601 layouts and CII-IGBC green design.'],
            ],
            'directors_tag' => 'BOARD OF DIRECTORS',
            'directors_title' => 'Leadership & Stewardship',
            'directors_lead' => 'Civil engineering leadership combining decades of local trust with global structural expertise.',
            'promoter_tag' => "PROMOTER'S PROFILE",
            'promoter_title' => "Leadership Driving Central India's Growth",
            'promoter_lead' => 'Civil engineering vision, CREDAI & CII-IGBC stewardship, and multi-generational excellence.',
            'promoter_body' => "Driven by the enormous experience of group chairman and CEO Mr. Sunil Duddalwar, Himalaya Group has been leading its growth since past four decades and delivering successful projects across Nagpur. Under his invaluable guidance, the Company has initiated in becoming one of the greatest rising entities in the realty sector.\n\nMr. Sunil Duddalwar graduated as a Civil Engineer from University of Mysore, India in 1986. He had been the President of CREDAI Nagpur from 2007 to 2012 for 2 successive terms and 5 years of tenure as President is the longest for anyone serving as the President of the top local body of real estate developers in the city till this date. He is currently serving as the founding Co-Chairman of Confederation of Indian Industry: Indian Green Building Council (CII-IGBC), Vidarbha Chapter. He takes an active part in shaping the future growth of Nagpur. Out of Nagpur's population of 3 million, his name was featured in the coveted list of 50 people chosen as ‘Icons of Nagpur’ in 2013 in recognition of his outstanding contribution to the local economy as a leader of the construction industry and his various philanthropic initiatives.\n\nMr. Sunil at the rudder and his young son Kunal Duddalwar joining the Group as a Group Director, the company grew by leaps and bounds over the next few years. Kunal Duddalwar oversees the design and construction activities of the company. He has graduated from Visvesvaraya National Institute of Technology, Nagpur with Bachelors in Civil Engineering and earned a Masters in Civil Engineering from Columbia University, New York City.",
            'promoter_credentials_label' => 'KEY CREDENTIALS',
            'promoter_credentials' => [
                ['badge' => '1986', 'text' => 'B.E. Civil Engineering, University of Mysore'],
                ['badge' => '2007–2012', 'text' => 'Longest-serving President, CREDAI Nagpur (2 terms)'],
                ['badge' => 'CII-IGBC', 'text' => 'Founding Co-Chairman, Vidarbha Chapter'],
                ['badge' => '2013', 'text' => "Featured among 50 ‘Icons of Nagpur’"],
                ['badge' => 'Director', 'text' => 'Kunal Duddalwar — B.Tech (VNIT Nagpur) • M.S. Civil (Columbia University, NYC)'],
            ],
            'tete_pill' => 'TETE-A-TETE',
            'tete_title' => 'In Conversation with Sunil Duddalwar',
            'tete_lead' => 'Reflections on beginning the journey, overcoming industry challenges, and building sustainable cities.',
            'tete_image' => 'assets/about-tete-architecture.jpg',
            'tete_quote_tag' => 'SUCCESS MANTRA',
            'tete_quote' => 'Live in the present moment.',
            'tete_quote_author' => 'Mr. Sunil Duddalwar — Group Chairman & CEO',
            'tete_qa' => [
                ['number' => '01', 'question' => 'You have carved out a niche for yourself in real estate world. How did the journey begin?', 'answer' => 'I graduated as a civil engineer from University of Mysore, India in 1986. During my extensive travelling with my parents, I came across skyscrapers and beautiful constructions all over the world. As a child, I had a dream to construct such beautiful and luxurious homes in Nagpur. With this great vision, founded Himalaya Infra project in 1988 and successfully completed our first project “Diamond Ring” in Ravi Nagar, Nagpur. We have been leading the growth of the company since past four decades.'],
                ['number' => '02', 'question' => 'What are the challenges you have had to face in meeting your goals?', 'answer' => 'At the time I started working in construction field, the challenges I faced during my journey were mainly shortage of qualified workers, generational differences, technology adoption, environmental sustainability and project complexity. As the concept was new, there was no system and no perfect guidelines. Many things, we had to invent and learn by ourselves.'],
                ['number' => '03', 'question' => 'What prospects do you see for yourself in the near future as an entrepreneur?', 'answer' => 'Construction Industry is one of the growing industries of today that has a great impact on the economy of our nation. The scope of Construction Industry is too broad in the future. My vision is to build beautiful and sustainable cities, thereby improving the quality of public life. At the end of the day, it is great satisfaction for me when I am medium to fulfill the dreams of people to build their homes.'],
                ['number' => '04', 'question' => 'What, according to you, has been your mantra for success?', 'answer' => '“Live in the present moment” is my mantra. This is always at the top of my list of essential entrepreneurial qualities. Passion and hard work are at the core of many entrepreneurs. We all need those things. But it is very necessary to keep cool during day-to-day events. Abrupt reactions and decisions don\'t do you or your company any good. To prevent them, I try to plan proactively, calmly and keep the big picture in mind.'],
                ['number' => '05', 'question' => 'What role do you see of your sector/industry in nation-building? How do you see yourself contributing to the cause?', 'answer' => "Construction is an important sector that contributes greatly in the economic growth of a nation. The Construction Industry is an investment-led sector where government shows high interest. Government contracts with Construction Industry to develop infrastructure related to health, transport as well as education sector. For prosperity of any nation, Construction Industry is quintessential.\n\nHimalaya Infra Project is contributing to this cause by constructing and developing the beautiful, luxurious and comfortable residential projects, apartments, bungalows, row houses and offices."],
                ['number' => '06', 'question' => 'What are your pursuits (apart from your work interests) that help you to unwind?', 'answer' => 'Spending time with family is the great way to unwind myself. I also spend time with nature, listen to silent music and do meditation.'],
            ],
            'showcase_tag' => 'SHOWCASE PROJECTS',
            'showcase_title' => 'Himalaya Infra Landmarks',
            'showcase_subtitle' => 'Twin Bungalows, Row Houses, Apartments & Commercial Spaces',
            'showcase_description' => 'Surely it is a dream to have our own house and Himalaya Infra Projects promises you the life you have been dreaming for. You are going to spend entire life in your Home and thus while choosing it, make such a decision that pleases you for lifetime and lets you feel proud of yourself.',
            'showcase_cta_text' => 'Explore Our Projects',
            'showcase_image' => 'assets/hero-architecture.jpg',
            'accreditations' => [
                ['tag' => 'INDUSTRY BODY', 'title' => 'CREDAI Nagpur', 'description' => 'Active leadership and adherence to ethical real-estate development practices across Vidarbha.'],
                ['tag' => 'SUSTAINABILITY', 'title' => 'CII-IGBC Vidarbha', 'description' => 'Championing green building architecture, solar readiness, and water conservation.'],
                ['tag' => 'REGULATORY', 'title' => 'MahaRERA Compliant', 'description' => 'Full statutory transparency, clear titles, and milestone-driven project accountability.'],
                ['tag' => 'ENGINEERING', 'title' => 'Structural Rigor', 'description' => 'Seismic-resilient RCC design and multi-stage quality audits on every site.'],
            ],
        ];
    }

    public static function emptyStructure(): array
    {
        return [
            'overview_image' => '',
            'overview_badge_year' => '',
            'overview_badge_caption' => '',
            'overview_tag' => '',
            'overview_title' => '',
            'overview_body' => '',
            'overview_quote' => '',
            'overview_metrics' => [],
            'vision_pill' => '',
            'vision_title' => '',
            'vision_lead' => '',
            'vision_bg_image' => '',
            'vision_pillars' => [],
            'milestones_tag' => '',
            'milestones_title' => '',
            'milestones' => [],
            'directors_tag' => '',
            'directors_title' => '',
            'directors_lead' => '',
            'promoter_tag' => '',
            'promoter_title' => '',
            'promoter_lead' => '',
            'promoter_body' => '',
            'promoter_credentials_label' => '',
            'promoter_credentials' => [],
            'tete_pill' => '',
            'tete_title' => '',
            'tete_lead' => '',
            'tete_image' => '',
            'tete_quote_tag' => '',
            'tete_quote' => '',
            'tete_quote_author' => '',
            'tete_qa' => [],
            'showcase_tag' => '',
            'showcase_title' => '',
            'showcase_subtitle' => '',
            'showcase_description' => '',
            'showcase_cta_text' => '',
            'showcase_image' => '',
            'accreditations' => [],
        ];
    }

    public static function content(): array
    {
        $empty = self::emptyStructure();
        $raw = SiteSetting::getValue('about_page_content', '');
        if (! is_string($raw) || trim($raw) === '') {
            return $empty;
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return $empty;
        }

        return array_replace($empty, $decoded);
    }

    public function index(): View
    {
        $this->ensureSettingsTable();
        SiteSetting::clearCache();
        $data = self::content();

        return view('admin.about-page', compact('data'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->ensureSettingsTable();

        $metrics = collect($request->input('overview_metrics', []))
            ->map(fn ($r) => ['value' => trim((string) ($r['value'] ?? '')), 'label' => trim((string) ($r['label'] ?? ''))])
            ->filter(fn ($r) => $r['value'] !== '' || $r['label'] !== '')
            ->values()->all();

        $pillars = collect($request->input('vision_pillars', []))
            ->map(fn ($r) => [
                'number' => trim((string) ($r['number'] ?? '')),
                'title' => trim((string) ($r['title'] ?? '')),
                'description' => trim((string) ($r['description'] ?? '')),
            ])
            ->filter(fn ($r) => $r['title'] !== '')
            ->values()->all();

        $milestones = collect($request->input('milestones', []))
            ->map(fn ($r) => [
                'decade' => trim((string) ($r['decade'] ?? '2020s')),
                'decade_title' => trim((string) ($r['decade_title'] ?? '')),
                'year' => trim((string) ($r['year'] ?? '')),
                'title' => trim((string) ($r['title'] ?? '')),
                'description' => trim((string) ($r['description'] ?? '')),
            ])
            ->filter(fn ($r) => $r['title'] !== '')
            ->values()->all();

        $credentials = collect($request->input('promoter_credentials', []))
            ->map(fn ($r) => ['badge' => trim((string) ($r['badge'] ?? '')), 'text' => trim((string) ($r['text'] ?? ''))])
            ->filter(fn ($r) => $r['text'] !== '')
            ->values()->all();

        $qa = collect($request->input('tete_qa', []))
            ->map(fn ($r) => [
                'number' => trim((string) ($r['number'] ?? '')),
                'question' => trim((string) ($r['question'] ?? '')),
                'answer' => trim((string) ($r['answer'] ?? '')),
            ])
            ->filter(fn ($r) => $r['question'] !== '' && $r['answer'] !== '')
            ->values()->all();

        $accreditations = collect($request->input('accreditations', []))
            ->map(fn ($r) => [
                'tag' => trim((string) ($r['tag'] ?? '')),
                'title' => trim((string) ($r['title'] ?? '')),
                'description' => trim((string) ($r['description'] ?? '')),
            ])
            ->filter(fn ($r) => $r['title'] !== '')
            ->values()->all();

        $payload = [
            'overview_image' => trim((string) $request->input('overview_image', '')),
            'overview_badge_year' => trim((string) $request->input('overview_badge_year', '')),
            'overview_badge_caption' => trim((string) $request->input('overview_badge_caption', '')),
            'overview_tag' => trim((string) $request->input('overview_tag', '')),
            'overview_title' => trim((string) $request->input('overview_title', '')),
            'overview_body' => trim((string) $request->input('overview_body', '')),
            'overview_quote' => trim((string) $request->input('overview_quote', '')),
            'overview_metrics' => $metrics,
            'vision_pill' => trim((string) $request->input('vision_pill', '')),
            'vision_title' => trim((string) $request->input('vision_title', '')),
            'vision_lead' => trim((string) $request->input('vision_lead', '')),
            'vision_bg_image' => trim((string) $request->input('vision_bg_image', '')),
            'vision_pillars' => $pillars,
            'milestones_tag' => trim((string) $request->input('milestones_tag', '')),
            'milestones_title' => trim((string) $request->input('milestones_title', '')),
            'milestones' => $milestones,
            'directors_tag' => trim((string) $request->input('directors_tag', '')),
            'directors_title' => trim((string) $request->input('directors_title', '')),
            'directors_lead' => trim((string) $request->input('directors_lead', '')),
            'promoter_tag' => trim((string) $request->input('promoter_tag', '')),
            'promoter_title' => trim((string) $request->input('promoter_title', '')),
            'promoter_lead' => trim((string) $request->input('promoter_lead', '')),
            'promoter_body' => trim((string) $request->input('promoter_body', '')),
            'promoter_credentials_label' => trim((string) $request->input('promoter_credentials_label', '')),
            'promoter_credentials' => $credentials,
            'tete_pill' => trim((string) $request->input('tete_pill', '')),
            'tete_title' => trim((string) $request->input('tete_title', '')),
            'tete_lead' => trim((string) $request->input('tete_lead', '')),
            'tete_image' => trim((string) $request->input('tete_image', '')),
            'tete_quote_tag' => trim((string) $request->input('tete_quote_tag', '')),
            'tete_quote' => trim((string) $request->input('tete_quote', '')),
            'tete_quote_author' => trim((string) $request->input('tete_quote_author', '')),
            'tete_qa' => $qa,
            'showcase_tag' => trim((string) $request->input('showcase_tag', '')),
            'showcase_title' => trim((string) $request->input('showcase_title', '')),
            'showcase_subtitle' => trim((string) $request->input('showcase_subtitle', '')),
            'showcase_description' => trim((string) $request->input('showcase_description', '')),
            'showcase_cta_text' => trim((string) $request->input('showcase_cta_text', '')),
            'showcase_image' => trim((string) $request->input('showcase_image', '')),
            'accreditations' => $accreditations,
        ];

        SiteSetting::setValues([
            'about_page_content' => json_encode($payload, JSON_UNESCAPED_UNICODE),
        ]);

        return back()->with('success', 'About page content updated.');
    }
}
