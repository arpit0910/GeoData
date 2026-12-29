<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class LatestEquityPriceQuery
{
    /**
     * Build one latest-price lookup per active instrument instead of grouping
     * every historical price row on each public stock-list request.
     */
    public function forActiveEquities(): Builder
    {
        $latestPrice = DB::table('equity_prices as latest_price')
            ->select('latest_price.id')
            ->whereColumn('latest_price.isin', 'active_equities.isin')
            ->orderByDesc('latest_price.id')
            ->limit(1);

        return DB::table('equities as active_equities')
            ->where('active_equities.is_active', true)
            ->select('active_equities.isin')
            ->selectSub($latestPrice, 'latest_price_id');
    }
}
