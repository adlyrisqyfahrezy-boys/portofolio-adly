<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    public const TYPE_PHOTO = 'photo';

    public const TYPE_VIDEO = 'video';

    protected $fillable = [
        'title',
        'type',
        'category',
        'description',
        'image_path',
        'image_alt',
        'video_platform',
        'video_url',
        'embed_url',
        'is_published',
        'published_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }

    public function scopePhotos(Builder $query): Builder
    {
        return $query->published()->where('type', self::TYPE_PHOTO);
    }

    public function scopeVideos(Builder $query): Builder
    {
        return $query->published()->where('type', self::TYPE_VIDEO);
    }

    public function youtubeId(): ?string
    {
        if ($this->video_platform !== 'youtube' || ! $this->embed_url) {
            return null;
        }

        if (preg_match('#/embed/([A-Za-z0-9_-]+)#', $this->embed_url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public function thumbnailUrl(): ?string
    {
        if ($this->image_path) {
            return MediaUrl::resolve($this->image_path);
        }

        $ytId = $this->youtubeId();

        return $ytId ? "https://i.ytimg.com/vi/{$ytId}/hqdefault.jpg" : null;
    }

    public function imageUrl(): ?string
    {
        return MediaUrl::resolve($this->image_path);
    }
}
