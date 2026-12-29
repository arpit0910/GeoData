<?php

namespace App\Services;

use App\Models\MarketNews;
use App\Support\TlsCaBundle;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class MarketNewsThumbnailService
{
    private const MAX_BYTES = 5 * 1024 * 1024;

    public function __construct(private readonly ThumbnailTextDetector $detector)
    {
    }

    /** Called before the importer replaces the previous provider metadata. */
    public function prepare(MarketNews $news, ?string $url): void
    {
        if ($news->thumbnail_is_custom || $news->thumbnail_is_ai_generated) {
            return;
        }
        $url = trim((string) $url);
        if ($url === '') {
            if ($news->thumbnail_check === MarketNews::THUMBNAIL_PENDING && $news->thumbnailPath()) {
                return;
            }
            $news->thumbnail = null;
            if ($news->thumbnail_check !== MarketNews::THUMBNAIL_BLOCKED) {
                $news->thumbnail_check = MarketNews::THUMBNAIL_CLEAR;
            }
        } elseif ($url !== $this->sourceUrl($news)) {
            $news->thumbnail = null;
            $news->thumbnail_check = MarketNews::THUMBNAIL_PENDING;
        }
    }

    public function upload(MarketNews $news, UploadedFile $image): void
    {
        // Editors can supply an image even on hosts without an OCR runtime.
        // Reject a detected wordmark before replacing their current image.
        $blocked = false;
        try {
            if ($this->detector->isAvailable()) {
                $blocked = $this->detector->containsUpstox($image->get());
            }
        } catch (Throwable $exception) {
            Log::warning('Manual news thumbnail could not be screened.', ['news_id' => $news->id, 'reason' => $exception->getMessage()]);
        }
        if ($blocked) {
            throw ValidationException::withMessages(['thumbnail' => 'This image contains Upstox text. Please choose another image.']);
        }

        $disk = Storage::disk('public');
        $path = $image->store('news-thumbnails/uploads', 'public');
        if (! $path) {
            throw new RuntimeException('Could not save the thumbnail. Please try again.');
        }
        try {
            $previous = DB::transaction(function () use ($news, $path) {
                $current = MarketNews::query()->lockForUpdate()->findOrFail($news->id);
                $previous = $current->thumbnailPath();
                $current->forceFill([
                    'thumbnail' => $path,
                    'thumbnail_check' => MarketNews::THUMBNAIL_CLEAR,
                    'thumbnail_is_custom' => true,
                    'thumbnail_is_ai_generated' => false,
                    'thumbnail_generation_status' => 'skipped',
                    'thumbnail_ai_model' => null,
                    'thumbnail_ai_generated_at' => null,
                ])->save();
                DB::afterCommit(fn () => Cache::forget('website.market.overview'));
                return $previous;
            });
        } catch (Throwable $exception) {
            $disk->delete($path);
            throw $exception;
        }
        if ($previous && (str_starts_with($previous, 'news-thumbnails/uploads/') || str_starts_with($previous, 'news-thumbnails/ai/'))
            && ! MarketNews::where('thumbnail', $previous)->exists()) {
            $disk->delete($previous);
        }
    }

    public function screenPending(MarketNews $news): string
    {
        if ($news->thumbnail_check !== MarketNews::THUMBNAIL_PENDING) {
            return $news->thumbnail_check;
        }

        try {
            if (! $this->detector->isAvailable()) {
                return $this->discardPendingThumbnail($news);
            }
            $news->refresh(); // Another story in this batch may have shared a rejected file.
            if ($news->thumbnail_check !== MarketNews::THUMBNAIL_PENDING) {
                return $news->thumbnail_check;
            }
            $disk = Storage::disk('public');
            $path = $news->thumbnailPath();
            $url = $this->sourceUrl($news);
            $contents = $path && $disk->exists($path) ? $disk->get($path) : $this->download($url);
            $info = $contents ? @getimagesizefromstring($contents) : false;
            $extension = match ($info['mime'] ?? null) {
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp',
                default => null,
            };
            if (! $extension || strlen($contents) > self::MAX_BYTES || $info[0] * $info[1] > 20000000) {
                throw new RuntimeException('Thumbnail could not be decoded within the image size limits.');
            }
            $blocked = $this->detector->containsUpstox($contents);

            // OCR runs outside the lock. Discard the result if sync replaced the image meanwhile.
            return DB::transaction(function () use ($news, $url, $path, $blocked, $contents, $extension, $disk) {
                $current = MarketNews::query()->lockForUpdate()->findOrFail($news->id);
                if ($current->thumbnail_check !== MarketNews::THUMBNAIL_PENDING
                    || $this->sourceUrl($current) !== $url || $current->thumbnailPath() !== $path) {
                    return $current->thumbnail_check;
                }

                if ($blocked) {
                    // Legacy imports shared a local file across every story with the same image URL.
                    $stories = MarketNews::query()->whereKey($current->id);
                    if ($path) {
                        $stories->orWhere('thumbnail', $path);
                    }
                    $stories->update([
                        'thumbnail' => null,
                        'thumbnail_check' => MarketNews::THUMBNAIL_BLOCKED,
                    ]);
                    if ($path && ! $disk->delete($path)) {
                        throw new RuntimeException('Could not remove a blocked thumbnail from storage.');
                    }
                    $status = MarketNews::THUMBNAIL_BLOCKED;
                } else {
                    $path ??= 'news-thumbnails/'.hash('sha256', $contents).'.'.$extension;
                    if (! $disk->exists($path) && ! $disk->put($path, $contents)) {
                        throw new RuntimeException('Could not store a checked thumbnail.');
                    }
                    $status = MarketNews::THUMBNAIL_CLEAR;
                    $current->thumbnail = $path;
                    $current->thumbnail_check = $status;
                    $current->save();
                }
                DB::afterCommit(fn () => Cache::forget('website.market.overview'));

                return $status;
            });
        } catch (Throwable $exception) {
            Log::warning('News thumbnail omitted; article publication remains available.', [
                'news_id' => $news->id, 'reason' => $exception->getMessage(),
            ]);
            // Image failures must never hold an article or roll back ingestion.
            // Only clear the image we attempted; a newer sync may have replaced it.
            return $this->discardPendingThumbnail($news);
        }
    }

    private function discardPendingThumbnail(MarketNews $news): string
    {
        return DB::transaction(function () use ($news) {
            $current = MarketNews::query()->lockForUpdate()->findOrFail($news->id);
            if ($current->thumbnail_check === MarketNews::THUMBNAIL_PENDING
                && $this->sourceUrl($current) === $this->sourceUrl($news)
                && $current->thumbnailPath() === $news->thumbnailPath()) {
                $current->thumbnail = null;
                $current->thumbnail_check = MarketNews::THUMBNAIL_CLEAR;
                $current->save();
                DB::afterCommit(fn () => Cache::forget('website.market.overview'));
            }
            return $current->thumbnail_check;
        });
    }

    private function sourceUrl(MarketNews $news): string
    {
        $url = $news->raw_data['thumbnail'] ?? null;
        if (! $url && ! $news->thumbnailPath()) {
            $url = $news->getRawOriginal('thumbnail');
        }

        return trim((string) $url);
    }

    private function download(string $url): string
    {
        if (! filter_var($url, FILTER_VALIDATE_URL)
            || ! in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            throw new RuntimeException('No usable thumbnail source for the pending image check.');
        }
        $response = Http::accept('image/*')->connectTimeout(5)->timeout(15)
            ->withOptions(['verify' => TlsCaBundle::resolve(config('market_data.ca_bundle'))])
            ->get($url)->throw();

        return $response->body();
    }
}
