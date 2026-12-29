<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsArticle extends Model
{
    use \App\Models\Concerns\UsesUtcTimestamps;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_READY = 'ready';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_FAILED = 'failed';

    protected $guarded = ['id'];
    protected $hidden = [
        'content', 'content_hash', 'title_hash', 'url_hash', 'editorial_category',
        'ai_title', 'ai_summary', 'ai_content', 'ai_tags', 'ai_meta_title',
        'ai_meta_description', 'editorial_status', 'rewrite_model', 'rewrite_version',
        'rewrite_source_hash', 'rewrite_error', 'rewrite_retry_at', 'rewritten_at',
        'generated_thumbnail_path', 'thumbnail_model', 'thumbnail_status', 'thumbnail_attempts', 'thumbnail_generated_at',
    ];
    protected $casts = [
        'tags' => 'array', 'published_at' => 'datetime', 'fetched_at' => 'datetime',
        'last_seen_at' => 'datetime', 'is_featured' => 'boolean', 'is_trending' => 'boolean',
        'editorial_category' => 'boolean', 'ai_tags' => 'array', 'rewrite_version' => 'integer',
        'rewrite_retry_at' => 'datetime', 'rewritten_at' => 'datetime',
        'thumbnail_generated_at' => 'datetime', 'thumbnail_attempts' => 'integer',
    ];
    public function source() { return $this->belongsTo(NewsSource::class); }
    public function category() { return $this->belongsTo(NewsCategory::class); }

    public function getImageUrlAttribute($value): ?string
    {
        if (! empty($this->attributes['generated_thumbnail_path']) && $this->slug) {
            return route('technology-news.thumbnail', [
                'slug' => $this->slug,
                'v' => $this->thumbnail_generated_at?->timestamp,
            ], false);
        }

        return $value;
    }

    public function getImageAltAttribute($value): ?string
    {
        if (! empty($this->attributes['generated_thumbnail_path'])) {
            return 'AI-generated editorial illustration for '.($this->ai_title ?: $this->title);
        }

        return $value ?: $this->title;
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->where('editorial_status', self::STATUS_PUBLISHED)
            ->whereNotNull('rewritten_at')->whereNotNull('ai_title')->whereNotNull('ai_summary')
            ->whereNotNull('ai_content')->where('rewrite_version', '>=', 2)
            ->whereColumn('rewrite_source_hash', 'content_hash')->where('published_at', '<=', now('UTC'))
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->whereHas('source', fn ($q) => $q->where('is_active', true)->where('allow_ai_rewrite', true)->where(fn ($m) => $m->where('allow_feed_content', true)->orWhere('rewrite_mode', 'brief'))->whereNotNull('permissions_verified_at')->whereNotNull('permission_reference')->whereIn('display_mode', ['headline', 'excerpt']));
    }
}
