<?php

namespace App\Http\Requests;

use App\Models\PortfolioProject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SavePortfolioProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        $project = $this->route('project');
        $projectId = $project instanceof PortfolioProject ? $project->getKey() : null;
        $slugRule = Rule::unique('portfolio_projects', 'slug');

        if ($projectId !== null) {
            $slugRule->ignore($projectId);
        }

        return [
            'title' => ['required', 'string', 'max:180'],
            'slug' => [
                'required',
                'string',
                'alpha_dash',
                'max:200',
                $slugRule,
            ],
            'category' => ['required', Rule::in(config('portfolio.categories'))],
            'industry' => ['nullable', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:300'],
            'challenge' => ['required', 'string', 'max:5000'],
            'solution' => ['required', 'string', 'max:5000'],
            'process' => ['required', 'string', 'max:5000'],
            'technologies' => ['required', 'string', 'max:1000'],
            'results' => ['nullable', 'string', 'max:5000'],
            'live_url' => ['nullable', 'url:http,https', 'max:2048'],
            'project_status' => ['nullable', Rule::in(['Live', 'Completed', 'In Development'])],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'is_featured' => ['nullable', 'boolean'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'dimensions:max_width=3000,max_height=3000',
                'max:5120',
            ],
            'gallery_images' => ['nullable', 'array', 'max:8'],
            'gallery_images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'dimensions:max_width=3000,max_height=3000',
                'max:5120',
            ],
            'remove_gallery_images' => ['nullable', 'array'],
            'remove_gallery_images.*' => ['string', 'max:255'],
            'remove_image' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $project = $this->route('project');
                $existingImages = $project instanceof PortfolioProject
                    ? ($project->gallery_images ?? [])
                    : [];
                $requestedRemovals = $this->input('remove_gallery_images', []);
                $uploads = $this->file('gallery_images', []);

                if (! is_array($requestedRemovals)) {
                    $requestedRemovals = [];
                }

                if (! is_array($uploads)) {
                    $uploads = [];
                }

                $removalCount = count(array_intersect($requestedRemovals, $existingImages));

                if (count($existingImages) - $removalCount + count($uploads) > 8) {
                    $validator->errors()->add('gallery_images', 'A project can have up to 8 gallery images. Remove existing images before adding more.');
                }
            },
        ];
    }
}
