<?php

namespace Tests\Feature;

use App\Models\PortfolioProject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_visitors_are_redirected_from_project_management(): void
    {
        $this->get(route('admin.projects.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_regular_users_are_logged_out_and_redirected_from_admin_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.projects.index'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_regular_users_cannot_sign_in_as_administrators(): void
    {
        $user = User::factory()->create();

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_administrator_can_sign_in_and_sign_out(): void
    {
        $administrator = $this->administrator();

        $this->post(route('admin.login.store'), [
            'email' => $administrator->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.projects.index'));

        $this->assertAuthenticatedAs($administrator);
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_administrator_pages_render_the_sidebar_navigation(): void
    {
        $administrator = $this->administrator();

        foreach ([
            route('admin.projects.index'),
            route('admin.projects.create'),
            route('admin.enquiries.index'),
        ] as $path) {
            $this->actingAs($administrator)
                ->get($path)
                ->assertOk()
                ->assertSee('data-admin-sidebar', false)
                ->assertSee('data-admin-sidebar-toggle', false)
                ->assertSee('assets/images/brand/bassiprog-logo.png', false)
                ->assertSee('aria-current="page"', false);
        }

        $this->assertFileExists(public_path('assets/images/brand/bassiprog-logo.png'));
    }

    public function test_project_creation_form_renders_a_private_case_study_preview(): void
    {
        $this->actingAs($this->administrator())
            ->get(route('admin.projects.create'))
            ->assertOk()
            ->assertSee('data-project-preview-form', false)
            ->assertSee('data-project-preview-toggle', false)
            ->assertSee('id="admin-project-preview"', false)
            ->assertSee('data-preview-title', false)
            ->assertSee('data-preview-image', false)
            ->assertSee('data-preview-gallery', false)
            ->assertSee('name="live_url"', false)
            ->assertSee('name="project_status"', false)
            ->assertSee('Preview only. This will not save or publish the project.');
    }

    public function test_administrator_can_create_a_draft_and_publish_its_case_study(): void
    {
        $administrator = $this->administrator();

        $this->actingAs($administrator)
            ->post(route('admin.projects.store'), $this->projectData())
            ->assertRedirect(route('admin.projects.index'));

        $project = PortfolioProject::query()->where('slug', 'approved-client-portal')->firstOrFail();
        $this->assertFalse($project->is_published);
        $this->get(route('portfolio'))->assertDontSee('Approved Client Portal');
        $this->get(route('portfolio.show', $project->slug))->assertNotFound();

        $this->put(route('admin.projects.update', $project), $this->projectData([
            'is_published' => '1',
        ]))->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseHas('portfolio_projects', [
            'id' => $project->id,
            'slug' => 'approved-client-portal',
            'is_published' => true,
        ]);
        $this->get(route('portfolio'))->assertOk()->assertSee('Approved Client Portal');
        $this->get(route('portfolio.show', $project->slug))
            ->assertOk()
            ->assertSee('The approved case study challenge.');
    }

    public function test_project_upload_validation_rejects_non_image_files(): void
    {
        $administrator = $this->administrator();

        $this->actingAs($administrator)
            ->from(route('admin.projects.create'))
            ->post(route('admin.projects.store'), $this->projectData([
                'image' => UploadedFile::fake()->create('payload.txt', 1, 'text/plain'),
            ]))
            ->assertRedirect(route('admin.projects.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('portfolio_projects', 0);
    }

    public function test_project_upload_validation_rejects_images_over_the_dimension_limit(): void
    {
        $administrator = $this->administrator();

        $this->actingAs($administrator)
            ->from(route('admin.projects.create'))
            ->post(route('admin.projects.store'), $this->projectData([
                'image' => UploadedFile::fake()->image('oversized.png', 3001, 100),
            ]))
            ->assertRedirect(route('admin.projects.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('portfolio_projects', 0);
    }

    public function test_administrator_can_upload_and_delete_a_project_image(): void
    {
        Storage::fake('public');
        $administrator = $this->administrator();

        $this->actingAs($administrator)
            ->post(route('admin.projects.store'), $this->projectData([
                'image' => UploadedFile::fake()->image('cover.png', 1800, 900),
            ]))
            ->assertRedirect(route('admin.projects.index'));

        $project = PortfolioProject::query()->where('slug', 'approved-client-portal')->firstOrFail();
        $this->assertStringEndsWith('.webp', $project->image_path);
        Storage::disk('public')->assertExists($project->image_path);
        $storedImage = Storage::disk('public')->get($project->image_path);
        $imageMetadata = getimagesizefromstring($storedImage);
        $this->assertSame(IMAGETYPE_WEBP, $imageMetadata[2]);
        $this->assertSame(1600, $imageMetadata[0]);
        $this->assertSame(800, $imageMetadata[1]);

        $this->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseMissing('portfolio_projects', ['id' => $project->id]);
        Storage::disk('public')->assertMissing($project->image_path);
    }

    public function test_administrator_can_save_gallery_and_showcase_metadata(): void
    {
        Storage::fake('public');
        $administrator = $this->administrator();

        $this->actingAs($administrator)
            ->post(route('admin.projects.store'), $this->projectData([
                'live_url' => 'https://example.test/project',
                'project_status' => 'Live',
                'is_featured' => '1',
                'display_order' => '4',
                'gallery_images' => [
                    UploadedFile::fake()->image('dashboard.png', 1200, 800),
                    UploadedFile::fake()->image('mobile.png', 900, 1200),
                ],
            ]))
            ->assertRedirect(route('admin.projects.index'));

        $project = PortfolioProject::query()->where('slug', 'approved-client-portal')->firstOrFail();

        $this->assertSame('https://example.test/project', $project->live_url);
        $this->assertSame('Live', $project->project_status);
        $this->assertTrue($project->is_featured);
        $this->assertSame(4, $project->display_order);
        $this->assertCount(2, $project->gallery_images);

        foreach ($project->gallery_images as $imagePath) {
            $this->assertStringEndsWith('.webp', $imagePath);
            Storage::disk('public')->assertExists($imagePath);
        }
    }

    public function test_project_live_url_rejects_non_http_protocols(): void
    {
        $this->actingAs($this->administrator())
            ->from(route('admin.projects.create'))
            ->post(route('admin.projects.store'), $this->projectData([
                'live_url' => 'javascript:alert(1)',
            ]))
            ->assertRedirect(route('admin.projects.create'))
            ->assertSessionHasErrors('live_url');

        $this->assertDatabaseCount('portfolio_projects', 0);
    }

    public function test_administrator_can_remove_selected_gallery_images(): void
    {
        Storage::fake('public');
        $administrator = $this->administrator();
        $removedImage = 'portfolio/remove-this.webp';
        $retainedImage = 'portfolio/keep-this.webp';
        Storage::disk('public')->put($removedImage, 'image');
        Storage::disk('public')->put($retainedImage, 'image');
        $project = PortfolioProject::factory()->create([
            'gallery_images' => [$removedImage, $retainedImage],
        ]);

        $this->actingAs($administrator)
            ->put(route('admin.projects.update', $project), $this->projectData([
                'remove_gallery_images' => [$removedImage],
            ]))
            ->assertRedirect(route('admin.projects.index'));

        $this->assertSame([$retainedImage], $project->fresh()->gallery_images);
        Storage::disk('public')->assertMissing($removedImage);
        Storage::disk('public')->assertExists($retainedImage);
    }

    public function test_gallery_limit_includes_existing_images(): void
    {
        Storage::fake('public');
        $administrator = $this->administrator();
        $existingImages = array_map(
            fn (int $number): string => "portfolio/existing-{$number}.webp",
            range(1, 8),
        );
        $project = PortfolioProject::factory()->create(['gallery_images' => $existingImages]);

        $this->actingAs($administrator)
            ->from(route('admin.projects.edit', $project))
            ->put(route('admin.projects.update', $project), $this->projectData([
                'gallery_images' => [UploadedFile::fake()->image('extra.png')],
            ]))
            ->assertRedirect(route('admin.projects.edit', $project))
            ->assertSessionHasErrors('gallery_images');

        $this->assertSame($existingImages, $project->fresh()->gallery_images);
    }

    public function test_public_case_studies_escape_project_content(): void
    {
        $unsafeContent = '<script>alert(1)</script>';
        $project = PortfolioProject::factory()->create([
            'title' => $unsafeContent,
            'slug' => 'safe-output-test',
            'summary' => $unsafeContent,
            'challenge' => $unsafeContent,
            'solution' => $unsafeContent,
            'process' => $unsafeContent,
            'technologies' => $unsafeContent,
            'results' => $unsafeContent,
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->get(route('portfolio.show', $project->slug))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee($unsafeContent, false);
    }

    /**
     * @return array<string, mixed>
     */
    private function projectData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Approved Client Portal',
            'slug' => 'approved-client-portal',
            'category' => config('portfolio.categories')[0],
            'industry' => 'Professional Services',
            'summary' => 'A verified client portal case study.',
            'challenge' => 'The approved case study challenge.',
            'solution' => 'The approved case study solution.',
            'process' => 'The approved case study process.',
            'technologies' => 'Laravel, MySQL',
        ], $overrides);
    }

    private function administrator(): User
    {
        $administrator = User::factory()->create();
        $administrator->forceFill(['is_admin' => true])->save();

        return $administrator;
    }
}
