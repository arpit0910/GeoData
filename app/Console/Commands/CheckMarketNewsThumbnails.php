<?php

namespace App\Console\Commands;

use App\Models\MarketNews;
use App\Services\MarketNewsThumbnailService;
use Illuminate\Console\Command;

class CheckMarketNewsThumbnails extends Command
{
    protected $signature = 'market:check-news-thumbnails';
    protected $description = 'Screen existing Market News thumbnails and retry unfinished checks';

    public function handle(MarketNewsThumbnailService $thumbnails): int
    {
        $counts = array_fill_keys([MarketNews::THUMBNAIL_CLEAR, MarketNews::THUMBNAIL_BLOCKED, MarketNews::THUMBNAIL_PENDING], 0);
        foreach (MarketNews::where('thumbnail_check', MarketNews::THUMBNAIL_PENDING)->lazyById(100) as $news) {
            $counts[$thumbnails->screenPending($news)]++;
        }
        $this->info("Thumbnail checks: {$counts['clear']} clear, {$counts['blocked']} blocked, {$counts['pending']} awaiting retry.");

        return $counts['pending'] ? self::FAILURE : self::SUCCESS;
    }
}
