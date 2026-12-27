<?php

namespace App\Http\Controllers;

use App\Http\Requests\SavePortfolioProjectRequest;
use App\Models\PortfolioProject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class AdminPortfolioProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => PortfolioProject::query()->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new PortfolioProject,
            'categories' => config('portfolio.categories'),
        ]);
    }

    public function store(SavePortfolioProjectRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $project = new PortfolioProject(Arr::except($validated, [
            'image',
            'remove_image',
            'is_published',
            'gallery_images',
            'remove_gallery_images',
        ]));

        $coverUpload = $validated['image'] ?? null;
        $galleryUploads = $validated['gallery_images'] ?? [];
        $storedImages = $this->storeImages(array_merge(
            $coverUpload instanceof UploadedFile ? [$coverUpload] : [],
            $galleryUploads,
        ));

        if ($coverUpload instanceof UploadedFile) {
            $project->image_path = $storedImages[0];
            $storedImages = array_slice($storedImages, 1);
        }

        $project->gallery_images = $storedImages;
        $project->is_published = $request->boolean('is_published');
        $project->published_at = $project->is_published ? now() : null;
        $project->save();

        return to_route('admin.projects.index')->with('success', 'Project saved.');
    }

    public function edit(PortfolioProject $project): View
    {
        return view('admin.projects.form', [
            'project' => $project,
            'categories' => config('portfolio.categories'),
        ]);
    }

    public function update(SavePortfolioProjectRequest $request, PortfolioProject $project): RedirectResponse
    {
        $validated = $request->validated();
        $previousImage = $project->image_path;
        $previousGallery = $project->gallery_images ?? [];
        $requestedRemovals = array_filter(
            $validated['remove_gallery_images'] ?? [],
            'is_string',
        );
        $removedGallery = array_intersect($requestedRemovals, $previousGallery);
        $retainedGallery = array_values(array_diff($previousGallery, $removedGallery));
        $coverUpload = $validated['image'] ?? null;
        $galleryUploads = $validated['gallery_images'] ?? [];
        $storedImages = $this->storeImages(array_merge(
            $coverUpload instanceof UploadedFile ? [$coverUpload] : [],
            $galleryUploads,
        ));

        $project->fill(Arr::except($validated, [
            'image',
            'remove_image',
            'is_published',
            'gallery_images',
            'remove_gallery_images',
        ]));

        if ($coverUpload instanceof UploadedFile) {
            $project->image_path = $storedImages[0];
            $storedImages = array_slice($storedImages, 1);
        } elseif ($request->boolean('remove_image')) {
            $project->image_path = null;
        }

        $project->gallery_images = array_merge($retainedGallery, $storedImages);
        $project->is_published = $request->boolean('is_published');
        $project->published_at = $project->is_published ? ($project->published_at ?? now()) : null;
        $project->save();

        $imagesToDelete = array_diff($previousGallery, $project->gallery_images ?? []);

        if ($previousImage && ($coverUpload instanceof UploadedFile || $request->boolean('remove_image'))) {
            $imagesToDelete[] = $previousImage;
        }

        $failedImages = array_values(array_filter(
            array_unique($imagesToDelete),
            fn (string $imagePath): bool => ! $this->deleteImage($imagePath),
        ));

        if ($failedImages !== []) {
            Log::warning('One or more replaced portfolio images could not be removed.', [
                'project_id' => $project->id,
                'image_paths' => $failedImages,
            ]);

            return to_route('admin.projects.index')->with(
                'warning',
                'Project updated, but one or more previous images could not be removed.',
            );
        }

        return to_route('admin.projects.index')->with('success', 'Project updated.');
    }

    public function destroy(PortfolioProject $project): RedirectResponse
    {
        $imagePaths = array_filter(array_merge(
            [$project->image_path],
            $project->gallery_images ?? [],
        ));
        $project->delete();

        $failedImages = array_values(array_filter(
            array_unique($imagePaths),
            fn (string $imagePath): bool => ! $this->deleteImage($imagePath),
        ));

        if ($failedImages !== []) {
            Log::warning('One or more deleted portfolio project images could not be removed.', [
                'project_id' => $project->id,
                'image_paths' => $failedImages,
            ]);

            return to_route('admin.projects.index')->with(
                'warning',
                'Project deleted, but one or more of its images could not be removed.',
            );
        }

        return to_route('admin.projects.index')->with('success', 'Project deleted.');
    }

    private function storeImage(UploadedFile $image): string
    {
        if (! function_exists('imagewebp')) {
            throw new RuntimeException('Portfolio image optimization requires GD with WebP support.');
        }

        $contents = file_get_contents($image->getPathname());

        if (! is_string($contents)) {
            throw new RuntimeException('The uploaded project image could not be read.');
        }

        $source = imagecreatefromstring($contents);

        if ($source === false) {
            throw new RuntimeException('The uploaded project image could not be decoded.');
        }

        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $scale = min(1, 1600 / $sourceWidth, 1200 / $sourceHeight);
        $width = max(1, (int) round($sourceWidth * $scale));
        $height = max(1, (int) round($sourceHeight * $scale));
        $optimized = imagecreatetruecolor($width, $height);

        if ($optimized === false) {
            imagedestroy($source);

            throw new RuntimeException('Memory could not be allocated to optimize the project image.');
        }

        imagealphablending($optimized, false);
        imagesavealpha($optimized, true);

        if (! imagecopyresampled($optimized, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight)) {
            imagedestroy($source);
            imagedestroy($optimized);

            throw new RuntimeException('The uploaded project image could not be resized.');
        }

        ob_start();
        $encoded = imagewebp($optimized, null, 82);
        $webp = ob_get_clean();
        imagedestroy($source);
        imagedestroy($optimized);

        if (! $encoded || ! is_string($webp) || $webp === '') {
            throw new RuntimeException('The uploaded project image could not be encoded as WebP.');
        }

        $path = 'portfolio/'.Str::uuid().'.webp';

        if (! Storage::disk('public')->put($path, $webp)) {
            throw new RuntimeException('The optimized project image could not be stored.');
        }

        return $path;
    }

    /**
     * @param  array<int, UploadedFile>  $images
     * @return array<int, string>
     */
    private function storeImages(array $images): array
    {
        $paths = [];

        try {
            foreach ($images as $image) {
                $paths[] = $this->storeImage($image);
            }
        } catch (RuntimeException $exception) {
            foreach ($paths as $path) {
                if (! $this->deleteImage($path)) {
                    Log::warning('A partially stored portfolio image could not be removed.', [
                        'image_path' => $path,
                    ]);
                }
            }

            throw $exception;
        }

        return $paths;
    }

    private function deleteImage(string $path): bool
    {
        if (str_starts_with($path, 'assets/')) {
            return true;
        }

        return Storage::disk('public')->delete($path);
    }
}
