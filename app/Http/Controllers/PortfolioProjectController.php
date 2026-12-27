<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioProjectController extends Controller
{
    public function index(Request $request): View
    {
        $categories = config('portfolio.categories');
        $selectedCategory = $request->query('category');

        if (! in_array($selectedCategory, $categories, true)) {
            $selectedCategory = null;
        }

        $projects = PortfolioProject::query()
            ->where('is_published', true)
            ->when(
                $selectedCategory,
                fn (Builder $query): Builder => $query->where('category', $selectedCategory),
            )
            ->orderByDesc('is_featured')
            ->orderBy('display_order')
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('portfolio', [
            'projects' => $projects,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    public function show(string $project): View
    {
        $project = PortfolioProject::query()
            ->where('slug', $project)
            ->where('is_published', true)
            ->firstOrFail();

        $relatedProjects = PortfolioProject::query()
            ->where('is_published', true)
            ->where('id', '!=', $project->id)
            ->orderByDesc('is_featured')
            ->orderBy('display_order')
            ->latest('published_at')
            ->limit(3)
            ->get();

        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'CreativeWork',
            'name' => $project->title,
            'description' => $project->summary,
            'url' => route('portfolio.show', ['project' => $project->slug]),
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('company.legal_name'),
            ],
        ];

        if ($project->image_url) {
            $structuredData['image'] = $project->image_url;
        }

        return view('portfolio.show', [
            'project' => $project,
            'technologies' => array_filter(array_map('trim', explode(',', $project->technologies))),
            'relatedProjects' => $relatedProjects,
            'structuredData' => $structuredData,
        ]);
    }
}
