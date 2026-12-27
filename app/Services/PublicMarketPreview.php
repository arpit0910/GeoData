<?php

namespace App\Services;

use App\Models\Index;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class PublicMarketPreview
{
    public function benchmarks(): Collection
    {
        return Cache::remember('public.benchmarks.v1.'.app()->environment(), now()->addSeconds(30), function () {
            $codes = ['NIFTY_50', 'BSE_SENSEX', 'NIFTY_BANK'];
            return Index::with('quote')->whereIn('index_code', $codes)
                ->get()->sortBy(fn ($index) => array_search($index->index_code, $codes))
                ->map(function ($index) {
                    $history = $index->prices()->whereNotNull('close')->latest('traded_date')
                        ->limit(90)->get(['traded_date', 'close', 'change_percent']);
                    $last = $history->first();
                    $quote = $index->quote;
                    if (!$last && $quote?->price === null) {
                        return null;
                    }
                    $time = ($quote?->quoted_at ?? $quote?->fetched_at)?->copy()->timezone('Asia/Kolkata');
                    $date = $last ? substr($last->traded_date, 0, 10) : null;
                    $useQuote = $quote?->price !== null && (!$last || ($time && $time->toDateString() >= $date));
                    return [
                        'name' => $index->index_name, 'code' => $index->index_code,
                        'price' => $useQuote ? $quote->price : $last->close,
                        'change' => $useQuote ? $quote->change_percent : $last->change_percent,
                        'asOf' => $useQuote ? 'Quote · '.($time?->format('d M Y H:i T') ?? 'Time unavailable') : 'End of day · '.$date,
                        'detail' => (bool) $quote,
                        'series' => $history->reverse()->values()->map(fn ($p) => [substr($p->traded_date, 0, 10), (float) $p->close]),
                    ];
                })->filter()->values();
        });
    }
}
