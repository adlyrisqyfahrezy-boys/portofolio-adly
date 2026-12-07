<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Facility extends Model
{
    protected $fillable = [
        'major_id',
        'name',
        'slug',
        'category',
        'summary',
        'description',
        'function_note',
        'image_path',
        'image_alt',
        'gallery',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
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

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    public function imageUrl(): ?string
    {
        return MediaUrl::resolve($this->image_path);
    }
}
