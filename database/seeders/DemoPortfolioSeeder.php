<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use App\Models\ProfileSection;
use Illuminate\Database\Seeder;

class DemoPortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $portfolios = [
            [
                'name' => 'Sarah Chen',
                'email' => 'sarah@demo.nashub.uk',
                'profession' => 'UI/UX Designer',
                'location' => 'London, UK',
                'bio' => 'Award-winning designer specialising in creating intuitive digital experiences. Passionate about human-centred design with over 8 years of experience working with startups and enterprise clients across Europe.',
                'sections' => [
                    'experience' => [
                        ['title' => 'Senior UI Designer', 'organization' => 'DesignLab Agency', 'period' => '2021 - Present', 'description' => 'Lead design strategy for 15+ client projects. Established design system used across the organisation. Mentored junior designers.'],
                        ['title' => 'UX Designer', 'organization' => 'TechStart Inc', 'period' => '2018 - 2021', 'description' => 'Designed and shipped 3 major product launches. Increased user retention by 35% through UX improvements.'],
                    ],
                    'education' => [
                        ['title' => 'BA in Graphic Design', 'organization' => 'Central Saint Martins', 'period' => '2014 - 2017', 'description' => 'First Class Honours. Specialised in digital design and interaction design.'],
                    ],
                    'skills' => [
                        ['name' => 'Figma'], ['name' => 'Adobe Creative Suite'], ['name' => 'Prototyping'],
                        ['name' => 'User Research'], ['name' => 'Design Systems'], ['name' => 'HTML/CSS'],
                    ],
                    'projects' => [
                        ['title' => 'FinTech Dashboard Redesign', 'description' => 'Complete redesign of a banking dashboard serving 50k+ users. Reduced task completion time by 40%.', 'link' => '#'],
                        ['title' => 'E-Commerce Platform', 'description' => 'Designed end-to-end shopping experience for a fashion marketplace. Achieved 28% conversion uplift.'],
                    ],
                ],
            ],
            [
                'name' => 'James Okafor',
                'email' => 'james@demo.nashub.uk',
                'profession' => 'Full-Stack Developer',
                'location' => 'Manchester, UK',
                'bio' => 'Full-stack developer with a passion for building scalable web applications. Experienced in Laravel, Vue.js, and cloud infrastructure. Open-source contributor and technical writer.',
                'sections' => [
                    'experience' => [
                        ['title' => 'Lead Developer', 'organization' => 'WebCraft Studios', 'period' => '2020 - Present', 'description' => 'Architected and built 20+ web applications. Led a team of 5 developers. Reduced deployment time by 60% with CI/CD pipelines.'],
                        ['title' => 'Junior Developer', 'organization' => 'Digital Solutions Ltd', 'period' => '2018 - 2020', 'description' => 'Built RESTful APIs and integrated third-party services. Maintained legacy applications while modernising the tech stack.'],
                    ],
                    'education' => [
                        ['title' => 'BSc Computer Science', 'organization' => 'University of Manchester', 'period' => '2015 - 2018', 'description' => 'Upper Second Class Honours. Focused on software engineering and web technologies.'],
                    ],
                    'skills' => [
                        ['name' => 'Laravel'], ['name' => 'Vue.js'], ['name' => 'React'],
                        ['name' => 'Docker'], ['name' => 'AWS'], ['name' => 'PostgreSQL'],
                    ],
                    'projects' => [
                        ['title' => 'SaaS Analytics Platform', 'description' => 'Built a real-time analytics dashboard serving 500+ businesses. Handles 1M+ events daily.', 'link' => '#'],
                        ['title' => 'Open Source Package', 'description' => 'Created and maintain a Laravel package with 2k+ GitHub stars and 500k+ downloads.'],
                    ],
                ],
            ],
            [
                'name' => 'Emily Rodriguez',
                'email' => 'emily@demo.nashub.uk',
                'profession' => 'Photographer & Creative Director',
                'location' => 'Barcelona, Spain',
                'bio' => 'Visual storyteller capturing moments that matter. Specialising in editorial, commercial, and event photography. My work has been featured in Vogue, National Geographic, and The Guardian.',
                'sections' => [
                    'experience' => [
                        ['title' => 'Creative Director', 'organization' => 'Studio EM', 'period' => '2019 - Present', 'description' => 'Founded and run a boutique photography studio. Manage end-to-end production for commercial shoots and editorial features.'],
                        ['title' => 'Staff Photographer', 'organization' => 'National Geographic', 'period' => '2016 - 2019', 'description' => 'Documented stories across 12 countries. Published 8 feature articles. Won Young Photographer of the Year award.'],
                    ],
                    'education' => [
                        ['title' => 'MA Photography', 'organization' => 'Royal College of Art', 'period' => '2014 - 2016', 'description' => 'Distinction. Thesis on visual storytelling in digital media.'],
                    ],
                    'skills' => [
                        ['name' => 'Adobe Lightroom'], ['name' => 'Capture One'], ['name' => 'Photoshop'],
                        ['name' => 'Studio Lighting'], ['name' => 'Drone Photography'], ['name' => 'Video Editing'],
                    ],
                    'projects' => [
                        ['title' => 'Coastal Communities', 'description' => 'A photo essay documenting fishing communities along the Spanish coastline. Exhibited in Barcelona and Madrid.', 'link' => '#'],
                        ['title' => 'Portrait Series: Creatives at Work', 'description' => 'An ongoing series profiling artists and makers in their natural workspaces.'],
                    ],
                ],
            ],
            [
                'name' => 'Alex Thompson',
                'email' => 'alex@demo.nashub.uk',
                'profession' => 'Marketing Consultant',
                'location' => 'Edinburgh, UK',
                'bio' => 'Data-driven marketing strategist helping brands grow their online presence. Specialising in SEO, content marketing, and conversion optimisation. I turn visitors into loyal customers.',
                'sections' => [
                    'experience' => [
                        ['title' => 'Senior Marketing Consultant', 'organization' => 'GrowthMinds Agency', 'period' => '2021 - Present', 'description' => 'Deliver marketing strategies for SaaS and e-commerce clients. Average 150% ROAS across all campaigns.'],
                        ['title' => 'Digital Marketing Manager', 'organization' => 'BrandBoost Ltd', 'period' => '2018 - 2021', 'description' => 'Managed a 200k monthly marketing budget. Grew organic traffic by 300% through content strategy.'],
                    ],
                    'education' => [
                        ['title' => 'MBA in Marketing', 'organization' => 'University of Edinburgh', 'period' => '2016 - 2018', 'description' => 'Distinction. Dissertation on digital transformation in traditional industries.'],
                    ],
                    'skills' => [
                        ['name' => 'SEO'], ['name' => 'Google Analytics'], ['name' => 'Content Strategy'],
                        ['name' => 'PPC Advertising'], ['name' => 'Email Marketing'], ['name' => 'Data Analysis'],
                    ],
                    'projects' => [
                        ['title' => 'E-Commerce Growth Campaign', 'description' => 'Scaled a startup from 10k to 500k monthly visitors in 12 months. Revenue grew 8x.', 'link' => '#'],
                        ['title' => 'SaaS Launch Strategy', 'description' => 'Go-to-market strategy for a B2B SaaS product. Acquired 200+ paying customers in first quarter.'],
                    ],
                ],
            ],
        ];

        foreach ($portfolios as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => bcrypt('password'),
                    'role' => 'user',
                    'email_verified_at' => now(),
                ]
            );

            $slug = \Illuminate\Support\Str::slug($data['name']);
            $profile = Profile::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $user->id,
                    'full_name' => $data['name'],
                    'profession' => $data['profession'],
                    'bio' => $data['bio'],
                    'location' => $data['location'],
                    'status' => 'live',
                    'portfolio_url' => route('portfolio.show', $slug, false),
                ]
            );

            // Delete existing sections to avoid duplicates on re-seed
            $profile->sections()->delete();

            foreach ($data['sections'] as $type => $items) {
                ProfileSection::create([
                    'profile_id' => $profile->id,
                    'section_type' => $type,
                    'content' => $items,
                    'order' => match ($type) {
                        'experience' => 1,
                        'education' => 2,
                        'skills' => 3,
                        'projects' => 4,
                        'social_links' => 5,
                        default => 99,
                    },
                ]);
            }
        }
    }
}
