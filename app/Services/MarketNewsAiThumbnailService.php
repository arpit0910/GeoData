<?php

namespace App\Services;

use App\Models\MarketNews;
use App\Services\TechnologyNews\ThumbnailGenerator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class MarketNewsAiThumbnailService
{
    public function __construct(
        private readonly ThumbnailGenerator $generator,
        private readonly ThumbnailTextDetector $detector
    ) {
    }

    /** Returns generated, skipped, or throws while preserving the current image. */
    public function generate(MarketNews $news, bool $force = false): string
    {
        $claimed = DB::transaction(function () use ($news, $force) {
            $current = MarketNews::query()->lockForUpdate()->findOrFail($news->id);
            $isActive = $current->thumbnail_generation_status === 'processing'
                && $current->updated_at?->gt(now()->subMinutes(30));

            if ($isActive || ($current->thumbnail_is_custom && ! $force)
                || ($current->thumbnail_is_ai_generated && ! $force)
                || $current->editorial_status === MarketNews::STATUS_PROCESSING
                || (! $force && $current->thumbnail_generation_status !== 'pending')) {
                return null;
            }

            $current->forceFill([
                'thumbnail_generation_status' => 'processing',
                'thumbnail_generation_attempts' => (int) $current->thumbnail_generation_attempts + 1,
            ])->save();

            return [
                'source_hash' => $current->source_hash,
                'title' => (string) $current->title,
                'summary' => (string) $current->summary,
                'thumbnail' => $current->getRawOriginal('thumbnail'),
                'custom' => (bool) $current->thumbnail_is_custom,
            ];
        });

        if ($claimed === null) {
            return 'skipped';
        }

        $path = null;
        try {
            if (! $this->detector->isAvailable()) {
                throw new RuntimeException('Image text screening is unavailable.');
            }

            $generated = $this->generator->generateFor($claimed['title'], $claimed['summary'], 'market news');
            if ($this->detector->containsUpstox($generated['bytes'])) {
                throw new RuntimeException('Generated thumbnail failed the provider-branding screen.');
            }

            $path = 'news-thumbnails/ai/'.$news->id.'/'.bin2hex(random_bytes(12)).'.jpg';
            if (! Storage::disk('public')->put($path, $generated['bytes'], ['visibility' => 'public'])) {
                throw new RuntimeException('Generated thumbnail could not be stored.');
            }

            $result = DB::transaction(function () use ($news, $claimed, $generated, $path, $force) {
                $current = MarketNews::query()->lockForUpdate()->findOrFail($news->id);
                if ($current->thumbnail_generation_status !== 'processing'
                    || $current->source_hash !== $claimed['source_hash']
                    || (string) $current->title !== $claimed['title']
                    || (string) $current->summary !== $claimed['summary']
                    || $current->getRawOriginal('thumbnail') !== $claimed['thumbnail']
                    || (bool) $current->thumbnail_is_custom !== $claimed['custom']
                    || $current->editorial_status === MarketNews::STATUS_PROCESSING
                    || (! $force && ! in_array($current->editorial_status, [MarketNews::STATUS_READY, MarketNews::STATUS_PUBLISHED], true))) {
                    return null;
                }

                $previous = $current->thumbnailPath();
                $current->forceFill([
                    'thumbnail' => $path,
                    'thumbnail_check' => MarketNews::THUMBNAIL_CLEAR,
                    'thumbnail_is_custom' => false,
                    'thumbnail_is_ai_generated' => true,
                    'thumbnail_generation_status' => 'ready',
                    'thumbnail_ai_model' => $generated['model'],
                    'thumbnail_ai_generated_at' => now(),
                ])->save();
                DB::afterCommit(fn () => Cache::forget('website.market.overview'));

                return ['previous' => $previous];
            });

            if ($result === null) {
                Storage::disk('public')->delete($path);
                return 'skipped';
            }

            $previous = $result['previous'];
            if ($previous && (str_starts_with($previous, 'news-thumbnails/ai/') || str_starts_with($previous, 'news-thumbnails/uploads/'))
                && ! MarketNews::where('thumbnail', $previous)->exists()) {
                Storage::disk('public')->delete($previous);
            }

            Log::info('market_news.ai_thumbnail_generated', ['news_id' => $news->id, 'model' => $generated['model']]);

            return 'generated';
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            MarketNews::query()->whereKey($news->id)->where('thumbnail_generation_status', 'processing')
                ->where('source_hash', $claimed['source_hash'])->update(['thumbnail_generation_status' => 'failed']);

            Log::warning('market_news.ai_thumbnail_generation_failed', [
                'news_id' => $news->id,
                'exception' => get_class($exception),
            ]);

            throw new RuntimeException('AI thumbnail generation failed. The existing thumbnail was kept.', 0, $exception);
        }
    }
}
