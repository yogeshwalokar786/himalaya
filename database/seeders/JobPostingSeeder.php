<?php

namespace Database\Seeders;

use App\Models\JobPosting;
use Illuminate\Database\Seeder;

class JobPostingSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Civil Engineer',
                'slug' => 'civil-engineer',
                'type' => 'job',
                'badge' => 'Full-Time · Nagpur',
                'experience' => '4+ Years Exp.',
                'requirements' => 'B.E. / B.Tech Civil • M.Tech Preferred',
                'description' => 'Work across our residential and commercial projects in Nagpur. Candidates must have at least 4 years of experience in medium or large-scale construction. A Master’s degree in Construction Management will be preferred. Compensation is aligned with education and relevant experience.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Junior Architect',
                'slug' => 'junior-architect',
                'type' => 'job',
                'badge' => 'Full-Time · Nagpur',
                'experience' => '2+ Years Exp.',
                'requirements' => 'B.Arch • AutoCAD / Design Coordination',
                'description' => 'Join our 450-unit residential development team to coordinate with our principal architect, landscape architects, interior designers, project managers, and site/structural engineers. You will understand customer requirements and contribute to project design and planning. Minimum 2 years of experience is mandatory.',
                'sort_order' => 2,
            ],
            [
                'title' => 'Project Manager',
                'slug' => 'project-manager',
                'type' => 'job',
                'badge' => 'Leadership · Nagpur',
                'experience' => '10+ Years Exp.',
                'requirements' => 'Planning, Estimation & Consultant Lead',
                'description' => 'Lead overall project planning, management, estimation, execution, and inspection for our residential developments. Responsible for end-to-end delivery timelines and seamless coordination across all external agencies and consultants. Minimum 10 years of experience is preferred.',
                'sort_order' => 3,
            ],
            [
                'title' => 'Civil Supervisor',
                'slug' => 'civil-supervisor',
                'type' => 'job',
                'badge' => 'Site Execution · Nagpur',
                'experience' => '10+ Years Exp.',
                'requirements' => 'Drawing Interpretation & QA/QC',
                'description' => 'Drive on-site execution and inspection of residential projects while ensuring high quality and timely progress. Must be able to accurately read and interpret architectural and structural drawings, and coordinate closely with architects, consultants, and contractors. Minimum 10 years of experience is preferred.',
                'sort_order' => 4,
            ],
            [
                'title' => 'Civil Engineering Site Intern',
                'slug' => 'civil-engineering-site-intern',
                'type' => 'internship',
                'badge' => 'Internship · Nagpur',
                'experience' => '3 – 6 Months',
                'requirements' => 'Final-Year B.E. / B.Tech Civil',
                'description' => 'Gain hands-on exposure to RCC execution, bar-bending schedules, quality assurance, and site supervision alongside our senior project managers on active Nagpur residential and commercial sites.',
                'sort_order' => 5,
            ],
            [
                'title' => 'Architectural Studio Intern',
                'slug' => 'architectural-studio-intern',
                'type' => 'internship',
                'badge' => 'Internship · Nagpur',
                'experience' => '6 Months',
                'requirements' => 'B.Arch Practical Training',
                'description' => 'Work closely with our architectural and design coordination team on working drawings, elevation detailing, interior layouts, and sustainable IGBC-aligned residential planning.',
                'sort_order' => 6,
            ],
        ];

        foreach ($items as $item) {
            JobPosting::updateOrCreate(['slug' => $item['slug']], $item + ['is_active' => true]);
        }
    }
}
