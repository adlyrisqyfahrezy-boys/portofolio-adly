<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Major extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'short_name',
        'study_duration',
        'tagline',
        'summary',
        'description',
        'competencies',
        'supporting_facilities',
        'career_prospects',
        'learning_focus',
        'graduate_output',
        'class_count',
        'total_capacity',
        'class_distribution',
        'special_subjects',
        'general_subjects',
        'portal_url',
        'logo_path',
        'cover_image_path',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'competencies' => 'array',
            'supporting_facilities' => 'array',
            'career_prospects' => 'array',
            'class_distribution' => 'array',
            'special_subjects' => 'array',
            'general_subjects' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class)->where('is_active', true)->orderBy('sort_order');
    }

    public function newsArticles(): HasMany
    {
        return $this->hasMany(NewsArticle::class)->published()->latest('published_at');
    }

    public function logoUrl(): ?string
    {
        return MediaUrl::resolve($this->logo_path);
    }

    public function coverImageUrl(): ?string
    {
        return MediaUrl::resolve($this->cover_image_path);
    }
}
