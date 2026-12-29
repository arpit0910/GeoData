<?php

namespace App\Console\Commands;

use App\Models\MarketNews;
use App\Services\MarketNewsAiThumbnailService;
use Illuminate\Console\Command;

class GenerateMarketNewsThumbnails extends Command
{
    protected $signature = 'market:generate-news-thumbnails {--limit=2} {--retry}';
    protected $description = 'Generate screened AI thumbnails for market news ready for publication';

    public function handle(MarketNewsAiThumbnailService $thumbnails): int
    {
        if (! ctype_digit((string) $this->option('limit')) || (int) $this->option('limit') < 1) {
            $this->error('Limit must be a positive integer.');
            return self::FAILURE;
        }

        $statuses = $this->option('retry') ? ['pending', 'failed'] : ['pending'];
        $news = MarketNews::query()->whereIn('thumbnail_generation_status', $statuses)
            ->whereIn('editorial_status', [MarketNews::STATUS_READY, MarketNews::STATUS_PUBLISHED])
            ->orderBy('published_at')->orderBy('id')
            ->limit(min(20, (int) $this->option('limit')))->get();

        $generated = 0;
        $failed = 0;
        foreach ($news as $article) {
            try {
                if ($thumbnails->generate($article) === 'generated') {
                    $generated++;
                }
            } catch (\Throwable) {
                $failed++;
                $this->warn("Market news #{$article->id} thumbnail generation failed; the existing image was kept.");
            }
        }

        $this->info("Market news thumbnails complete: {$generated} generated, {$failed} failed.");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
