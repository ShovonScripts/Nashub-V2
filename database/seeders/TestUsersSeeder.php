<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use App\Models\ProfileSection;
use App\Models\Application;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TestUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john@test.nashub.uk',
                'password' => 'password',
                'plan' => 'subdomain',
                'slug' => 'john-doe',
                'profession' => 'Graphic Designer',
                'location' => 'London, UK',
                'bio' => 'Creative graphic designer with 6+ years of experience in branding, print, and digital design. Passionate about crafting visual identities that tell compelling stories.',
                'sections' => [
                    'experience' => [
                        ['title' => 'Senior Graphic Designer', 'organization' => 'Creative Studio Ltd', 'period' => '2021 - Present', 'description' => 'Lead brand design for 30+ clients. Developed visual identities, marketing materials, and digital assets. Managed a team of 3 junior designers.'],
                        ['title' => 'Junior Designer', 'organization' => 'PrintHouse Inc', 'period' => '2018 - 2021', 'description' => 'Designed print and digital collateral. Contributed to rebranding projects for major clients.'],
                    ],
                    'education' => [
                        ['title' => 'BA in Graphic Design', 'organization' => 'University of the Arts London', 'period' => '2015 - 2018', 'description' => 'Second Class Honours. Focused on typography and brand identity design.'],
                    ],
                    'skills' => [
                        ['name' => 'Adobe Illustrator'], ['name' => 'Photoshop'], ['name' => 'InDesign'],
                        ['name' => 'Figma'], ['name' => 'Brand Strategy'], ['name' => 'Typography'],
                    ],
                    'projects' => [
                        ['title' => 'Fintech Brand Identity', 'description' => 'Complete brand overhaul for a growing fintech startup. Delivered logo, guidelines, and all marketing collateral.', 'link' => '#'],
                        ['title' => 'E-Commerce Packaging Redesign', 'description' => 'Redesigned product packaging for a sustainable fashion brand. Reduced material costs by 20%.'],
                    ],
                ],
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@test.nashub.uk',
                'password' => 'password',
                'plan' => 'custom_domain',
                'slug' => 'jane-smith',
                'profession' => 'Web Developer',
                'location' => 'Manchester, UK',
                'bio' => 'Full-stack web developer building modern, performant web applications. Experienced in Laravel, React, and cloud deployment. Focused on clean code and great user experiences.',
                'sections' => [
                    'experience' => [
                        ['title' => 'Web Developer', 'organization' => 'TechFlow Solutions', 'period' => '2020 - Present', 'description' => 'Build and maintain web applications for diverse clients. Implemented CI/CD pipelines reducing deployment time by 70%.'],
                        ['title' => 'Junior Web Developer', 'organization' => 'Digital Craft Agency', 'period' => '2018 - 2020', 'description' => 'Developed responsive websites and custom WordPress themes. Collaborated with design team on UI implementation.'],
                    ],
                    'education' => [
                        ['title' => 'BSc in Computer Science', 'organization' => 'University of Manchester', 'period' => '2015 - 2018', 'description' => 'Upper Second Class Honours. Specialised in web technologies and software engineering.'],
                    ],
                    'skills' => [
                        ['name' => 'Laravel'], ['name' => 'React'], ['name' => 'JavaScript'],
                        ['name' => 'MySQL'], ['name' => 'Docker'], ['name' => 'Git'],
                    ],
                    'projects' => [
                        ['title' => 'Project Management Tool', 'description' => 'Built a custom project management SaaS app for a client. Handles 500+ users with real-time collaboration features.', 'link' => '#'],
                        ['title' => 'Portfolio Platform', 'description' => 'Contributed to NasHub - a portfolio building platform serving 200+ professionals.'],
                    ],
                ],
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make($data['password']),
                    'role' => 'user',
                    'email_verified_at' => now(),
                ]
            );

            $profile = Profile::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'user_id' => $user->id,
                    'full_name' => $data['name'],
                    'profession' => $data['profession'],
                    'bio' => $data['bio'],
                    'location' => $data['location'],
                    'domain_type' => $data['plan'],
                    'portfolio_url' => $data['plan'] === 'subdomain'
                        ? 'https://' . $data['slug'] . '.nashub.uk'
                        : 'https://' . $data['slug'] . '.com',
                    'status' => 'pending_review',
                ]
            );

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

            Application::updateOrCreate(
                ['user_id' => $user->id, 'profile_id' => $profile->id],
                [
                    'status' => 'submitted',
                    'submitted_at' => now(),
                ]
            );

            Payment::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'type' => 'setup_fee',
                    'plan_type' => $data['plan'],
                ],
                [
                    'amount' => $data['plan'] === 'subdomain' ? 1000 : 1200,
                    'status' => 'completed',
                    'paid_at' => now(),
                ]
            );
        }

        $this->command->info('Test users created: john@test.nashub.uk / jane@test.nashub.uk (password: password)');
    }
}
