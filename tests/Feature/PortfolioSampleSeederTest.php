<?php

namespace Tests\Feature;

use App\Models\PortfolioProject;
use Database\Seeders\PortfolioSampleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioSampleSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_publishes_one_clearly_labeled_sample_per_portfolio_category(): void
    {
        $categories = config('portfolio.categories');

        $this->seed(PortfolioSampleSeeder::class);

        foreach ($categories as $category) {
            $this->assertDatabaseHas('portfolio_projects', [
                'category' => $category,
                'industry' => 'Illustrative sample',
                'summary' => 'Illustrative concept only—not a real client project. Replace this sample with an approved case study when ready.',
                'is_published' => true,
            ]);

            $project = PortfolioProject::query()->where('category', $category)->firstOrFail();
            $this->assertNotNull($project->image_path);
            $this->assertFileExists(public_path($project->image_path));
        }

        $customizedProject = PortfolioProject::query()
            ->where('category', $categories[0])
            ->firstOrFail();
        $customizedProject->image_path = 'portfolio/approved-client-image.webp';
        $customizedProject->save();

        $this->seed(PortfolioSampleSeeder::class);

        $this->assertDatabaseCount('portfolio_projects', count($categories));
        $this->assertSame('portfolio/approved-client-image.webp', $customizedProject->fresh()->image_path);
    }
}
