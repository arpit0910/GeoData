<?php

namespace App\Services;

use App\Models\ExchangeCalendarEvent;
use App\Models\Ipo;
use App\Models\MarketNudge;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MarketNudgeService
{
    public function generateOpenIpoNudges(): int
    {
        $created = 0;
        $today = now('Asia/Kolkata')->toDateString();
        $tomorrow = now('Asia/Kolkata')->addDay()->toDateString();

        Ipo::query()->whereIn('status', ['open', 'upcoming', 'listed'])->orderBy('id')->chunkById(200, function ($ipos) use (&$created, $today, $tomorrow) {
            foreach ($ipos as $ipo) {
                $eventAt = $ipo->bidding_start_date ?? $ipo->synced_at ?? now();
                $metrics = [
                    'slug' => $ipo->slug,
                    'symbol' => $ipo->symbol,
                    'issue_type' => $ipo->issue_type,
                    'issue_size' => $ipo->issue_size,
                    'minimum_price' => $ipo->minimum_price,
                    'maximum_price' => $ipo->maximum_price,
                    'bidding_start_date' => $ipo->bidding_start_date?->toDateString(),
                    'bidding_end_date' => $ipo->bidding_end_date?->toDateString(),
                    'total_subscription' => $ipo->total_subscription,
                ];
                $priceBand = $ipo->minimum_price !== null && $ipo->maximum_price !== null
                    ? sprintf(' The price band is ₹%s–₹%s.', number_format($ipo->minimum_price, 2), number_format($ipo->maximum_price, 2))
                    : '';
                $dateRange = $ipo->bidding_start_date && $ipo->bidding_end_date
                    ? sprintf(' Bidding runs from %s to %s.', $ipo->bidding_start_date->format('j M Y'), $ipo->bidding_end_date->format('j M Y'))
                    : '';

                if ($ipo->status === 'open') {
                    $created += $this->insertMarketNudge(
                        'ipo',
                        $ipo->slug,
                        'ipo_open',
                        'notable',
                        sprintf('%s is open for subscription', $ipo->name),
                        sprintf('%s is currently open for subscription.%s%s', $ipo->name, $priceBand, $dateRange),
                        $metrics,
                        $eventAt->utc(),
                        'ipo_open|'.$ipo->slug
                    );

                    if ($ipo->bidding_end_date?->toDateString() === $today) {
                        $created += $this->insertMarketNudge(
                            'ipo',
                            $ipo->slug,
                            'ipo_closing_today',
                            'significant',
                            sprintf('%s IPO closes today', $ipo->name),
                            sprintf('Final day to apply for %s.%s', $ipo->name, $priceBand),
                            $metrics,
                            now('Asia/Kolkata')->startOfDay()->utc(),
                            'ipo_closing_today|'.$ipo->slug.'|'.$today
                        );
                    }

                    if ($ipo->total_subscription !== null && $ipo->total_subscription >= 5.0) {
                        $tier = match (true) {
                            $ipo->total_subscription >= 50.0 => 50,
                            $ipo->total_subscription >= 25.0 => 25,
                            $ipo->total_subscription >= 10.0 => 10,
                            default => 5,
                        };
                        $created += $this->insertMarketNudge(
                            'ipo',
                            $ipo->slug,
                            'ipo_oversubscribed',
                            'significant',
                            sprintf('%s subscribed %.2fx', $ipo->name, $ipo->total_subscription),
                            sprintf('%s has crossed %dx subscription (currently %.2fx).%s', $ipo->name, $tier, $ipo->total_subscription, $dateRange),
                            $metrics + ['milestone' => $tier],
                            ($ipo->synced_at ?? now())->utc(),
                            "ipo_oversubscribed|{$ipo->slug}|{$tier}"
                        );
                    }
                } elseif ($ipo->status === 'upcoming' && $ipo->bidding_start_date?->toDateString() === $tomorrow) {
                    $created += $this->insertMarketNudge(
                        'ipo',
                        $ipo->slug,
                        'ipo_upcoming_tomorrow',
                        'notable',
                        sprintf('%s IPO opens tomorrow', $ipo->name),
                        sprintf('%s opens for bidding tomorrow.%s%s', $ipo->name, $priceBand, $dateRange),
                        $metrics,
                        now('Asia/Kolkata')->startOfDay()->utc(),
                        'ipo_upcoming_tomorrow|'.$ipo->slug.'|'.$tomorrow
                    );
                } elseif ($ipo->status === 'listed') {
                    $listingPrice = data_get($ipo->details, 'listing_price');
                    $issuePrice = $ipo->maximum_price ?? data_get($ipo->details, 'cut_off_price');
                    $listingDate = data_get($ipo->details, 'listing_date') ?? data_get($ipo->details, 'timeline.listing_date');
                    if (is_numeric($listingPrice) && (float) $listingPrice > 0 && is_numeric($issuePrice) && (float) $issuePrice > 0) {
                        $gainPct = (((float) $listingPrice - (float) $issuePrice) / (float) $issuePrice) * 100;
                        $direction = $gainPct >= 0 ? 'gain' : 'discount';
                        $created += $this->insertMarketNudge(
                            'ipo',
                            $ipo->slug,
                            'ipo_listed_debut',
                            abs($gainPct) >= 10 ? 'significant' : 'notable',
                            sprintf('%s listed at ₹%s (%+.2f%%)', $ipo->name, number_format((float) $listingPrice, 2), $gainPct),
                            sprintf('%s debuted at ₹%s versus issue price ₹%s (a %.2f%% %s).', $ipo->name, number_format((float) $listingPrice, 2), number_format((float) $issuePrice, 2), abs($gainPct), $direction),
                            $metrics + [
                                'listing_price' => (float) $listingPrice,
                                'issue_price' => (float) $issuePrice,
                                'listing_gain_percent' => round($gainPct, 2),
                                'listing_date' => $listingDate,
                            ],
                            ($ipo->synced_at ?? now())->utc(),
                            'ipo_listed_debut|'.$ipo->slug
                        );
                    }
                }
            }
        });

        return $created;
    }

    public function generateInstitutionalNudges(): int
    {
        $created = 0;
        DB::table('institutional_activities')
            ->whereIn('investor_type', ['fii', 'dii'])
            ->where('interval', '1D')
            ->where(function ($query) {
                $query->where(function ($query) {
                    $query->where('investor_type', 'fii')
                        ->whereIn('data_type', [
                            'NSE_FO|INDEX_FUTURES',
                            'NSE_FO|STOCK_FUTURES',
                            'NSE_FO|INDEX_OPTIONS',
                            'NSE_FO|STOCK_OPTIONS',
                            'NSE_EQ|CASH',
                        ]);
                })->orWhere(function ($query) {
                    $query->where('investor_type', 'dii')
                        ->where('data_type', 'NSE_EQ|CASH');
                });
            })
            ->whereNotNull('buy_amount')
            ->whereNotNull('sell_amount')
            ->orderBy('id')
            ->chunkById(500, function ($rows) use (&$created) {
                foreach ($rows as $row) {
                    $net = (float) $row->buy_amount - (float) $row->sell_amount;
                    if (abs($net) < 0.0001) {
                        continue;
                    }

                    $type = strtolower($row->investor_type);
                    $label = strtoupper($type);
                    $segment = match ($row->data_type) {
                        'NSE_FO|INDEX_FUTURES' => 'index futures',
                        'NSE_FO|STOCK_FUTURES' => 'stock futures',
                        'NSE_FO|INDEX_OPTIONS' => 'index options',
                        'NSE_FO|STOCK_OPTIONS' => 'stock options',
                        default => 'cash market',
                    };
                    $direction = $net > 0 ? 'buying' : 'selling';
                    $rule = $type.'_net_'.($net > 0 ? 'buy' : 'sell');
                    $eventAt = Carbon::parse($row->activity_at, 'UTC');
                    $metrics = [
                        'investor_type' => $label,
                        'data_type' => $row->data_type,
                        'interval' => $row->interval,
                        'buy_amount' => (float) $row->buy_amount,
                        'sell_amount' => (float) $row->sell_amount,
                        'net_amount' => round($net, 4),
                    ];

                    $created += $this->insertMarketNudge(
                        $type,
                        $row->data_type,
                        $rule,
                        'notable',
                        sprintf('%s %s net %s: %s', $label, $segment, $direction, number_format(abs($net), 2)),
                        sprintf('%s bought %s and sold %s in %s, for net %s of %s.', $label, number_format((float) $row->buy_amount, 2), number_format((float) $row->sell_amount, 2), $segment, $direction, number_format(abs($net), 2)),
                        $metrics,
                        $eventAt,
                        implode('|', [$type, $row->data_type, $eventAt->toDateString()])
                    );
                }
            });

        $created += $this->generateInstitutionalSignalNudges();

        return $created;
    }

    public function generateCorporateActionNudges(): int
    {
        $today = now('Asia/Kolkata')->toDateString();
        $until = now('Asia/Kolkata')->addDays(3)->toDateString();
        $created = 0;

        DB::table('corporate_actions')
            ->where(function ($query) use ($today, $until) {
                $query->whereBetween('expiry_date', [$today, $until])
                    ->orWhere(function ($q) use ($today, $until) {
                        $q->whereNull('expiry_date')->whereBetween('record_date', [$today, $until]);
                    });
            })
            ->orderBy('id')
            ->chunkById(200, function ($actions) use (&$created) {
                foreach ($actions as $action) {
                    $effectiveDate = $action->expiry_date ?: $action->record_date;
                    $typeSlug = strtolower(preg_replace('/[^a-z0-9]+/i', '_', trim((string) $action->type)) ?: 'action');
                    $typeLabel = ucfirst(strtolower((string) $action->type));
                    $display = $action->symbol ?: $action->company_name ?: $action->isin;
                    $detailParts = array_filter([
                        $action->name,
                        $action->ratio ? 'ratio '.$action->ratio : null,
                        $action->amount !== null ? '₹'.number_format((float) $action->amount, 2) : null,
                    ]);
                    $detailText = $detailParts !== [] ? ' ('.implode(', ', $detailParts).')' : '';

                    $created += $this->insertMarketNudge(
                        'corporate_action',
                        (string) ($action->isin ?: $action->symbol ?: $action->id),
                        "{$typeSlug}_upcoming",
                        'notable',
                        sprintf('%s upcoming %s on %s', $display, $typeLabel, Carbon::parse($effectiveDate)->format('j M Y')),
                        sprintf('%s has an upcoming %s%s scheduled for %s.', $action->company_name ?: $display, strtolower($typeLabel), $detailText, Carbon::parse($effectiveDate)->format('j M Y')),
                        [
                            'isin' => $action->isin,
                            'symbol' => $action->symbol,
                            'company_name' => $action->company_name,
                            'action_type' => $action->type,
                            'ratio' => $action->ratio,
                            'amount' => $action->amount !== null ? (float) $action->amount : null,
                            'expiry_date' => $action->expiry_date,
                            'record_date' => $action->record_date,
                        ],
                        now('UTC'),
                        "corporate_action|{$action->isin}|{$typeSlug}|{$effectiveDate}"
                    );
                }
            });

        return $created;
    }

    public function generateCalendarNudges(): int
    {
        $tomorrow = now('Asia/Kolkata')->addDay()->toDateString();
        $created = 0;

        $events = ExchangeCalendarEvent::query()
            ->whereDate('event_date', $tomorrow)
            ->whereIn('event_type', [
                ExchangeCalendarEvent::TYPE_HOLIDAY,
                ExchangeCalendarEvent::TYPE_MUHURAT,
                ExchangeCalendarEvent::TYPE_SPECIAL_SESSION,
            ])
            ->orderBy('id')
            ->get();

        foreach ($events as $event) {
            $eventLabel = str_replace('_', ' ', $event->event_type);
            $session = $event->hasSpecialSession() && $event->session_start && $event->session_end
                ? sprintf(' Special session hours: %s–%s IST.', $event->session_start, $event->session_end)
                : ' Markets will remain closed.';

            $created += $this->insertMarketNudge(
                'calendar',
                $event->exchange.'|'.$tomorrow,
                'market_'.$event->event_type.'_tomorrow',
                'notable',
                sprintf('%s %s tomorrow: %s', $event->exchange, $eventLabel, $event->name),
                sprintf('%s has a %s tomorrow (%s) for %s.%s', $event->exchange, $eventLabel, Carbon::parse($tomorrow)->format('j M Y'), $event->name, $session),
                [
                    'exchange' => $event->exchange,
                    'segment' => $event->segment,
                    'event_date' => $tomorrow,
                    'event_type' => $event->event_type,
                    'session_start' => $event->session_start,
                    'session_end' => $event->session_end,
                ],
                now('UTC'),
                "calendar|{$event->exchange}|{$event->event_type}|{$tomorrow}"
            );
        }

        return $created;
    }

    public function generateMarketOpenNudge(?Carbon $now = null): int
    {
        $local = ($now ?: now('Asia/Kolkata'))->copy()->setTimezone('Asia/Kolkata');
        if (! $this->isTradingDay($local)) {
            return 0;
        }

        $indices = $this->benchmarkSnapshots($local->toDateString());
        $openIpos = Ipo::query()->where('status', 'open')->count();
        $parts = [];
        foreach (['NIFTY_50' => 'NIFTY 50', 'BSE_SENSEX' => 'SENSEX'] as $code => $label) {
            if (isset($indices[$code])) {
                $parts[] = sprintf('%s %s', $label, number_format($indices[$code]['price'], 2));
            }
        }
        $summaryText = $parts !== [] ? ' Benchmarks: '.implode(', ', $parts).'.' : '';
        $ipoText = $openIpos > 0 ? sprintf(' %d IPO%s currently open for subscription.', $openIpos, $openIpos === 1 ? '' : 's') : '';

        return $this->insertMarketNudge(
            'session',
            'NSE_BSE',
            'market_open',
            'notable',
            sprintf('Indian markets open (%s)', $local->format('j M Y')),
            sprintf('NSE and BSE equity trading is now open for %s (09:15 AM – 03:30 PM IST).%s%s', $local->format('j M Y'), $summaryText, $ipoText),
            [
                'trading_date' => $local->toDateString(),
                'session' => 'open',
                'indices' => $indices,
                'open_ipos' => $openIpos,
            ],
            $local->copy()->utc(),
            'market_open|'.$local->toDateString()
        );
    }

    public function generateMarketCloseNudge(?Carbon $now = null): int
    {
        $local = ($now ?: now('Asia/Kolkata'))->copy()->setTimezone('Asia/Kolkata');
        if (! $this->isTradingDay($local)) {
            return 0;
        }

        $dateStr = $local->toDateString();
        $indices = $this->benchmarkSnapshots($dateStr);
        $breadth = $this->dailyBreadthSnapshot($local);

        $parts = [];
        foreach (['NIFTY_50' => 'NIFTY 50', 'BSE_SENSEX' => 'SENSEX'] as $code => $label) {
            if (isset($indices[$code])) {
                $chg = $indices[$code]['change_percent'];
                $chgText = $chg !== null ? sprintf(' (%+.2f%%)', $chg) : '';
                $parts[] = sprintf('%s %s%s', $label, number_format($indices[$code]['price'], 2), $chgText);
            }
        }
        $indexText = $parts !== [] ? ' Close: '.implode(', ', $parts).'.' : '';
        $breadthText = ($breadth['advances'] + $breadth['declines']) > 0
            ? sprintf(' Market breadth: %d advances vs %d declines.', $breadth['advances'], $breadth['declines'])
            : '';

        return $this->insertMarketNudge(
            'session',
            'NSE_BSE',
            'market_close',
            'notable',
            sprintf('Indian markets closed (%s)', $local->format('j M Y')),
            sprintf('NSE and BSE equity session closed for %s.%s%s', $local->format('j M Y'), $indexText, $breadthText),
            [
                'trading_date' => $dateStr,
                'session' => 'close',
                'indices' => $indices,
                'breadth' => $breadth,
            ],
            $local->copy()->utc(),
            'market_close|'.$dateStr
        );
    }

    public function generateAll(): int
    {
        return $this->generateOpenIpoNudges()
            + $this->generateInstitutionalNudges()
            + $this->generateCorporateActionNudges()
            + $this->generateCalendarNudges();
    }

    private function generateInstitutionalSignalNudges(): int
    {
        $created = 0;
        $latestByInvestor = [];

        foreach (['fii', 'dii'] as $investorType) {
            $rows = DB::table('institutional_activities')
                ->where('investor_type', $investorType)
                ->where('data_type', 'NSE_EQ|CASH')
                ->where('interval', '1D')
                ->whereNotNull('buy_amount')
                ->whereNotNull('sell_amount')
                ->orderByDesc('activity_at')
                ->limit(15)
                ->get();

            if ($rows->isEmpty()) {
                continue;
            }

            $latest = $rows->first();
            $latestNet = (float) $latest->buy_amount - (float) $latest->sell_amount;
            $latestDate = Carbon::parse($latest->activity_at, 'UTC')->toDateString();
            $latestByInvestor[$investorType] = ['net' => $latestNet, 'date' => $latestDate, 'at' => Carbon::parse($latest->activity_at, 'UTC')];

            if (abs($latestNet) < 0.0001) {
                continue;
            }

            $positive = $latestNet > 0;
            $streak = 0;
            $cumulativeNet = 0.0;
            foreach ($rows as $row) {
                $net = (float) $row->buy_amount - (float) $row->sell_amount;
                if (($positive && $net > 0) || (! $positive && $net < 0)) {
                    $streak++;
                    $cumulativeNet += $net;
                } else {
                    break;
                }
            }

            if ($streak >= 5) {
                $label = strtoupper($investorType);
                $direction = $positive ? 'buying' : 'selling';
                $created += $this->insertMarketNudge(
                    $investorType,
                    'NSE_EQ|CASH',
                    "{$investorType}_{$direction}_streak",
                    'significant',
                    sprintf('%s cash-market %s streak: %d sessions', $label, $direction, $streak),
                    sprintf('%s recorded %d consecutive sessions of net %s in cash equities, totaling %s.', $label, $streak, $direction, number_format(abs($cumulativeNet), 2)),
                    [
                        'investor_type' => $label,
                        'data_type' => 'NSE_EQ|CASH',
                        'streak_days' => $streak,
                        'cumulative_net_amount' => round($cumulativeNet, 4),
                    ],
                    $latestByInvestor[$investorType]['at'],
                    "{$investorType}_streak|{$direction}|{$streak}|{$latestDate}"
                );
            }
        }

        if (isset($latestByInvestor['fii'], $latestByInvestor['dii'])
            && $latestByInvestor['fii']['date'] === $latestByInvestor['dii']['date']) {
            $fiiNet = $latestByInvestor['fii']['net'];
            $diiNet = $latestByInvestor['dii']['net'];
            if (($fiiNet * $diiNet) < 0 && abs($fiiNet) >= 500 && abs($diiNet) >= 500) {
                $fiiDir = $fiiNet > 0 ? 'bought' : 'sold';
                $diiDir = $diiNet > 0 ? 'bought' : 'sold';
                $created += $this->insertMarketNudge(
                    'fii',
                    'NSE_EQ|CASH',
                    'fii_dii_divergence',
                    'significant',
                    sprintf('FII %s %s while DII %s %s', $fiiDir, number_format(abs($fiiNet), 2), $diiDir, number_format(abs($diiNet), 2)),
                    sprintf('Strong institutional divergence in cash equities on %s: FII %s %s while DII %s %s.', $latestByInvestor['fii']['date'], $fiiDir, number_format(abs($fiiNet), 2), $diiDir, number_format(abs($diiNet), 2)),
                    [
                        'fii_net_amount' => round($fiiNet, 4),
                        'dii_net_amount' => round($diiNet, 4),
                        'date' => $latestByInvestor['fii']['date'],
                    ],
                    $latestByInvestor['fii']['at'],
                    'fii_dii_divergence|'.$latestByInvestor['fii']['date']
                );
            }
        }

        return $created;
    }

    private function isTradingDay(Carbon $local): bool
    {
        $events = ExchangeCalendarEvent::query()
            ->where('segment', 'equity')
            ->where('event_date', $local->toDateString())
            ->whereIn('exchange', ['NSE', 'BSE', ExchangeCalendarEvent::EXCHANGE_BOTH])
            ->get()
            ->keyBy('exchange');

        foreach (['NSE', 'BSE'] as $exchange) {
            $event = $events->get($exchange) ?? $events->get(ExchangeCalendarEvent::EXCHANGE_BOTH);
            if ($event?->hasSpecialSession()) {
                return true;
            }
            if ($event === null && ! $local->isWeekend()) {
                return true;
            }
        }

        return false;
    }

    /** @return array<string, array{price: float, previous_close: ?float, change_percent: ?float}> */
    private function benchmarkSnapshots(string $dateStr): array
    {
        $snapshots = [];
        $quotes = DB::table('index_quotes')
            ->whereIn('index_code', ['NIFTY_50', 'BSE_SENSEX'])
            ->get()
            ->keyBy('index_code');

        foreach (['NIFTY_50', 'BSE_SENSEX'] as $code) {
            $q = $quotes->get($code);
            if ($q && is_numeric($q->price) && (float) $q->price > 0) {
                $snapshots[$code] = [
                    'price' => (float) $q->price,
                    'previous_close' => is_numeric($q->previous_close) ? (float) $q->previous_close : null,
                    'change_percent' => is_numeric($q->change_percent) ? round((float) $q->change_percent, 2) : null,
                ];
            } else {
                $eod = DB::table('indices_prices')
                    ->where('index_code', $code)
                    ->where('traded_date', '<=', $dateStr)
                    ->orderByDesc('traded_date')
                    ->first();
                if ($eod && is_numeric($eod->close) && (float) $eod->close > 0) {
                    $snapshots[$code] = [
                        'price' => (float) $eod->close,
                        'previous_close' => is_numeric($eod->prev_close) ? (float) $eod->prev_close : null,
                        'change_percent' => is_numeric($eod->change_percent) ? round((float) $eod->change_percent, 2) : null,
                    ];
                }
            }
        }

        return $snapshots;
    }

    /** @return array{advances: int, declines: int} */
    private function dailyBreadthSnapshot(Carbon $local): array
    {
        $todayStartUtc = $local->copy()->startOfDay()->utc()->format('Y-m-d H:i:s');
        $advances = DB::table('equity_quotes')
            ->where('fetched_at', '>=', $todayStartUtc)
            ->where('change_percent', '>', 0)
            ->count();
        $declines = DB::table('equity_quotes')
            ->where('fetched_at', '>=', $todayStartUtc)
            ->where('change_percent', '<', 0)
            ->count();

        return ['advances' => $advances, 'declines' => $declines];
    }

    private function insertMarketNudge(
        string $source,
        string $sourceKey,
        string $rule,
        string $severity,
        string $title,
        string $message,
        array $metrics,
        Carbon $eventAt,
        string $fingerprintSeed
    ): int {
        return MarketNudge::query()->insertOrIgnore([
            'source' => $source,
            'source_key' => $sourceKey,
            'rule' => $rule,
            'severity' => $severity,
            'title' => $title,
            'message' => $message,
            'metrics' => json_encode($metrics, JSON_THROW_ON_ERROR),
            'event_at' => $eventAt,
            'fingerprint' => hash('sha256', $fingerprintSeed),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
