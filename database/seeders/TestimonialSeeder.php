<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'author_name' => 'James Mitchell',
                'content' => 'NasHub built my portfolio in just 2 days. The design is clean, professional, and exactly what I needed to showcase my work. Highly recommend!',
                'approved' => true,
            ],
            [
                'author_name' => 'Sarah Thompson',
                'content' => 'I had zero technical skills but NasHub made it so easy. I just filled out a form and got a stunning portfolio link. Worth every penny.',
                'approved' => true,
            ],
            [
                'author_name' => 'David Chen',
                'content' => 'The pricing is unbeatable. £10 for a professional portfolio that looks like it cost hundreds. The team was also very responsive to my update requests.',
                'approved' => true,
            ],
            [
                'author_name' => 'Emma Roberts',
                'content' => 'I needed a portfolio for my job applications and NasHub delivered perfectly. Got compliments on my portfolio during interviews!',
                'approved' => true,
            ],
            [
                'author_name' => 'Michael Brown',
                'content' => 'Fast, affordable, and professional. What more could you ask for? My portfolio looks amazing on both mobile and desktop.',
                'approved' => true,
            ],
            [
                'author_name' => 'Olivia Parker',
                'content' => 'Best investment for my personal brand. The design quality is top-notch and the monthly hosting is incredibly affordable.',
                'approved' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create(array_merge(['user_id' => null], $testimonial));
        }
    }
}
