<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class MarketNews extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_READY = 'ready';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_FAILED = 'failed';

    public const THUMBNAIL_CLEAR = 'clear';
    public const THUMBNAIL_PENDING = 'pending';
    public const THUMBNAIL_BLOCKED = 'blocked';

    protected $table = 'market_news';

    protected $attributes = ['thumbnail_check' => self::THUMBNAIL_CLEAR];

    /** Provider metadata is internal and must never be serialized to customers. */
    protected $hidden = [
        'instrument_key',
        'source',
        'raw_data',
        'thumbnail_check',
        'thumbnail_is_custom',
        'thumbnail_generation_status',
        'thumbnail_ai_model',
        'thumbnail_ai_generated_at',
        'thumbnail_generation_attempts',
        'original_title',
        'original_summary',
        'original_content',
        'source_fetched_at',
        'source_hash',
        'editorial_status',
        'is_published',
        'rewrite_model',
        'rewrite_version',
        'rewrite_error',
        'rewrite_retry_at',
        'rewritten_at',
        'reviewed_at', // Legacy database columns; no review workflow is exposed.
        'reviewed_by',
    ];

    protected $fillable = [
        'isin',
        'symbol',
        'instrument_key',
        'title',
        'summary',
        'thumbnail',
        'thumbnail_is_ai_generated',
        'thumbnail_generation_status',
        'thumbnail_ai_model',
        'thumbnail_ai_generated_at',
        'thumbnail_generation_attempts',
        'article_url',
        'source',
        'published_at',
        'raw_data',
        'original_title',
        'original_summary',
        'original_content',
        'source_fetched_at',
        'source_hash',
        'editorial_status',
        'is_published',
        'rewrite_model',
        'rewrite_version',
        'rewrite_error',
        'rewrite_retry_at',
        'rewritten_at',
    ];

    protected $casts = [
        'thumbnail_is_custom' => 'boolean',
        'published_at' => 'datetime',
        'raw_data' => 'array',
        'is_published' => 'boolean',
        'rewritten_at' => 'datetime',
        'rewrite_retry_at' => 'datetime',
        'source_fetched_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'thumbnail_is_ai_generated' => 'boolean',
        'thumbnail_ai_generated_at' => 'datetime',
        'thumbnail_generation_attempts' => 'integer',
    ];

    public function equity()
    {
        return $this->belongsTo(Equity::class, 'isin', 'isin');
    }

    public function getTitleAttribute(?string $value): ?string
    {
        return $this->withoutProviderBranding($value);
    }

    public function getSummaryAttribute(?string $value): ?string
    {
        return $this->withoutProviderBranding($value);
    }

    public function getThumbnailAttribute(?string $value): ?string
    {
        if ($this->thumbnail_check !== self::THUMBNAIL_CLEAR) {
            return null;
        }
        $path = $this->thumbnailPath($value);

        return $path
            ? route('market.news.thumbnail', ['marketNews' => $this, 'v' => pathinfo($path, PATHINFO_FILENAME)])
            : null;
    }

    public function getArticleUrlAttribute(?string $value): ?string
    {
        return $this->exists ? route('market.news.show', $this) : null;
    }

    public function thumbnailPath(?string $value = null): ?string
    {
        $value ??= $this->getRawOriginal('thumbnail');

        return is_string($value) && str_starts_with($value, 'news-thumbnails/')
            ? $value
            : null;
    }

    public function getOriginalTitleAttribute(?string $value): ?string
    {
        return $this->withoutProviderBranding($value);
    }

    public function getOriginalSummaryAttribute(?string $value): ?string
    {
        return $this->withoutProviderBranding($value);
    }

    public function getRewriteErrorAttribute(?string $value): ?string
    {
        return $this->withoutProviderBranding($value);
    }

    public function scopeRecent(Builder $query, int $limit = 50): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('id')->limit($limit);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where('editorial_status', self::STATUS_PUBLISHED);
    }

    public function thumbnailHoldReason(): ?string
    {
        // Thumbnail screening controls the image, never article publication.
        return null;
    }

    public function publishArticle(?int $reviewer, array $sourceFields = []): bool
    {
        $publication = [
            'is_published' => true,
            'editorial_status' => self::STATUS_PUBLISHED,
            'reviewed_at' => now(),
            'reviewed_by' => $reviewer,
        ];
        if (! $this->thumbnail_is_custom && ! $this->thumbnail_is_ai_generated) {
            $publication['thumbnail_generation_status'] = 'pending';
        }
        $published = self::query()->whereKey($this->id)->update($sourceFields + $publication);
        if ($published) {
            Cache::forget('website.market.overview');
        }

        return (bool) $published;
    }

    public function scopeForIsin(Builder $query, string $isin): Builder
    {
        return $query->where('isin', strtoupper(trim($isin)));
    }

    private function withoutProviderBranding(?string $value): ?string
    {
        return $value === null ? null : preg_replace('/upstox/i', 'market data provider', $value);
    }
}
