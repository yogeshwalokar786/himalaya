<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class NriCornerController extends Controller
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
            'pillars' => [
                ['number' => '01', 'title' => 'MahaRERA Verified', 'description' => 'QR-coded disclosures & clear titles.'],
                ['number' => '02', 'title' => 'Nagpur Growth', 'description' => 'Samruddhi, Metro & MIHAN momentum.'],
                ['number' => '03', 'title' => 'Virtual Walkthroughs', 'description' => 'Live 1-on-1 video tours from abroad.'],
                ['number' => '04', 'title' => 'PoA & NRE Support', 'description' => 'Seamless remote registration & banking.'],
            ],
            'guide_tag' => 'NRI INVESTMENT GUIDE',
            'guide_title' => 'Everything You Need to Know',
            'guide_tabs' => [
                [
                    'key' => 'fema',
                    'label' => 'Eligibility & FEMA',
                    'rows' => [
                        ['key' => 'Who Can Invest', 'text' => 'Non-Resident Indians (NRIs), Overseas Citizens of India (OCIs), and Persons of Indian Origin (PIOs) enjoy general permission under FEMA without prior RBI approval.'],
                        ['key' => 'Permitted Assets', 'text' => 'Residential apartments, villas, twin bungalows, and Grade-A commercial offices or retail spaces. (Agricultural land, plantation property, and farmhouses are excluded.)'],
                        ['key' => 'Funding Channels', 'text' => 'All payments must be routed via normal banking channels through NRE, NRO, or FCNR(B) accounts, or inward remittance from abroad.'],
                        ['key' => 'Joint Ownership', 'text' => 'Properties may be held individually or jointly with another NRI/OCI, or with a resident Indian relative on a “former or survivor” basis.'],
                    ],
                ],
                [
                    'key' => 'docs',
                    'label' => 'Documents & PoA',
                    'rows' => [
                        ['key' => 'Identity Proof', 'text' => 'Valid Indian Passport (for NRIs) or OCI / PIO Card along with foreign passport (for OCIs).'],
                        ['key' => 'Tax & Address', 'text' => 'Indian PAN Card (mandatory for property registration and TDS filings) and verified overseas residential address proof.'],
                        ['key' => 'Banking Records', 'text' => 'Cancelled cheque or recent statement from your NRE / NRO bank account used for booking and milestone payments.'],
                        ['key' => 'Power of Attorney', 'text' => 'If executing registration remotely, a specific PoA attested by the Indian Consulate/Embassy and adjudicated in Nagpur lets a trusted representative sign on your behalf.'],
                    ],
                ],
                [
                    'key' => 'tax',
                    'label' => 'Loans & Repatriation',
                    'rows' => [
                        ['key' => 'Home Loans', 'text' => 'Up to 80% financing available from RBI-approved Indian banks and housing finance institutions, repayable via NRE/NRO accounts or rental income.'],
                        ['key' => 'Rental Income', 'text' => 'Rental proceeds from Nagpur residential or commercial properties can be credited to your NRO account and repatriated after applicable taxes.'],
                        ['key' => 'Sale Repatriation', 'text' => 'Sale proceeds of up to two residential properties (purchased via NRE/FCNR funds) are freely repatriable up to the original foreign-exchange amount remitted; NRO balances allow up to USD 1 million per financial year.'],
                        ['key' => 'TDS & Tax Relief', 'text' => 'Standard Stamp Duty & Registration apply, and Double Taxation Avoidance Agreements (DTAA) help avoid double taxation in your country of residence.'],
                    ],
                ],
            ],
            'steps_tag' => 'REMOTE PROCESS',
            'steps_title' => 'How NRIs Book With Us',
            'steps_lead' => 'A transparent four-step journey designed so you can evaluate, reserve, and register your property without leaving your city.',
            'steps' => [
                ['badge' => 'STEP 01', 'title' => 'Live Video Consultation', 'description' => 'Review floor plans, orientation, pricing sheets, and a live site walkthrough with our Nagpur advisory desk.'],
                ['badge' => 'STEP 02', 'title' => 'Unit Reservation', 'description' => 'Lock in your preferred unit via NRE/NRO transfer and receive digital MahaRERA allotment documentation.'],
                ['badge' => 'STEP 03', 'title' => 'PoA & Bank Sanction', 'description' => 'Coordinate Power of Attorney attestation at your local Indian Consulate and home loan sanction if required.'],
                ['badge' => 'STEP 04', 'title' => 'Registration & Handover', 'description' => 'Receive milestone photo/video updates through completion, followed by seamless registration and key handover.'],
            ],
            'faqs_tag' => 'NRI FAQS',
            'faqs_title' => 'Frequently Asked Questions',
            'faqs_lead' => 'Quick answers on FEMA regulations, taxation, Power of Attorney, and remote property management.',
            'faqs' => [
                ['question' => 'Can NRIs and OCIs buy both residential and commercial properties in Nagpur?', 'answer' => 'Yes. Under FEMA general permission, NRIs and OCIs can freely purchase residential apartments, twin bungalows, villas, and commercial offices or retail spaces in India without prior RBI approval. Only agricultural land, plantation property, and farmhouses are restricted.'],
                ['question' => 'How can I complete property registration without travelling to India?', 'answer' => 'You can execute a specific Power of Attorney (PoA) in favour of a trusted family member or representative in Nagpur. The PoA is notarized and attested at the Indian Embassy or Consulate in your country of residence, then adjudicated in Nagpur for sub-registrar execution.'],
                ['question' => 'What is the home loan eligibility and tenure for NRI buyers?', 'answer' => 'Leading Indian banks and housing finance companies offer NRIs up to 75%–80% of the property value with tenures typically ranging up to 15–20 years, subject to overseas income proof, employment contract, and NRE/NRO account statements.'],
                ['question' => 'Are rental income and sale proceeds repatriable abroad?', 'answer' => 'Yes. Rental income credited to your NRO account is repatriable after paying applicable Indian taxes. Sale proceeds of up to two residential properties funded via NRE/FCNR remittances are freely repatriable up to the original foreign exchange remitted, and NRO balances allow up to USD 1 million per financial year.'],
                ['question' => 'What TDS rules apply when buying property in India?', 'answer' => 'When purchasing from a resident developer like Himalaya Infra Projects on properties valued at ₹50 lakhs or above, standard 1% TDS under Section 194-IA applies on each installment. We guide you through challan filing and Form 16B issuance.'],
                ['question' => 'How does Himalaya Infra keep NRI buyers updated during construction?', 'answer' => 'Our dedicated Nagpur relationship desk shares periodic site photographs, MahaRERA-aligned stage updates, and live WhatsApp/Zoom video walkthroughs so you always have complete visibility into your investment.'],
            ],
            'cta_tag' => 'NRI ADVISORY DESK',
            'cta_title' => 'Ready for a Live Virtual Walkthrough?',
            'cta_wa_text' => 'WhatsApp NRI Desk',
            'cta_wa_message' => 'Hello Himalaya Infra Projects, I am an NRI investor and would like to schedule a virtual consultation.',
            'cta_secondary_text' => 'Explore Projects',
            'contacts' => [
                ['role' => 'NRI Advisory Lead', 'name' => 'Rajesh Deshmukh', 'phone' => '+91 98230 00001'],
                ['role' => 'Senior Sales Advisor', 'name' => 'Priya Kulkarni', 'phone' => '+91 98230 00002'],
                ['role' => 'Legal & PoA Coordinator', 'name' => 'Amit Joshi', 'phone' => '+91 98230 00003'],
            ],
        ];
    }

    public static function emptyStructure(): array
    {
        return [
            'pillars' => [],
            'guide_tag' => '',
            'guide_title' => '',
            'guide_tabs' => [],
            'steps_tag' => '',
            'steps_title' => '',
            'steps_lead' => '',
            'steps' => [],
            'faqs_tag' => '',
            'faqs_title' => '',
            'faqs_lead' => '',
            'faqs' => [],
            'cta_tag' => '',
            'cta_title' => '',
            'cta_wa_text' => '',
            'cta_wa_message' => '',
            'cta_secondary_text' => '',
            'contacts' => [],
        ];
    }

    public static function content(): array
    {
        $empty = self::emptyStructure();
        $raw = SiteSetting::getValue('nri_corner_content', '');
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

        return view('admin.nri-corner', compact('data'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->ensureSettingsTable();

        $pillars = collect($request->input('pillars', []))
            ->map(fn ($row) => [
                'number' => trim((string) ($row['number'] ?? '')),
                'title' => trim((string) ($row['title'] ?? '')),
                'description' => trim((string) ($row['description'] ?? '')),
            ])
            ->filter(fn ($row) => $row['title'] !== '')
            ->values()
            ->all();

        $guideTabs = collect($request->input('guide_tabs', []))
            ->map(function ($tab, $idx) {
                $rows = collect($tab['rows'] ?? [])
                    ->map(fn ($r) => [
                        'key' => trim((string) ($r['key'] ?? '')),
                        'text' => trim((string) ($r['text'] ?? '')),
                    ])
                    ->filter(fn ($r) => $r['key'] !== '' || $r['text'] !== '')
                    ->values()
                    ->all();

                return [
                    'key' => trim((string) ($tab['key'] ?? 'tab-' . ($idx + 1))) ?: 'tab-' . ($idx + 1),
                    'label' => trim((string) ($tab['label'] ?? '')),
                    'rows' => $rows,
                ];
            })
            ->filter(fn ($tab) => $tab['label'] !== '')
            ->values()
            ->all();

        $steps = collect($request->input('steps', []))
            ->map(fn ($row) => [
                'badge' => trim((string) ($row['badge'] ?? '')),
                'title' => trim((string) ($row['title'] ?? '')),
                'description' => trim((string) ($row['description'] ?? '')),
            ])
            ->filter(fn ($row) => $row['title'] !== '')
            ->values()
            ->all();

        $faqs = collect($request->input('faqs', []))
            ->map(fn ($row) => [
                'question' => trim((string) ($row['question'] ?? '')),
                'answer' => trim((string) ($row['answer'] ?? '')),
            ])
            ->filter(fn ($row) => $row['question'] !== '' && $row['answer'] !== '')
            ->values()
            ->all();

        $contacts = collect($request->input('contacts', []))
            ->map(fn ($row) => [
                'role' => trim((string) ($row['role'] ?? '')),
                'name' => trim((string) ($row['name'] ?? '')),
                'phone' => trim((string) ($row['phone'] ?? '')),
            ])
            ->filter(fn ($row) => $row['name'] !== '')
            ->values()
            ->all();

        $payload = [
            'pillars' => $pillars,
            'guide_tag' => trim((string) $request->input('guide_tag', 'NRI INVESTMENT GUIDE')),
            'guide_title' => trim((string) $request->input('guide_title', 'Everything You Need to Know')),
            'guide_tabs' => $guideTabs,
            'steps_tag' => trim((string) $request->input('steps_tag', 'REMOTE PROCESS')),
            'steps_title' => trim((string) $request->input('steps_title', 'How NRIs Book With Us')),
            'steps_lead' => trim((string) $request->input('steps_lead', '')),
            'steps' => $steps,
            'faqs_tag' => trim((string) $request->input('faqs_tag', 'NRI FAQS')),
            'faqs_title' => trim((string) $request->input('faqs_title', 'Frequently Asked Questions')),
            'faqs_lead' => trim((string) $request->input('faqs_lead', '')),
            'faqs' => $faqs,
            'cta_tag' => trim((string) $request->input('cta_tag', 'NRI ADVISORY DESK')),
            'cta_title' => trim((string) $request->input('cta_title', 'Ready for a Live Virtual Walkthrough?')),
            'cta_wa_text' => trim((string) $request->input('cta_wa_text', 'WhatsApp NRI Desk')),
            'cta_wa_message' => trim((string) $request->input('cta_wa_message', '')),
            'cta_secondary_text' => trim((string) $request->input('cta_secondary_text', 'Explore Projects')),
            'contacts' => $contacts,
        ];

        SiteSetting::setValues([
            'nri_corner_content' => json_encode($payload, JSON_UNESCAPED_UNICODE),
        ]);

        return back()->with('success', 'NRI Corner page content updated.');
    }
}
