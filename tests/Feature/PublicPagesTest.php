<?php

namespace Tests\Feature;

use App\Models\PortfolioProject;
use Database\Seeders\PortfolioSampleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_successfully(): void
    {
        foreach ([
            '/',
            '/about',
            '/services',
            '/process',
            '/portfolio',
            '/insights',
            '/contact',
            '/privacy-policy',
            '/terms-of-service',
        ] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_homepage_highlights_the_companys_core_service_areas(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('aria-label="Core services"', false)
            ->assertSee('Software Development')
            ->assertSee('Web &amp; Mobile Apps', false)
            ->assertSee('Business Automation')
            ->assertSee('Technology Consulting');
    }

    public function test_public_page_navigation_and_footers_display_the_company_logo(): void
    {
        $project = PortfolioProject::factory()->create([
            'is_published' => true,
            'published_at' => now(),
        ]);
        $logoPath = 'assets/images/brand/bassiprog-logo.png';

        foreach ([
            '/',
            '/about',
            '/services',
            route('services.show', ['service' => 'software-development']),
            '/process',
            '/portfolio',
            route('portfolio.show', ['project' => $project->slug]),
            '/insights',
            '/contact',
        ] as $path) {
            $response = $this->get($path)->assertOk()->assertSee($logoPath, false);
            $this->assertGreaterThanOrEqual(1, substr_count($response->getContent(), 'class="brand'), "Expected a header or footer brand on {$path}.");
        }

        $this->assertFileExists(public_path($logoPath));
    }

    public function test_selected_public_pages_render_accessible_hero_images(): void
    {
        $heroImages = [
            '/services' => [
                'path' => 'assets/images/services/software-development.svg',
                'alt' => 'Illustration of custom software systems for business operations',
                'caption' => 'Illustrative software engineering artwork.',
            ],
            '/process' => [
                'path' => 'assets/images/workflow-automation.webp',
                'alt' => 'Illustrative workflow diagram showing connected steps and approvals',
                'caption' => 'Illustrative workflow example.',
            ],
            '/portfolio' => [
                'path' => 'assets/images/dashboard-concept.webp',
                'alt' => 'Illustrative dashboard concept; not a published BASSIPROG client project',
                'caption' => 'Illustrative interface concept—not a client project.',
            ],
            '/insights' => [
                'path' => 'assets/images/services/web-design-development.svg',
                'alt' => 'Illustration of a responsive digital publishing and web design interface',
                'caption' => 'Editorial illustration.',
            ],
            '/contact' => [
                'path' => 'assets/images/services/technology-consulting.svg',
                'alt' => 'Illustration representing technology consulting and project discussions',
                'caption' => 'Illustrative technology consulting artwork.',
            ],
        ];

        foreach ($heroImages as $path => $image) {
            $response = $this->get($path)->assertOk();

            $response->assertSee('class="page-hero-image"', false)
                ->assertSee('class="page-hero', false)
                ->assertDontSee('signature-page-hero', false)
                ->assertSee($image['path'], false)
                ->assertSee('alt="'.$image['alt'].'"', false)
                ->assertSee($image['caption']);

            $this->assertFileExists(public_path($image['path']));
        }
    }

    public function test_about_and_portfolio_use_the_homepage_hero_background(): void
    {
        foreach (['/about', '/portfolio'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('class="page-hero image-page-hero homepage-hero-background"', false);
        }
    }

    public function test_portfolio_samples_show_distinct_labeled_concept_artwork(): void
    {
        $this->seed(PortfolioSampleSeeder::class);

        $response = $this->get(route('portfolio'))
            ->assertOk()
            ->assertSee('data-portfolio-filters', false)
            ->assertSee('data-portfolio-grid', false)
            ->assertSee('Illustrative concept')
            ->assertSee('data-portfolio-link', false);

        foreach (PortfolioProject::query()->where('is_published', true)->get() as $project) {
            $response->assertSee($project->image_path)
                ->assertSee($project->title.' illustrative concept artwork');

            $this->assertFileExists(public_path($project->image_path));
        }
    }

    public function test_portfolio_orders_featured_projects_and_filters_by_category(): void
    {
        $featuredLater = PortfolioProject::factory()->create([
            'title' => 'Featured Later',
            'category' => config('portfolio.categories')[0],
            'is_published' => true,
            'is_featured' => true,
            'display_order' => 3,
            'published_at' => now(),
        ]);
        PortfolioProject::factory()->create([
            'title' => 'Featured First',
            'category' => config('portfolio.categories')[0],
            'is_published' => true,
            'is_featured' => true,
            'display_order' => 1,
            'published_at' => now(),
        ]);
        PortfolioProject::factory()->create([
            'title' => 'Regular Project',
            'category' => config('portfolio.categories')[0],
            'is_published' => true,
            'display_order' => 0,
            'published_at' => now(),
        ]);
        PortfolioProject::factory()->create([
            'title' => 'Different Category',
            'category' => config('portfolio.categories')[1],
            'is_published' => true,
            'published_at' => now(),
        ]);
        PortfolioProject::factory()->create([
            'title' => 'Private Draft',
            'is_published' => false,
        ]);

        $this->get(route('portfolio'))
            ->assertOk()
            ->assertSeeInOrder(['Featured First', 'Featured Later', 'Regular Project'])
            ->assertDontSee('Private Draft');

        $this->get(route('portfolio', ['category' => $featuredLater->category]))
            ->assertOk()
            ->assertSee($featuredLater->category.' projects')
            ->assertSee('Featured First')
            ->assertSee('Featured Later')
            ->assertDontSee('Different Category');
    }

    public function test_project_detail_displays_gallery_live_link_and_social_image(): void
    {
        $project = PortfolioProject::factory()->create([
            'industry' => 'Illustrative sample',
            'image_path' => 'assets/images/portfolio/responsive-website.svg',
            'gallery_images' => ['portfolio/gallery-image.webp'],
            'live_url' => 'https://example.test/project',
            'project_status' => 'Live',
            'is_featured' => true,
            'is_published' => true,
        ]);

        $this->get(route('portfolio.show', $project->slug))
            ->assertOk()
            ->assertSee('Original concept artwork created for this illustrative sample.')
            ->assertSee('assets/images/portfolio/responsive-website.svg')
            ->assertSee('storage/portfolio/gallery-image.webp')
            ->assertSee('href="https://example.test/project" target="_blank" rel="noopener noreferrer"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('Featured project');
    }

    public function test_public_pages_and_admin_login_render_theme_controls_and_branding(): void
    {
        foreach ([
            '/',
            '/about',
            '/services',
            '/services/software-development',
            '/process',
            '/portfolio',
            '/insights',
            '/contact',
            '/privacy-policy',
            '/terms-of-service',
            '/admin/login',
        ] as $path) {
            $response = $this->get($path)
                ->assertOk()
                ->assertSee('data-theme-toggle', false)
                ->assertSee('data-theme-label', false)
                ->assertSee('rel="icon"', false)
                ->assertSee('bassiprofaviconlogo.png', false);

            if ($path === '/admin/login') {
                $response
                    ->assertSee('assets/images/brand/bassiprog-logo.png', false)
                    ->assertSee('data-password-toggle', false);
            }
        }
    }

    public function test_each_service_has_a_dedicated_page_and_metadata(): void
    {
        $services = config('digital_services');
        $visuals = [];

        foreach ($services as $slug => $service) {
            $this->get(route('services.show', ['service' => $slug]))
                ->assertOk()
                ->assertSee($service['title'])
                ->assertSee('Frequently asked questions')
                ->assertSee('application/ld+json')
                ->assertSee('class="page-hero"', false)
                ->assertDontSee('signature-service-detail-hero', false)
                ->assertSee('assets/images/'.$service['visual'])
                ->assertSee('assets/images/'.$service['support_visual']);

            $this->assertFileExists(public_path('assets/images/'.$service['visual']));
            $this->assertFileExists(public_path('assets/images/'.$service['support_visual']));
            $visuals[] = $service['visual'];
        }

        $this->assertCount(count($services), array_unique($visuals));
    }

    public function test_every_process_stage_has_a_local_illustration(): void
    {
        $stages = ['discovery', 'strategy', 'design', 'development', 'testing', 'deployment', 'support'];
        $response = $this->get('/process')->assertOk();

        foreach ($stages as $stage) {
            $path = 'assets/images/process/'.$stage.'.svg';

            $response->assertSee($path);
            $this->assertFileExists(public_path($path));
        }
    }

    public function test_unknown_service_returns_not_found(): void
    {
        $this->get('/services/not-a-real-service')->assertNotFound();
    }

    public function test_sitemap_includes_each_service_page(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        foreach (array_keys(config('digital_services')) as $slug) {
            $response->assertSee(route('services.show', ['service' => $slug]));
        }
    }
}
