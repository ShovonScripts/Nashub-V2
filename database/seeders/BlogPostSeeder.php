<?php

namespace Database\Seeders;

use App\Models\BlogComment;
use App\Models\BlogLike;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::where('email', 'admin@nashub.uk')->value('id') ?? 1;

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        BlogLike::truncate();
        BlogComment::truncate();
        BlogPost::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $posts = [
            [
                'title' => 'The Complete Guide to Building a Professional Portfolio That Gets You Hired in 2026',
                'excerpt' => 'A comprehensive walkthrough of everything you need to create a portfolio that stands out to recruiters and lands you interviews.',
                'content' => '<p class="lead">Your portfolio is more than just a collection of work—it is your career\'s command centre. In 2026, hiring managers spend an average of 53 seconds reviewing a portfolio before deciding whether to proceed with a candidate. Make every second count.</p>

<h2>Why Your Portfolio Matters More Than Ever</h2>
<p>The traditional CV is dying. Companies want to see proof of capability, not just claims. A well-crafted portfolio provides that proof in a visual, interactive format that a PDF simply cannot match.</p>

<h2>Essential Elements of a High-Converting Portfolio</h2>

<h3>1. Strategic First Impression</h3>
<p>Your hero section should communicate three things within seconds: who you are, what you do, and the value you bring. Avoid vague taglines. Be specific. "I design SaaS products that reduce churn by 40%" is infinitely more powerful than "I am a designer".</p>

<h3>2. Curated Project Selection</h3>
<p>Quality over quantity. Feature 4–6 of your strongest projects with clear case studies. For each project, include:</p>
<ul>
<li>The problem you solved</li>
<li>Your approach and methodology</li>
<li>Specific results with metrics</li>
<li>Your role in the project</li>
</ul>

<h3>3. Authentic Testimonials</h3>
<p>Social proof is your secret weapon. Reach out to past clients or managers for short, specific testimonials that speak to your skills and work ethic. A single strong testimonial can be more convincing than paragraphs of self-praise.</p>

<h3>4. Clear Contact Pathways</h3>
<p>Make it effortless for opportunities to find you. Include a prominent contact form, your email, LinkedIn profile, and links to your GitHub or Dribbble. Every page should guide visitors toward taking action.</p>

<h3>5. Mobile-First Design</h3>
<p>Over 70% of recruiters browse portfolios on mobile devices during initial screenings. If your portfolio does not look flawless on a phone screen, you are losing opportunities before you even know they existed.</p>

<h2>Building Your Portfolio with NasHub</h2>
<p>NasHub provides everything you need to create a stunning portfolio without touching code. From beautiful templates to built-in SEO optimisation, analytics, and one-click updates, we handle the technical heavy lifting so you can focus on showcasing your best work.</p>

<p>Your next career opportunity is waiting. Make sure your portfolio is ready to seize it.</p>',
                'featured_image' => null,
                'status' => 'published',
                'meta_title' => 'Complete Guide to Building a Professional Portfolio 2026 | NasHub',
                'meta_description' => 'Learn how to build a professional portfolio that gets you hired in 2026. Expert tips on design, content, SEO, and case studies that impress recruiters.',
                'meta_keywords' => 'professional portfolio, portfolio guide, get hired, career advice, portfolio tips 2026',
            ],
            [
                'title' => 'Personal Branding 101: How to Define and Amplify Your Professional Identity',
                'excerpt' => 'Discover how to build an authentic personal brand that differentiates you from the competition and attracts the right opportunities.',
                'content' => '<p class="lead">Your personal brand is what people say about you when you leave the room. In a hyper-connected world, managing that narrative is no longer optional—it is essential for career growth.</p>

<h2>What is Personal Branding?</h2>
<p>Personal branding is the intentional practice of shaping how the world perceives you professionally. It is the combination of your skills, experiences, personality, and values, communicated consistently across every touchpoint.</p>

<h2>The Four Pillars of a Strong Personal Brand</h2>

<h3>1. Clarity of Purpose</h3>
<p>Before you can communicate your brand, you need to define it. Ask yourself: What am I passionate about? What unique perspective do I bring? What do I want to be known for? Answering these questions gives you the foundation for everything else.</p>

<h3>2. Consistent Visual Identity</h3>
<p>Your portfolio, LinkedIn banner, business cards, and presentation decks should feel like they belong to the same person. Consistent colours, typography, and imagery build recognition and trust.</p>

<h3>3. Thought Leadership</h3>
<p>Share your expertise through blog posts, social media content, or speaking engagements. Publishing your insights positions you as an authority in your field and keeps you top-of-mind when opportunities arise.</p>

<h3>4. Strategic Networking</h3>
<p>Build relationships with intention. Attend industry events, engage with peers online, and nurture your professional network. The strongest brands are built through genuine human connection.</p>

<h2>Your Portfolio as Your Brand HQ</h2>
<p>Think of your portfolio as the central hub of your personal brand. It is the one place where you have complete control over your narrative. Social platforms come and go, but your portfolio is yours forever.</p>

<p>NasHub makes it simple to build a portfolio that reflects your unique professional identity. Start defining your brand today.</p>',
                'featured_image' => null,
                'status' => 'published',
                'meta_title' => 'Personal Branding 101: Build Your Professional Identity | NasHub',
                'meta_description' => 'Learn the fundamentals of personal branding and how to build an authentic professional identity that attracts career opportunities.',
                'meta_keywords' => 'personal branding, professional identity, career growth, thought leadership, networking',
            ],
            [
                'title' => 'From CV to Portfolio: Why Modern Hiring Demands Visual Proof of Your Skills',
                'excerpt' => 'The era of the text-only CV is ending. Learn why interactive portfolios have become the new standard in hiring across every industry.',
                'content' => '<p class="lead">For decades, the CV was the undisputed king of job applications. But the way we work has changed, and the way we present ourselves professionally must change with it.</p>

<h2>The Decline of the Traditional CV</h2>
<p>Recruiters receive hundreds of applications per role. Text-heavy CVs blur together. A portfolio, by contrast, offers an immediate visual snapshot of your capabilities. It is not about replacing the CV—it is about superseding it.</p>

<h2>Why Portfolios Win Every Time</h2>

<h3>Visual Storytelling</h3>
<p>Humans process images 60,000 times faster than text. A portfolio lets you show your work in action: screenshots, videos, animations, case studies with real data. You are not telling them you are good—you are proving it.</p>

<h3>Personality and Passion</h3>
<p>A CV is sterile. A portfolio breathes life into your professional story. Through design choices, writing style, and project selection, your personality shines through in ways a document never can.</p>

<h3>SEO and Discoverability</h3>
<p>Your CV sits on someone\'s hard drive. Your portfolio lives on the web, indexed by Google, discoverable by recruiters searching for talent in your field. It works for you while you sleep.</p>

<h3>Flexibility and Scale</h3>
<p>Adding a new project to your portfolio takes minutes. Updating a CV requires reformatting, re-exporting, and re-uploading. A portfolio grows with your career naturally.</p>

<h2>Making the Transition</h2>
<p>You do not need to abandon your CV overnight. Start by creating a simple portfolio with your best projects, then gradually expand it. Within weeks, you will notice a difference in how recruiters respond.</p>

<p>With NasHub, you can create a polished, professional portfolio in under an hour. No coding, no design skills, no fuss. Just your best work, presented perfectly.</p>',
                'featured_image' => null,
                'status' => 'published',
                'meta_title' => 'Why Portfolios Are Replacing CVs in Modern Hiring | NasHub',
                'meta_description' => 'Discover why interactive portfolios have become the new standard in hiring and how they outperform traditional CVs for landing job opportunities.',
                'meta_keywords' => 'CV vs portfolio, modern hiring, job applications, visual portfolio, career tips',
            ],
            [
                'title' => '10 Common Portfolio Mistakes That Are Costing You Job Offers',
                'excerpt' => 'Avoid these critical portfolio pitfalls that could be silently sabotaging your chances of landing your dream role.',
                'content' => '<p class="lead">After reviewing thousands of portfolios and consulting with hiring managers across multiple industries, we have identified the most common mistakes professionals make. Avoid these to ensure your portfolio works for you, not against you.</p>

<h2>Mistake #1: No Clear Narrative</h2>
<p>Your portfolio should tell a story. Visitors should understand your professional journey, your growth, and where you are heading. Without a narrative arc, your portfolio feels like a random collection of projects.</p>

<h2>Mistake #2: Ignoring the "Why"</h2>
<p>Listing what you did on a project is not enough. Explain why you made specific decisions, what challenges you faced, and how you overcame them. This demonstrates critical thinking and problem-solving ability.</p>

<h2>Mistake #3: Outdated Content</h2>
<p>Nothing signals stagnation faster than a portfolio that has not been updated in two years. Set a reminder to review and refresh your portfolio every quarter. Even small updates signal that you are active and engaged.</p>

<h2>Mistake #4: Poor Mobile Experience</h2>
<p>With most initial screenings happening on mobile, a desktop-only portfolio is a dealbreaker. Test your portfolio on multiple devices and browsers before sharing it.</p>

<h2>Mistake #5: Burying Contact Information</h2>
<p>If a recruiter has to hunt for your email or contact form, they will move on to the next candidate. Make your contact details visible on every page.</p>

<h2>Mistake #6: Generic Design</h2>
<p>Using a stock template without personalisation makes you blend in. Invest time in customising colours, fonts, and layouts to reflect your professional personality.</p>

<h2>Mistake #7: No Results or Metrics</h2>
<p>"Designed a website" is weak. "Designed a website that increased conversions by 35%" is powerful. Quantify your impact wherever possible.</p>

<h2>Mistake #8: Too Much Text</h2>
<p>Your portfolio is not a novel. Use white space, headings, and visuals to break up content. Recruiters skim—make sure the key points are instantly visible.</p>

<h2>Mistake #9: Missing Call to Action</h2>
<p>Every page should guide visitors toward a specific action: contacting you, viewing your resume, or scheduling a call. A portfolio without direction is a missed opportunity.</p>

<h2>Mistake #10: No Personality</h2>
<p>Hiring is human. Let your personality come through in your writing, design choices, and the projects you choose to feature. People hire people, not portfolios.</p>

<p>NasHub portfolios are designed to avoid every one of these mistakes. Built by professionals, for professionals.</p>',
                'featured_image' => null,
                'status' => 'published',
                'meta_title' => '10 Portfolio Mistakes Costing You Job Offers | NasHub',
                'meta_description' => 'Avoid these 10 critical portfolio mistakes that are silently costing you job offers. Expert advice from hiring managers and career professionals.',
                'meta_keywords' => 'portfolio mistakes, job search tips, career advice, portfolio tips, hiring advice',
            ],
            [
                'title' => 'How Freelancers Can Command Higher Rates with a Stunning Portfolio',
                'excerpt' => 'Discover the proven strategies that top-earning freelancers use to attract premium clients and justify higher rates through their portfolios.',
                'content' => '<p class="lead">The freelance economy is booming, but so is the competition. The difference between earning £30/hour and £150/hour often comes down to one thing: how you present yourself.</p>

<h2>The Freelancer Portfolio Premium</h2>
<p>Our research shows that freelancers with professional portfolios command rates 40–60% higher than those who rely solely on platforms like Upwork or Fiverr. A portfolio signals that you are a serious professional, not a commodity.</p>

<h2>Strategies for Premium Positioning</h2>

<h3>Showcase Case Studies, Not Just Samples</h3>
<p>Instead of a gallery of images, present each project as a case study. Include the client\'s challenge, your solution, and the measurable results you delivered. This positions you as a strategic partner, not just a pair of hands.</p>

<h3>Specialise and Own Your Niche</h3>
<p>Generalists compete on price. Specialists command premiums. Use your portfolio to declare your expertise clearly. "I build high-converting Shopify stores for DTC brands" will attract better clients than "I build websites".</p>

<h3>Build Trust with Social Proof</h3>
<p>Feature testimonials, logos of past clients, and case studies prominently. Trust is the currency of freelance relationships. Your portfolio should make trust the easiest decision a potential client can make.</p>

<h3>Streamline the Onboarding Process</h3>
<p>Include a clear, step-by-step explanation of how you work. When clients understand your process upfront, they are more confident in hiring you and less likely to micromanage.</p>

<h2>Pricing Psychology and Portfolio Design</h2>
<p>A polished, professional portfolio signals that you invest in your business. Clients subconsciously associate quality design with quality work. If your portfolio looks cheap, they will assume your work is cheap too.</p>

<p>NasHub helps freelancers build portfolios that attract premium clients. Join hundreds of professionals who have transformed their freelance businesses with a stunning online presence.</p>',
                'featured_image' => null,
                'status' => 'published',
                'meta_title' => 'Command Higher Freelance Rates with a Professional Portfolio | NasHub',
                'meta_description' => 'Learn how top-earning freelancers use professional portfolios to attract premium clients and command rates 40-60% higher than the competition.',
                'meta_keywords' => 'freelance rates, premium clients, freelancer portfolio, higher income, freelance tips',
            ],
            [
                'title' => 'The Psychology of Design: How Your Portfolio Influences Hiring Decisions',
                'excerpt' => 'Explore the fascinating science behind first impressions and how design psychology can make or break your portfolio\'s effectiveness.',
                'content' => '<p class="lead">When a recruiter opens your portfolio, their brain makes dozens of subconscious judgments within milliseconds. Understanding this psychology gives you a powerful advantage in designing a portfolio that persuades.</p>

<h2>The 50-Millisecond Rule</h2>
<p>Research from Google and MIT confirms that users form an opinion about a website in as little as 50 milliseconds. That is 0.05 seconds to make a positive impression. Every visual element matters.</p>

<h2>Key Psychological Principles</h2>

<h3>The Halo Effect</h3>
<p>When something looks good, we subconsciously assume it works well too. A beautifully designed portfolio creates a halo that extends to perceptions of your competence, attention to detail, and professionalism. Invest in design—it pays dividends in perception.</p>

<h3>Colour Psychology</h3>
<p>Colours evoke powerful emotional responses. Blue conveys trust and reliability. Orange suggests creativity and confidence. Green implies growth and balance. Choose a colour palette that aligns with your professional brand and the emotions you want to evoke.</p>

<h3>Visual Hierarchy</h3>
<p>The human eye follows predictable patterns when scanning a page. Use size, contrast, and positioning to guide attention to your most important content. Your best work, your headline, and your call to action should be impossible to miss.</p>

<h3>Cognitive Fluency</h3>
<p>Information that is easy to process feels truer and more trustworthy. Clean layouts, readable typography, and intuitive navigation make your portfolio persuasive by reducing cognitive friction.</p>

<h3>Social Proof Bias</h3>
<p>We look to others when making decisions. Testimonials, client logos, and case studies tap into this bias, making visitors more likely to trust and engage with you.</p>

<h2>Putting Psychology into Practice</h2>
<p>Every element of your portfolio is an opportunity to build trust and persuade. From the fonts you choose to the spacing between paragraphs, design with intention.</p>

<p>NasHub portfolios are engineered with these psychological principles built in. Every template is optimised for maximum impact, so you can focus on your content knowing the design is working for you.</p>',
                'featured_image' => null,
                'status' => 'published',
                'meta_title' => 'Design Psychology: How Your Portfolio Influences Hiring | NasHub',
                'meta_description' => 'Discover the science of first impressions and how design psychology can make your portfolio more persuasive to recruiters and clients.',
                'meta_keywords' => 'design psychology, first impressions, portfolio design, visual hierarchy, colour psychology',
            ],
            [
                'title' => 'SEO for Portfolios: How to Get Found by Recruiters on Google',
                'excerpt' => 'Learn the essential SEO strategies that make your portfolio discoverable to recruiters searching for talent in your field.',
                'content' => '<p class="lead">You have built an amazing portfolio. But if recruiters cannot find it, does it exist? Search engine optimisation transforms your portfolio from a passive online presence into an active lead generation tool.</p>

<h2>Why Portfolio SEO Matters</h2>
<p>Recruiters increasingly use Google to find talent. When a hiring manager searches for "UX designer in London" or "React developer portfolio", you want your portfolio to appear on the first page of results. SEO makes that possible.</p>

<h2>Essential SEO Strategies for Your Portfolio</h2>

<h3>1. Keyword Research</h3>
<p>Identify the terms recruiters use to find talent in your field. Include your job title, specialisation, location, and key skills. Use these naturally throughout your portfolio content.</p>

<h3>2. Optimise Your Page Titles and Meta Descriptions</h3>
<p>Every page on your portfolio should have a unique, descriptive title tag and meta description. These are the snippets that appear in search results—make them compelling enough to earn the click.</p>

<h3>3. Structure Your Content with Headings</h3>
<p>Use proper heading hierarchy (H1, H2, H3) to help search engines understand the structure of your content. This improves your chances of ranking for relevant queries.</p>

<h3>4. Optimise Images</h3>
<p>Use descriptive file names and alt text for every image. Search engines cannot see images, but they can read alt text. This is a simple win that improves both accessibility and SEO.</p>

<h3>5. Build Internal and External Links</h3>
<p>Link between projects on your portfolio and link out to reputable sources. A healthy link profile signals to search engines that your site is valuable and authoritative.</p>

<h3>6. Keep Your Content Fresh</h3>
<p>Search engines favour regularly updated content. Add new projects, write case studies, and refresh your portfolio copy periodically. Fresh content signals that you are active and relevant.</p>

<h2>NasHub Handles the Technical SEO</h2>
<p>Every NasHub portfolio comes with built-in SEO optimisation: clean markup, fast loading speeds, mobile responsiveness, and easy meta tag management. You focus on showcasing your work; we make sure the world can find it.</p>',
                'featured_image' => null,
                'status' => 'published',
                'meta_title' => 'SEO for Portfolios: Get Discovered by Recruiters | NasHub',
                'meta_description' => 'Learn essential SEO strategies to make your portfolio discoverable to recruiters on Google. Optimise your online presence and attract more opportunities.',
                'meta_keywords' => 'portfolio SEO, get discovered, recruiter search, Google rankings, portfolio optimisation',
            ],
            [
                'title' => 'Success Story: How One Professional Landed Their Dream Role Through a NasHub Portfolio',
                'excerpt' => 'A real-life account of how investing in a professional portfolio transformed a career trajectory and opened doors that seemed impossible.',
                'content' => '<p class="lead">Sometimes, the right opportunity is just one click away. Here is the story of how Sarah, a marketing professional, transformed her career with a NasHub portfolio.</p>

<h2>Before NasHub: Stuck in a Rut</h2>
<p>Sarah had eight years of experience in digital marketing. Her CV was solid. Her results were impressive. But her job applications were going nowhere. After months of rejections and silence, she knew something had to change.</p>

<h2>The Turning Point</h2>
<p>Sarah discovered NasHub and decided to invest in a professional portfolio. She spent a weekend curating her best campaigns, writing detailed case studies, and designing a portfolio that reflected her strategic approach to marketing.</p>

<h2>Immediate Results</h2>
<p>Within two weeks of publishing her portfolio, Sarah received messages from three recruiters who had found her through Google. Her interview callback rate jumped from 10% to over 60%. Employers consistently mentioned her portfolio as the reason they reached out.</p>

<h2>Landing the Dream Role</h2>
<p>Sarah accepted a Head of Marketing position at a fast-growing tech company. During the final interview, the CEO told her: "Your portfolio showed us exactly what you are capable of. We knew you were the one before we even met you."</p>

<h2>Your Story Could Be Next</h2>
<p>Sarah\'s story is not unique. Hundreds of professionals have transformed their careers with NasHub portfolios. The common thread? They invested in presenting their work professionally and opportunities followed.</p>

<p>Your dream role is out there. Make sure your portfolio is ready when it comes calling.</p>',
                'featured_image' => null,
                'status' => 'published',
                'meta_title' => 'Success Story: Landed Dream Role with NasHub Portfolio',
                'meta_description' => 'Read how one professional transformed their career trajectory and landed their dream role after building a professional portfolio with NasHub.',
                'meta_keywords' => 'success story, career transformation, dream job, portfolio success, professional portfolio',
            ],
            [
                'title' => 'Portfolio Content Strategy: What to Write and How to Structure It for Maximum Impact',
                'excerpt' => 'Master the art of portfolio copywriting with proven frameworks for writing case studies, about pages, and project descriptions that convert.',
                'content' => '<p class="lead">Design gets attention, but content converts. The words you choose, the stories you tell, and the way you structure your portfolio content can be the difference between a casual browse and a serious job offer.</p>

<h2>The Portfolio Content Framework</h2>

<h3>1. The Hook</h3>
<p>Every project description needs a compelling opening. Start with the problem or challenge in a way that makes the reader want to know more. "Our client was losing 30% of users at checkout" is a stronger opening than "I worked on a checkout redesign."</p>

<h3>2. The Process</h3>
<p>Explain your methodology without getting bogged down in jargon. Show how you approached the problem, what research you did, what options you considered, and why you chose your path. This demonstrates strategic thinking.</p>

<h3>3. The Results</h3>
<p>Quantify everything you can. "Increased conversion by 25%" is good. "Increased conversion by 25% within three months, generating an additional £500K in annual revenue" is unforgettable. Use real numbers wherever possible.</p>

<h3>4. The Reflection</h3>
<p>What did you learn? What would you do differently? This shows growth mindset and self-awareness—traits that top employers value highly.</p>

<h2>Writing for Your Audience</h2>
<p>Different roles care about different things. Design-focused roles want to see your creative process. Business roles want to see impact and ROI. Technical roles want to see architecture and problem-solving. Tailor your content accordingly.</p>

<h2>Common Copywriting Mistakes</h2>
<ul>
<li>Using passive voice: "The website was designed" vs "I designed the website"</li>
<li>Being vague: "Helped improve metrics" vs "Improved click-through rate by 34%"</li>
<li>Overusing jargon: Clear communication is more impressive than buzzwords</li>
<li>Writing too much: Edit ruthlessly. Every sentence should earn its place</li>
</ul>

<p>NasHub portfolios provide the perfect canvas for your content. With clean layouts and typography designed for readability, your words will have the impact they deserve.</p>',
                'featured_image' => null,
                'status' => 'published',
                'meta_title' => 'Portfolio Content Strategy: Write Copy That Converts | NasHub',
                'meta_description' => 'Master portfolio copywriting with proven frameworks for case studies, about pages, and project descriptions that impress recruiters and win clients.',
                'meta_keywords' => 'portfolio copywriting, content strategy, case studies, portfolio writing, career storytelling',
            ],
            [
                'title' => 'The Future of Work: Why Every Professional Needs a Digital Presence in 2026 and Beyond',
                'excerpt' => 'Explore the megatrends shaping the future of work and why a professional online presence is no longer optional for career resilience.',
                'content' => '<p class="lead">The world of work is transforming at an unprecedented pace. Remote work, AI, the gig economy, and shifting employer expectations are reshaping what it means to be a professional. Your digital presence is your anchor in this changing landscape.</p>

<h2>Why Digital Presence Matters Now More Than Ever</h2>

<h3>The Rise of Portfolio-Based Hiring</h3>
<p>Companies are moving away from credential-based hiring toward skills-based hiring. They want to see what you can do, not just what degrees you hold. A portfolio is the most direct way to demonstrate capability.</p>

<h3>AI and the Democratisation of Tools</h3>
<p>As AI tools make certain tasks easier, the premium shifts to creativity, strategic thinking, and human judgment. Your portfolio is where you showcase these uniquely human skills that machines cannot replicate.</p>

<h3>The Portfolio Career</h3>
<p>More professionals are combining multiple income streams: a full-time role, freelance work, consulting, and side projects. A single portfolio that showcases all facets of your professional life is essential for managing this complexity.</p>

<h3>Global Competition and Opportunity</h3>
<p>Remote work means you are competing with professionals worldwide—but also opens doors to global opportunities. A strong digital presence ensures you are visible on the global stage.</p>

<h2>Building Career Resilience</h2>
<p>The professionals who thrive in uncertain times are those who invest in their personal brand, maintain visible proof of their capabilities, and nurture their professional networks. Your portfolio is the foundation of all three.</p>

<h2>Start Building Your Future Today</h2>
<p>The best time to build your portfolio was five years ago. The second best time is today. With NasHub, you can create a professional digital presence in hours, not weeks. Position yourself for the future of work.</p>',
                'featured_image' => null,
                'status' => 'published',
                'meta_title' => 'Future of Work: Why You Need a Digital Presence in 2026 | NasHub',
                'meta_description' => 'Explore the megatrends shaping the future of work and learn why every professional needs a strong digital presence for career resilience in 2026 and beyond.',
                'meta_keywords' => 'future of work, digital presence, career resilience, remote work, portfolio career, professional branding',
            ],
        ];

        $now = now();
        foreach ($posts as $i => $post) {
            BlogPost::create(array_merge($post, [
                'author_id' => $authorId,
                'published_at' => $now->copy()->subDays(count($posts) - $i),
                'og_title' => $post['meta_title'],
                'og_description' => $post['meta_description'],
                'slug' => \Illuminate\Support\Str::slug($post['title']),
            ]));
        }

        $this->command->info('10 blog posts seeded successfully.');
    }
}
