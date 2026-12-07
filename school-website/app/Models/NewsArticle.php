<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsArticle extends Model
{
    public const CATEGORY_BERITA = 'berita';

    public const CATEGORY_PRESTASI = 'prestasi';

    public const CATEGORY_PENGUMUMAN = 'pengumuman';

    protected $fillable = [
        'major_id',
        'title',
        'slug',
        'category',
        'tags',
        'summary',
        'content',
        'image_path',
        'image_alt',
        'image_width',
        'image_height',
        'is_poster',
        'is_featured',
        'is_published',
        'author_name',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'is_poster' => 'boolean',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at');
    }

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            self::CATEGORY_PRESTASI => 'Prestasi',
            self::CATEGORY_PENGUMUMAN => 'Pengumuman',
            default => 'Berita',
        };
    }

    public function readingMinutes(): int
    {
        $words = str_word_count(strip_tags((string) $this->content));

        return max(1, (int) ceil($words / 200));
    }

    public function imageUrl(): ?string
    {
        return MediaUrl::resolve($this->image_path);
    }
}
