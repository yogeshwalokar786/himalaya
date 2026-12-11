<?php

namespace App\Support;

class ProjectIcons
{
    public static function all(): array
    {
        return [
            'shield' => [
                'label' => 'Security & CCTV',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>',
            ],
            'elevator' => [
                'label' => 'High-Speed Elevators',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="m9 10 3-3 3 3M9 14l3 3 3-3"/></svg>',
            ],
            'bolt' => [
                'label' => 'EV Charging & Power',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>',
            ],
            'droplet' => [
                'label' => 'Rainwater Harvesting',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>',
            ],
            'leaf' => [
                'label' => 'Landscaped Greens',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>',
            ],
            'dumbbell' => [
                'label' => 'Fitness & Gym',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 6.5h11M6.5 17.5h11M3 10v4M21 10v4M6.5 4v16M17.5 4v16M10 12h4"/></svg>',
            ],
            'battery' => [
                'label' => '100% DG Power Backup',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="18" height="10" rx="2"/><path d="M22 11v2M7 12h6"/></svg>',
            ],
            'car' => [
                'label' => 'Covered Car Parking',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14 16H9m10 0h3v-3.15a1 1 0 0 0-.84-.99L16 11l-2.7-3.6a1 1 0 0 0-.8-.4H5.24a2 2 0 0 0-1.8 1.1l-.8 1.63A6 6 0 0 0 2 12.42V16h2"/><circle cx="6.5" cy="16.5" r="2.5"/><circle cx="16.5" cy="16.5" r="2.5"/></svg>',
            ],
            'building' => [
                'label' => 'Clubhouse & Lobby',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>',
            ],
            'sun' => [
                'label' => 'Solar & Daylight',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>',
            ],
            'pool' => [
                'label' => 'Swimming Pool & Deck',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 16c1.5 1.5 3.5 1.5 5 0s3.5-1.5 5 0 3.5 1.5 5 0 3.5-1.5 5 0"/><path d="M2 20c1.5 1.5 3.5 1.5 5 0s3.5-1.5 5 0 3.5 1.5 5 0 3.5-1.5 5 0"/><path d="M7 12V5a2 2 0 0 1 4 0v7"/><path d="M13 12V7a2 2 0 0 1 4 0v5"/></svg>',
            ],
            'wifi' => [
                'label' => 'Smart Home & Fiber Wi-Fi',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>',
            ],
            'playground' => [
                'label' => "Children's Play Area",
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="2"/><path d="M6 21V9a6 6 0 0 1 12 0v12"/><path d="M9 14h6"/><path d="M9 18h6"/></svg>',
            ],
            'jogging' => [
                'label' => 'Jogging & Walking Track',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="15" cy="4" r="2"/><path d="m10 17-3 4"/><path d="m14 14 4 7"/><path d="M7 11l3-3 4 2 3-2"/><path d="M10 8v6l4 2"/></svg>',
            ],
            'senior' => [
                'label' => 'Senior Citizen Sit-Out',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14h16"/><path d="M6 14v5"/><path d="M18 14v5"/><path d="M6 10h12v4H6z"/><path d="M4 10h16"/></svg>',
            ],
            'terrace' => [
                'label' => 'Rooftop & Sky Lounge',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10h18"/><path d="M5 10V6h14v4"/><path d="M4 21v-7h16v7"/><path d="M9 14v7M15 14v7"/></svg>',
            ],
            'banquet' => [
                'label' => 'Banquet & Party Hall',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M8 22h8"/><path d="M12 11v11"/><path d="M5 3h14l-1.5 6a5.5 5.5 0 0 1-11 0L5 3z"/></svg>',
            ],
            'theatre' => [
                'label' => 'Mini Theatre / AV Room',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="m10 8 5 3-5 3V8z"/><path d="M8 21h8"/></svg>',
            ],
            'sports' => [
                'label' => 'Indoor Games & Recreation',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 3a9 9 0 0 0 0 18"/><path d="M3.6 9h16.8"/><path d="M3.6 15h16.8"/></svg>',
            ],
            'basketball' => [
                'label' => 'Multipurpose Sports Court',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="12" y1="5" x2="12" y2="19"/><circle cx="12" cy="12" r="3"/></svg>',
            ],
            'spa' => [
                'label' => 'Spa, Sauna & Wellness',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c2 3 3 5.5 3 8a3 3 0 1 1-6 0c0-2.5 1-5 3-8z"/><path d="M5 17c2-1.5 4.5-2 7-2s5 .5 7 2"/><path d="M4 21c2.5-1.5 5-2 8-2s5.5.5 8 2"/></svg>',
            ],
            'meditation' => [
                'label' => 'Meditation & Yoga Zone',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="2"/><path d="M12 9v5"/><path d="M7 13l5-2 5 2"/><path d="M6 19c2-2 4-3 6-3s4 1 6 3"/></svg>',
            ],
            'library' => [
                'label' => 'Library & Reading Lounge',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4h7a3 3 0 0 1 3 3v13a2 2 0 0 0-2-2H2z"/><path d="M22 4h-7a3 3 0 0 0-3 3v13a2 2 0 0 1 2-2h8z"/></svg>',
            ],
            'coworking' => [
                'label' => 'Co-Working & Business Lounge',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 20h20"/><path d="M9 16v4M15 16v4"/></svg>',
            ],
            'retail' => [
                'label' => 'Convenience Store & Retail',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l1-5h16l1 5"/><path d="M4 9v11h16V9"/><path d="M9 20v-6h6v6"/></svg>',
            ],
            'fire' => [
                'label' => 'Fire Fighting & Safety',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2c1.5 3.5 5 5.5 5 10a5 5 0 1 1-10 0c0-2.2 1-4.3 2.5-6 0 2 1.2 3 2.5 3 0-2.5 0-5 0-7z"/></svg>',
            ],
            'intercom' => [
                'label' => 'Video Door Phone & Intercom',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><rect x="8" y="5" width="8" height="6" rx="1"/><circle cx="12" cy="16" r="1.5"/></svg>',
            ],
            'water' => [
                'label' => '24/7 Water Supply & STP',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h12a4 4 0 0 1 4 4v3"/><path d="M9 6h6"/><path d="M12 6v6"/></svg>',
            ],
            'waste' => [
                'label' => 'Waste Management & Composting',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 19H4.8a2 2 0 0 1-1.7-3l2.2-3.8"/><path d="M10.4 4.9a2 2 0 0 1 3.4 0l2.2 3.8"/><path d="M17 19h2.2a2 2 0 0 0 1.7-3l-2.2-3.8"/><path d="m14 16-3 3 3 3"/></svg>',
            ],
            'bicycle' => [
                'label' => 'Cycling Track & Bike Stand',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="18.5" cy="17.5" r="3.5"/><path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3 11.5V14l-3-3 4-3 2 3h2"/></svg>',
            ],
            'pet' => [
                'label' => 'Pet-Friendly Park',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="7" cy="8" r="1.5"/><circle cx="17" cy="8" r="1.5"/><circle cx="10" cy="5" r="1.5"/><circle cx="14" cy="5" r="1.5"/><path d="M12 11c-3.2 0-5 2.5-5 5 0 1.8 1.4 3 3 3h4c1.6 0 3-1.2 3-3 0-2.5-1.8-5-5-5z"/></svg>',
            ],
            'amphitheatre' => [
                'label' => 'Open-Air Amphitheatre',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 18a8 8 0 0 1 16 0"/><path d="M7 18a5 5 0 0 1 10 0"/><path d="M2 20h20"/></svg>',
            ],
            'barbecue' => [
                'label' => 'Barbeque & Pergola Deck',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 10h14a7 7 0 0 1-14 0z"/><path d="M8 16l-2 5"/><path d="M16 16l2 5"/><path d="M12 3v3M9 4v2M15 4v2"/></svg>',
            ],
            'concierge' => [
                'label' => 'Concierge & Reception Desk',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v3"/><path d="M10 4h4"/><path d="M4 17a8 8 0 0 1 16 0"/><path d="M2 19h20"/></svg>',
            ],
            'ac' => [
                'label' => 'VRV / Central Air Conditioning',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="8" rx="2"/><path d="M7 16c0 1.5-1 2.5-1 4M12 16c0 1.5-1 2.5-1 4M17 16c0 1.5-1 2.5-1 4"/></svg>',
            ],
            'temple' => [
                'label' => 'Temple & Prayer Pavilion',
                'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3 5H9l3-5z"/><path d="M7 7h10l2 5H5l2-5z"/><path d="M5 12v9h14v-9"/><path d="M10 21v-5h4v5"/></svg>',
            ],
        ];
    }

    public static function svg(string $key): string
    {
        $icons = self::all();

        return $icons[$key]['svg'] ?? $icons['shield']['svg'];
    }
}
