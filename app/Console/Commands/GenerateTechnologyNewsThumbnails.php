<?php

namespace App\Console\Commands;

use App\Models\NewsArticle;
use App\Services\TechnologyNews\{NewsCache, ThumbnailGenerator};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class GenerateTechnologyNewsThumbnails extends Command
{
    protected $signature = 'news:thumbnails {--limit=5} {--retry}';
    protected $description = 'Generate and store editorial thumbnails for published technology news';

    public function handle(ThumbnailGenerator $generator): int
    {
        if (! ctype_digit((string) $this->option('limit')) || (int) $this->option('limit') < 1) {
            $this->error('Limit must be a positive integer.');
            return 1;
        }

        NewsArticle::where('thumbnail_status', 'processing')
            ->where('updated_at', '<', now('UTC')->subMinutes(30))
            ->update(['thumbnail_status' => 'pending']);

        $statuses = $this->option('retry') ? ['pending', 'failed'] : ['pending'];
        $articles = NewsArticle::published()->whereIn('thumbnail_status', $statuses)
            ->orderBy('published_at')->orderBy('id')
            ->limit(min(20, (int) $this->option('limit')))->get();

        $generated = 0;
        $failed = 0;
        foreach ($articles as $article) {
            $claimed = NewsArticle::whereKey($article->id)->whereIn('thumbnail_status', $statuses)
                ->update(['thumbnail_status' => 'processing', 'thumbnail_attempts' => DB::raw('thumbnail_attempts + 1')]);
            if (! $claimed) {
                continue;
            }

            $asset = null;
            try {
                $asset = $generator->generate($article);
                $saved = DB::transaction(function () use ($article, $asset) {
                    $current = NewsArticle::published()->whereKey($article->id)->lockForUpdate()->first();
                    if (! $current || $current->content_hash !== $article->content_hash
                        || $current->thumbnail_status !== 'processing') {
                        return false;
                    }

                    $current->forceFill([
                        'generated_thumbnail_path' => $asset['path'],
                        'thumbnail_model' => $asset['model'],
                        'thumbnail_generated_at' => now('UTC'),
                        'thumbnail_status' => 'ready',
                    ])->save();

                    return true;
                });

                if (! $saved) {
                    Storage::disk('public')->delete($asset['path']);
                    continue;
                }

                $generated++;
                Log::info('technology_news.thumbnail_generated', ['article_id' => $article->id, 'model' => $asset['model']]);
            } catch (\Throwable $exception) {
                if ($asset) {
                    Storage::disk('public')->delete($asset['path']);
                }
                NewsArticle::whereKey($article->id)->where('thumbnail_status', 'processing')->update(['thumbnail_status' => 'failed']);
                $failed++;
                Log::warning('technology_news.thumbnail_generation_failed', [
                    'article_id' => $article->id,
                    'exception' => get_class($exception),
                ]);
            }
        }

        if ($generated > 0) {
            NewsCache::invalidate();
        }
        $this->info("Technology thumbnails complete: {$generated} generated, {$failed} failed.");

        return $failed > 0 ? 1 : 0;
    }
}
