<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $defaultPillars = [
            ['title' => 'Cross-Ventilated Design', 'description' => 'Wide sit-out balconies and corner-open planning for abundant natural light and airflow.'],
            ['title' => 'RCC Structural Precision', 'description' => 'Seismic-resilient engineering supervised by VNIT and Columbia-trained civil engineers.'],
            ['title' => 'Sustainable Utilities', 'description' => 'Rainwater harvesting, solar-ready common systems, and landscaped green zones.'],
        ];

        $defaultAmenities = [
            ['icon' => 'shield', 'title' => '24/7 Security & CCTV', 'description' => 'Gated entry, video door phones, and round-the-clock CCTV surveillance.'],
            ['icon' => 'elevator', 'title' => 'High-Speed Elevators', 'description' => 'Branded automatic passenger & stretcher lifts with power backup.'],
            ['icon' => 'bolt', 'title' => 'EV Charging & Solar', 'description' => 'EV charging points in parking bays and solar lighting for common areas.'],
            ['icon' => 'droplet', 'title' => 'Rainwater Harvesting', 'description' => 'IGBC-aligned groundwater recharge pits and water-efficient fixtures.'],
            ['icon' => 'leaf', 'title' => 'Landscaped Sit-Outs', 'description' => 'Green terrace/podium zones with senior-citizen seating and walkways.'],
            ['icon' => 'car', 'title' => 'Covered Car Parking', 'description' => 'Allotted stilt/basement parking with wide turning radii.'],
        ];

        $defaultGallery = [
            ['image' => 'assets/gallery-pool.jpg', 'caption' => 'Infinity Swimming Pool & Deck'],
            ['image' => 'assets/gallery-clubhouse.jpg', 'caption' => 'Luxury Clubhouse Lounge'],
            ['image' => 'assets/gallery-lobby.jpg', 'caption' => 'Double-Height Entrance Lobby'],
            ['image' => 'assets/hero-architecture.jpg', 'caption' => 'Exterior Elevation'],
        ];

        $localityCoords = [
            'Shivaji Nagar' => [21.1498, 79.0485],
            'Dabha' => [21.1705, 78.9990],
            'Amaravati Road' => [21.1480, 79.0260],
            'Ravi Nagar' => [21.1518, 79.0510],
            'Law College Square' => [21.1455, 79.0645],
            'Ram Nagar' => [21.1422, 79.0615],
            'VNIT' => [21.1232, 79.0515],
            'Trimurti Nagar' => [21.1168, 79.0355],
            'Dhantoli' => [21.1325, 79.0790],
            'Pande Layout' => [21.1170, 79.0620],
            'Chhatrapati Nagar' => [21.1105, 79.0680],
            'Narendra Nagar' => [21.1066, 79.0628],
        ];

        $rawList = [
            ['name' => 'Himalaya Signature', 'slug' => 'signature', 'year' => 'Current', 'loc' => 'Shivaji Nagar', 'stage' => 'current', 'img' => 'assets/hero-architecture.jpg', 'config' => 'Flat No. 101 – 601', 'rera' => 'P50500054321'],
            ['name' => 'Himalaya Sunshine', 'slug' => 'sunshine', 'year' => '2017', 'loc' => 'Dabha', 'stage' => 'past', 'img' => 'assets/project-sunshine.jpg', 'config' => 'Twin Bungalows, Row Houses & Apartments'],
            ['name' => 'Himalaya Empire', 'slug' => 'empire', 'year' => '2012', 'loc' => 'Narendra Nagar', 'stage' => 'past', 'img' => 'assets/project-empire.jpg', 'config' => '2 & 3 BHK Residences'],
            ['name' => 'Himalaya Galaxy 2', 'slug' => 'himalaya-galaxy-2', 'year' => '2011', 'loc' => 'Amaravati Road', 'stage' => 'past', 'img' => 'assets/project-empire.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Annex', 'slug' => 'himalaya-annex', 'year' => '2011', 'loc' => 'Shivaji Nagar', 'stage' => 'past', 'img' => 'assets/hero-architecture.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Galaxy 1', 'slug' => 'himalaya-galaxy-1', 'year' => '2010', 'loc' => 'Amaravati Road', 'stage' => 'past', 'img' => 'assets/project-empire.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Prestige', 'slug' => 'himalaya-prestige', 'year' => '2008', 'loc' => 'VNIT', 'stage' => 'past', 'img' => 'assets/project-capital.jpg', 'config' => 'Residential Residences'],
            ['name' => 'Himalaya Crown', 'slug' => 'himalaya-crown', 'year' => '2006', 'loc' => 'Law College Square', 'stage' => 'past', 'img' => 'assets/hero-architecture.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Valley', 'slug' => 'himalaya-valley', 'year' => '2004', 'loc' => 'Amaravati Road', 'stage' => 'past', 'img' => 'assets/project-sunshine.jpg', 'config' => 'Residential Enclave'],
            ['name' => 'Himalaya Pride', 'slug' => 'himalaya-pride', 'year' => '2001', 'loc' => 'Law College Square', 'stage' => 'past', 'img' => 'assets/project-empire.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Paradise', 'slug' => 'himalaya-paradise', 'year' => '2000', 'loc' => 'Law College Square', 'stage' => 'past', 'img' => 'assets/project-sunshine.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Meridian', 'slug' => 'himalaya-meridian', 'year' => '1999', 'loc' => 'Shivaji Nagar', 'stage' => 'past', 'img' => 'assets/hero-architecture.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Him Ganga', 'slug' => 'him-ganga-dhantoli', 'year' => '1999', 'loc' => 'Dhantoli', 'stage' => 'past', 'img' => 'assets/project-empire.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Enclave', 'slug' => 'himalaya-enclave', 'year' => '1998', 'loc' => 'Shivaji Nagar', 'stage' => 'past', 'img' => 'assets/hero-architecture.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Park 2', 'slug' => 'himalaya-park-2', 'year' => '1997', 'loc' => 'Shivaji Nagar', 'stage' => 'past', 'img' => 'assets/project-sunshine.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Park 1', 'slug' => 'himalaya-park-1', 'year' => '1996', 'loc' => 'Shivaji Nagar', 'stage' => 'past', 'img' => 'assets/project-sunshine.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Classic', 'slug' => 'himalaya-classic', 'year' => '1996', 'loc' => 'Shivaji Nagar', 'stage' => 'past', 'img' => 'assets/project-empire.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Accord', 'slug' => 'himalaya-accord', 'year' => '1995', 'loc' => 'Law College Square', 'stage' => 'past', 'img' => 'assets/hero-architecture.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Mansion', 'slug' => 'himalaya-mansion', 'year' => '1995', 'loc' => 'Dhantoli', 'stage' => 'past', 'img' => 'assets/project-empire.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Hills', 'slug' => 'himalaya-hills', 'year' => '1994', 'loc' => 'Ram Nagar', 'stage' => 'past', 'img' => 'assets/project-sunshine.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Niyogi Bhawan', 'slug' => 'niyogi-bhawan', 'year' => '1994', 'loc' => 'Dhantoli', 'stage' => 'past', 'img' => 'assets/project-capital.jpg', 'config' => 'Residential Landmark'],
            ['name' => 'Him Ganga', 'slug' => 'him-ganga-pandelayout', 'year' => '1994', 'loc' => 'Pande Layout', 'stage' => 'past', 'img' => 'assets/project-empire.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Him Pushpa', 'slug' => 'him-pushpa', 'year' => '1993', 'loc' => 'Trimurti Nagar', 'stage' => 'past', 'img' => 'assets/project-sunshine.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Him Varsha 2', 'slug' => 'him-varsha-2', 'year' => '1993', 'loc' => 'Pande Layout', 'stage' => 'past', 'img' => 'assets/project-empire.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Him Sagar', 'slug' => 'him-sagar', 'year' => '1992', 'loc' => 'Shivaji Nagar', 'stage' => 'past', 'img' => 'assets/hero-architecture.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Him Varsha 1', 'slug' => 'him-varsha-1', 'year' => '1992', 'loc' => 'Pande Layout', 'stage' => 'past', 'img' => 'assets/project-empire.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Himalaya Visava', 'slug' => 'himalaya-visava', 'year' => '1991', 'loc' => 'Law College Square', 'stage' => 'past', 'img' => 'assets/project-sunshine.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Him Shikhar', 'slug' => 'him-shikhar', 'year' => '1991', 'loc' => 'Shivaji Nagar', 'stage' => 'past', 'img' => 'assets/hero-architecture.jpg', 'config' => 'Residential Apartments'],
            ['name' => 'Kishor Commercial Complex', 'slug' => 'kishor-commercial-complex', 'year' => '1991', 'loc' => 'Chhatrapati Nagar', 'stage' => 'past', 'img' => 'assets/project-capital.jpg', 'config' => 'Commercial Complex'],
            ['name' => 'Manoshanti', 'slug' => 'manoshanti', 'year' => '1989', 'loc' => 'Shivaji Nagar', 'stage' => 'past', 'img' => 'assets/project-empire.jpg', 'config' => 'Heritage Residences'],
            ['name' => 'Him Sai', 'slug' => 'him-sai', 'year' => '1989', 'loc' => 'Pande Layout', 'stage' => 'past', 'img' => 'assets/project-sunshine.jpg', 'config' => 'Heritage Residences'],
            ['name' => 'Him Gauri', 'slug' => 'him-gauri', 'year' => '1988', 'loc' => 'Shivaji Nagar', 'stage' => 'past', 'img' => 'assets/project-empire.jpg', 'config' => 'Heritage Residences'],
            ['name' => 'Himalaya Apartment', 'slug' => 'himalaya-apartment', 'year' => '1987', 'loc' => 'Ravi Nagar', 'stage' => 'past', 'img' => 'assets/hero-architecture.jpg', 'config' => 'Foundational Landmark'],
        ];

        $locOffsets = [];

        foreach ($rawList as $index => $item) {
            $loc = $item['loc'];
            $locOffsets[$loc] = ($locOffsets[$loc] ?? 0) + 1;
            $n = $locOffsets[$loc] - 1;
            $baseCoords = $localityCoords[$loc] ?? [21.1458, 79.0882];
            $lat = round($baseCoords[0] + (($n % 3) - 1) * 0.0009, 6);
            $lng = round($baseCoords[1] + (intdiv($n, 3) - 1) * 0.0009, 6);

            $isCurrent = $item['stage'] === 'current';
            $statusYear = $isCurrent ? 'Ongoing · Current' : "Completed · {$item['year']}";
            $badgeLabel = $isCurrent ? 'Current · Ongoing' : "Completed · {$item['year']}";
            $statusPill = strtoupper(($isCurrent ? 'CURRENT · ONGOING' : "COMPLETED · {$item['year']}") . " · {$loc}");

            Project::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'stage' => $item['stage'],
                    'status_pill' => $statusPill,
                    'badge_label' => $badgeLabel,
                    'short_description' => "{$item['name']} in {$loc}, Nagpur — {$item['config']} crafted with Himalaya Infra Projects' enduring structural quality.",
                    'subtitle' => "{$item['name']} in {$loc}, Nagpur — {$item['config']} built with civil engineering precision and lasting architectural value.",
                    'overview_text' => 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.',
                    'hero_image' => $item['img'],
                    'location' => "{$loc}, Nagpur",
                    'config' => $item['config'],
                    'floors' => $isCurrent ? 'G + 6 Floors' : 'Residential Development',
                    'flats_per_floor' => $isCurrent ? '1 Exclusive Flat' : 'Spacious Floor Plates',
                    'parking' => $isCurrent ? '2 Covered Car Parks' : 'Dedicated Parking',
                    'status_year' => $statusYear,
                    'rera_number' => $item['rera'] ?? null,
                    'rera_url' => ! empty($item['rera']) ? 'https://maharera.maharashtra.gov.in/' : null,
                    'map_lat' => $lat,
                    'map_lng' => $lng,
                    'pillars' => $defaultPillars,
                    'amenities' => $defaultAmenities,
                    'spatial_layouts' => [
                        [
                            'heading' => $isCurrent ? '3D Isometric Floor Plan (101 – 601)' : "{$item['name']} Layout Overview",
                            'description' => "Thoughtfully planned {$item['config']} in {$loc}, Nagpur.",
                            'bullets' => ['Natural cross-ventilation and daylight', 'Functional living & dining spaces', 'Quality RCC construction'],
                            'image' => $isCurrent ? 'assets/k-flat-101.png' : $item['img'],
                        ],
                    ],
                    'gallery' => $defaultGallery,
                    'meta_title' => "{$item['name']} — {$loc}, Nagpur | Himalaya Infra Projects",
                    'meta_description' => "Explore {$item['name']} ({$item['year']}) in {$loc}, Nagpur by Himalaya Infra Projects.",
                    'robots' => 'index, follow',
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
