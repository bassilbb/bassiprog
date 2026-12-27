<?php

namespace App\Models;

use Database\Factories\PortfolioProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioProject extends Model
{
    /** @use HasFactory<PortfolioProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'industry',
        'summary',
        'challenge',
        'solution',
        'process',
        'technologies',
        'results',
        'image_path',
        'gallery_images',
        'live_url',
        'project_status',
        'is_published',
        'is_featured',
        'display_order',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return str_starts_with($this->image_path, 'assets/')
            ? asset($this->image_path)
            : asset('storage/'.$this->image_path);
    }
}
