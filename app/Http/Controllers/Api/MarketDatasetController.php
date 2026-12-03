<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CompanyFundamental;
use App\Models\Equity;
use App\Models\EquityPrice;
use App\Models\GlobalInstrument;
use App\Models\InstitutionalActivity;
use App\Models\Ipo;
use App\Models\MarketNudge;
use App\Services\CompanyFundamentalsSyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MarketDatasetController extends Controller
{
    public function nudges(Request $request): JsonResponse
    {
        $type = strtolower(trim((string) $request->input('type', '')));
        if ($type !== '' && !in_array($type, ['ipo', 'fii', 'dii', 'corporate_action', 'calendar', 'session'], true)) {
            return response()->json(['success' => false, 'message' => 'type must be ipo, fii, dii, corporate_action, calendar, or session.'], 422);
        }
        foreach (['from', 'to'] as $dateField) {
            if ($request->filled($dateField) && !$this->validDate((string) $request->input($dateField))) {
                return response()->json(['success' => false, 'message' => "{$dateField} must use YYYY-MM-DD format."], 422);
            }
        }

        $dateTo = $request->input('to', now('Asia/Kolkata')->toDateString());
        $dateFrom = $request->input('from', now('Asia/Kolkata')->subDays(29)->toDateString());
        $query = MarketNudge::query()
            ->when($type !== '', fn ($query) => $query->where('source', $type))
            ->whereDate('event_at', '>=', $dateFrom)
            ->whereDate('event_at', '<=', $dateTo)
            ->latest('event_at');

        $perPage = min(max((int) $request->input('per_page', 25), 1), 100);
        $nudges = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'data' => collect($nudges->items())->map(fn (MarketNudge $nudge) => [
                'id' => $nudge->id,
                'type' => $nudge->source,
                'source_key' => $nudge->source_key,
                'rule' => $nudge->rule,
                'severity' => $nudge->severity,
                'title' => $nudge->title,
                'message' => $nudge->message,
                'metrics' => $nudge->metrics,
                'event_at' => $nudge->event_at?->toIso8601String(),
            ])->all(),
            'pagination' => [
                'current_page' => $nudges->currentPage(),
                'last_page' => $nudges->lastPage(),
                'per_page' => $nudges->perPage(),
                'total' => $nudges->total(),
            ],
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    public function ipos(Request $request): JsonResponse
    {
        $status = strtolower(trim((string) $request->input('status', '')));
        $issueType = strtolower(trim((string) $request->input('issue_type', '')));
        if ($status !== '' && !in_array($status, ['upcoming', 'open', 'closed', 'listed'], true)) {
            return response()->json(['success' => false, 'message' => 'Unsupported IPO status.'], 422);
        }
        if ($issueType !== '' && !in_array($issueType, ['regular', 'sme'], true)) {
            return response()->json(['success' => false, 'message' => 'issue_type must be regular or sme.'], 422);
        }

        $query = Ipo::query();

        foreach (['status', 'issue_type'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, strtolower(trim((string) $request->input($filter))));
            }
        }
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('symbol', 'like', "%{$search}%")
                ->orWhere('industry', 'like', "%{$search}%"));
        }

        $perPage = min(max((int) $request->input('per_page', 25), 1), 100);
        $ipos = $query
            ->orderByRaw("CASE status WHEN 'open' THEN 1 WHEN 'upcoming' THEN 2 WHEN 'closed' THEN 3 ELSE 4 END")
            ->orderByDesc('bidding_start_date')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => collect($ipos->items())->map(fn (Ipo $ipo) => $this->ipoData($ipo))->all(),
            'pagination' => $this->pagination($ipos),
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    public function ipo(string $slug): JsonResponse
    {
        $ipo = Ipo::query()->where('slug', $slug)->first();
        if (!$ipo) {
            return response()->json(['success' => false, 'message' => 'IPO not found.'], 404);
        }

        $details = $this->sanitizePayload($ipo->details);
        if ($ipo->status === 'listed') {
            $stockDetails = $this->listedStockDetails($ipo);
            if ($stockDetails !== null) {
                $details = is_array($details) ? $details : [];
                $details['stock_details'] = $stockDetails;
            }
        }

        return response()->json([
            'success' => true,
            'data' => $this->ipoData($ipo) + ['details' => $details],
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    public function institutionalActivity(Request $request): JsonResponse
    {
        return $this->institutionalActivityFor($request, null);
    }

    public function fiiActivity(Request $request): JsonResponse
    {
        return $this->institutionalActivityFor($request, 'fii');
    }

    public function diiActivity(Request $request): JsonResponse
    {
        return $this->institutionalActivityFor($request, 'dii');
    }

    private function institutionalActivityFor(Request $request, ?string $fixedInvestorType): JsonResponse
    {
        $investorType = $fixedInvestorType ?? strtolower(trim((string) $request->input('investor_type', '')));
        $interval = strtoupper(trim((string) $request->input('interval', '1D')));
        if ($fixedInvestorType === null && $investorType !== '' && !in_array($investorType, ['fii', 'dii'], true)) {
            return response()->json(['success' => false, 'message' => 'investor_type must be fii or dii.'], 422);
        }
        if (!in_array($interval, ['1D', '1M'], true)) {
            return response()->json(['success' => false, 'message' => 'interval must be 1D or 1M.'], 422);
        }
        foreach (['from', 'to'] as $dateField) {
            if ($request->filled($dateField) && !$this->validDate((string) $request->input($dateField))) {
                return response()->json(['success' => false, 'message' => "{$dateField} must use YYYY-MM-DD format."], 422);
            }
        }

        $query = InstitutionalActivity::query()->where('interval', $interval);
        if ($investorType !== '') {
            $query->where('investor_type', $investorType);
        }
        if ($request->filled('data_type')) {
            $query->where('data_type', trim((string) $request->input('data_type')));
        }
        if ($request->filled('from')) {
            $query->whereDate('activity_at', '>=', trim((string) $request->input('from')));
        }
        if ($request->filled('to')) {
            $query->whereDate('activity_at', '<=', trim((string) $request->input('to')));
        }

        $perPage = min(max((int) $request->input('per_page', 50), 1), 100);
        $records = $query->orderByDesc('activity_at')->orderBy('investor_type')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => collect($records->items())->map(function (InstitutionalActivity $record) {
                $buy = $record->buy_amount;
                $sell = $record->sell_amount;

                return [
                    'investor_type' => strtoupper($record->investor_type),
                    'data_type' => $record->data_type,
                    'interval' => $record->interval,
                    'activity_at' => $record->activity_at?->toIso8601String(),
                    'buy_amount' => $buy,
                    'sell_amount' => $sell,
                    'net_amount' => $buy !== null && $sell !== null ? round($buy - $sell, 4) : null,
                    'buy_contracts' => $record->buy_contracts,
                    'sell_contracts' => $record->sell_contracts,
                    'oi_contracts' => $record->oi_contracts,
                    'oi_amount' => $record->oi_amount,
                    'total_long_contracts' => $record->total_long_contracts,
                    'total_short_contracts' => $record->total_short_contracts,
                    'total_call_long_contracts' => $record->total_call_long_contracts,
                    'total_put_long_contracts' => $record->total_put_long_contracts,
                    'total_call_short_contracts' => $record->total_call_short_contracts,
                    'total_put_short_contracts' => $record->total_put_short_contracts,
                    'synced_at' => $record->synced_at?->toIso8601String(),
                ];
            })->all(),
            'pagination' => $this->pagination($records),
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * GET /api/v1/market/global-instruments
     */
    public function globalInstruments(Request $request): JsonResponse
    {
        $query = GlobalInstrument::query()->where('is_active', true);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('trading_symbol', 'like', "%{$search}%")
                ->orWhere('country', 'like', "%{$search}%"));
        }

        foreach (['segment', 'country', 'instrument_type'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, trim((string) $request->input($filter)));
            }
        }

        $perPage = min(max((int) $request->input('per_page', 25), 1), 100);
        $instruments = $query->orderBy('name')->paginate($perPage);

        $data = collect($instruments->items())->map(fn (GlobalInstrument $instrument) => [
            'id' => $instrument->id,
            'name' => $instrument->name,
            'trading_symbol' => $instrument->trading_symbol,
            'segment' => $instrument->segment,
            'exchange' => $instrument->exchange,
            'country' => $instrument->country,
            'instrument_type' => $instrument->instrument_type,
            'latency' => $instrument->latency,
            'trading_hours' => [
                'start' => $instrument->start_time,
                'end' => $instrument->end_time,
                'week_days' => $instrument->week_days,
            ],
            'synced_at' => $instrument->synced_at?->toIso8601String(),
        ])->all();

        return response()->json([
            'success' => true,
            'data' => $data,
            'pagination' => $this->pagination($instruments),
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * GET /api/v1/market/company-fundamentals/{isin}
     */
    public function companyFundamentals(Request $request, string $isin): JsonResponse
    {
        $isin = strtoupper(trim($isin));
        if (! preg_match('/^[A-Z]{2}[A-Z0-9]{9}[0-9]$/', $isin)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid ISIN format. ISIN must contain 12 alphanumeric characters.',
            ], 422);
        }

        $datasetInput = $request->input('dataset', '');
        $datasetValues = is_array($datasetInput)
            ? $datasetInput
            : preg_split('/[\s,]+/', (string) $datasetInput);
        $datasets = collect($datasetValues)
            ->map(fn ($dataset) => strtolower(trim((string) $dataset)))
            ->filter()->unique()->values();
        $invalidDatasets = $datasets->diff(CompanyFundamentalsSyncService::DATASETS);
        if ($invalidDatasets->isNotEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Unsupported dataset selection.',
                'allowed_datasets' => CompanyFundamentalsSyncService::DATASETS,
            ], 422);
        }

        $query = CompanyFundamental::query()->where('isin', $isin);
        if ($datasets->isNotEmpty()) {
            $query->whereIn('dataset', $datasets->all());
        }
        foreach (['statement_type', 'time_period'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, strtolower(trim((string) $request->input($filter))));
            }
        }

        $records = $query
            ->orderBy('dataset')
            ->orderBy('statement_type')
            ->orderBy('time_period')
            ->get();

        if ($records->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => "No company fundamentals found for ISIN '{$isin}'.",
            ], 404);
        }

        $equity = Equity::query()->where('isin', $isin)->first();

        return response()->json([
            'success' => true,
            'isin' => $isin,
            'company' => [
                'name' => $equity?->company_name,
                'nse_symbol' => $equity?->nse_symbol,
                'bse_symbol' => $equity?->bse_symbol,
                'industry' => $equity?->industry,
                'sector' => $equity?->sector,
            ],
            'available_datasets' => $records->pluck('dataset')->unique()->values(),
            'data' => $records->map(fn (CompanyFundamental $record) => [
                'dataset' => $record->dataset,
                'statement_type' => $record->statement_type,
                'time_period' => $record->time_period,
                'payload' => $this->sanitizePayload($record->payload),
                'synced_at' => $record->synced_at?->toIso8601String(),
            ])->values(),
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    private function pagination($paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'from' => $paginator->firstItem() ?? 0,
            'to' => $paginator->lastItem() ?? 0,
        ];
    }

    private function ipoData(Ipo $ipo): array
    {
        $details = is_array($ipo->details) ? $this->sanitizePayload($ipo->details) : [];

        return [
            'slug' => $ipo->slug,
            'symbol' => $ipo->symbol ?? $this->stringOrNull($details['symbol'] ?? null),
            'name' => $ipo->name,
            'status' => $ipo->status,
            'isin' => $ipo->isin ?? $this->stringOrNull($details['isin'] ?? null),
            'issue_type' => $ipo->issue_type ?? $this->stringOrNull($details['issue_type'] ?? null),
            'issue_size' => $ipo->issue_size ?? $this->floatOrNull($details['issue_size'] ?? null),
            'industry' => $ipo->industry ?? $this->stringOrNull($details['industry'] ?? null),
            'minimum_price' => $ipo->minimum_price ?? $this->floatOrNull($details['minimum_price'] ?? null),
            'maximum_price' => $ipo->maximum_price ?? $this->floatOrNull($details['maximum_price'] ?? null),
            'bidding_start_date' => $ipo->bidding_start_date?->format('Y-m-d') ?? $this->stringOrNull($details['bidding_start_date'] ?? null),
            'bidding_end_date' => $ipo->bidding_end_date?->format('Y-m-d') ?? $this->stringOrNull($details['bidding_end_date'] ?? null),
            'daily_start_time' => $this->stringOrNull($details['daily_start_time'] ?? null),
            'daily_end_time' => $this->stringOrNull($details['daily_end_time'] ?? null),
            'face_value' => $this->floatOrNull($details['face_value'] ?? null),
            'tick_size' => $this->floatOrNull($details['tick_size'] ?? null),
            'lot_size' => $this->intOrNull($details['lot_size'] ?? null),
            'minimum_quantity' => $this->intOrNull($details['minimum_quantity'] ?? null),
            'cut_off_price' => $this->floatOrNull($details['cut_off_price'] ?? null),
            'listing_price' => $this->floatOrNull($details['listing_price'] ?? null),
            'listing_exchange' => $this->stringOrNull($details['listing_exchange'] ?? null),
            'listing_date' => $this->stringOrNull($details['listing_date'] ?? data_get($details, 'timeline.listing_date')),
            'total_subscription' => $ipo->total_subscription ?? $this->floatOrNull($details['total_subscription'] ?? null),
            'rhp_url' => $this->stringOrNull($details['rhp_url'] ?? null),
            'drhp_url' => $this->stringOrNull($details['drhp_url'] ?? null),
            'timeline' => is_array($details['timeline'] ?? null) ? $details['timeline'] : null,
            'registrar' => $details['registrar'] ?? null,
            'subscription' => $details['subscription'] ?? ($details['subscription_details'] ?? ($details['categories'] ?? null)),
            'synced_at' => $ipo->synced_at?->toIso8601String(),
        ];
    }

    private function stringOrNull(mixed $value): ?string
    {
        if (!is_scalar($value)) {
            return null;
        }

        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }

    private function floatOrNull(mixed $value): ?float
    {
        return is_numeric($value) && is_finite((float) $value) ? (float) $value : null;
    }

    private function intOrNull(mixed $value): ?int
    {
        return is_numeric($value) && is_finite((float) $value) ? (int) $value : null;
    }

    /**
     * Build summary stock details for a listed IPO without daily price history.
     *
     * @return array<string, mixed>|null
     */
    private function listedStockDetails(Ipo $ipo): ?array
    {
        $isin = $this->stringOrNull($ipo->isin ?? data_get($ipo->details, 'isin'));
        $symbol = $this->stringOrNull($ipo->symbol ?? data_get($ipo->details, 'symbol'));

        $equity = null;
        if ($isin !== null) {
            $equity = Equity::query()->where('isin', strtoupper($isin))->first();
        }
        if ($equity === null && $symbol !== null) {
            $equity = Equity::query()
                ->where(fn ($q) => $q->where('nse_symbol', $symbol)->orWhere('bse_symbol', $symbol))
                ->first();
        }
        if ($equity === null) {
            return null;
        }

        $latestPrice = EquityPrice::query()
            ->where('equity_id', $equity->id)
            ->orderByDesc('traded_date')
            ->orderByDesc('id')
            ->first();

        $about = $this->stringOrNull($equity->company_profile);
        if ($about === null) {
            $profilePayload = CompanyFundamental::query()
                ->where('equity_id', $equity->id)
                ->where('dataset', 'profile')
                ->value('payload');
            if (is_array($profilePayload)) {
                $about = $this->stringOrNull(
                    $profilePayload['about']
                    ?? $profilePayload['description']
                    ?? $profilePayload['company_profile']
                    ?? null
                );
            }
        }

        $returnPeriods = ['1d', '3d', '7d', '1m', '3m', '6m', '9m', '1y', '3y'];
        $returns = null;
        if ($latestPrice !== null) {
            $nseReturns = [];
            $bseReturns = [];
            foreach ($returnPeriods as $period) {
                $nseReturns[$period] = $this->floatOrNull($latestPrice->{"nse_chg_{$period}"});
                $bseReturns[$period] = $this->floatOrNull($latestPrice->{"bse_chg_{$period}"});
            }
            $returns = [
                'nse' => $nseReturns,
                'bse' => $bseReturns,
            ];
        }

        return [
            'isin' => $equity->isin,
            'company_name' => $equity->company_name,
            'short_name' => $equity->short_name,
            'nse_symbol' => $equity->nse_symbol,
            'bse_symbol' => $equity->bse_symbol,
            'series' => $equity->series,
            'security_type' => $equity->security_type,
            'sector' => $equity->sector,
            'industry' => $equity->industry,
            'basic_industry' => $equity->basic_industry,
            'about' => $about,
            'icon' => $equity->logo_url,
            'company_website' => $equity->company_website,
            'cin' => $equity->cin,
            'market_cap' => $this->floatOrNull($latestPrice?->market_cap ?? $equity->market_cap),
            'market_cap_category' => $equity->market_cap_category,
            'face_value' => $this->floatOrNull($equity->face_value),
            'listing_date' => $equity->listing_date?->format('Y-m-d'),
            'market_lot' => $equity->market_lot,
            'index_membership' => $equity->index_membership,
            'is_active' => $equity->is_active,
            'latest_price' => $latestPrice ? [
                'traded_date' => $latestPrice->traded_date?->format('Y-m-d'),
                'nse_close' => $this->floatOrNull($latestPrice->nse_close),
                'nse_last' => $this->floatOrNull($latestPrice->nse_last),
                'nse_prev_close' => $this->floatOrNull($latestPrice->nse_prev_close),
                'bse_close' => $this->floatOrNull($latestPrice->bse_close),
                'bse_last' => $this->floatOrNull($latestPrice->bse_last),
                'bse_prev_close' => $this->floatOrNull($latestPrice->bse_prev_close),
                'pe_ratio' => $this->floatOrNull($latestPrice->pe_ratio),
                'pb_ratio' => $this->floatOrNull($latestPrice->pb_ratio),
                'dividend_yield' => $this->floatOrNull($latestPrice->dividend_yield),
                'eps' => $this->floatOrNull($latestPrice->eps),
            ] : null,
            'returns' => $returns,
        ];
    }

    private function validDate(string $value): bool
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value;
    }

    private function sanitizePayload(mixed $value): mixed
    {
        if (is_array($value)) {
            $sanitized = [];
            foreach ($value as $key => $item) {
                $normalizedKey = strtolower((string) $key);
                if (str_contains($normalizedKey, 'instrument_key')
                    || str_contains($normalizedKey, 'instrument_token')
                    || str_contains($normalizedKey, 'access_token')
                    || str_contains($normalizedKey, 'provider')
                    || str_contains($normalizedKey, 'upstox')) {
                    continue;
                }

                $sanitized[$key] = $this->sanitizePayload($item);
            }

            return $sanitized;
        }

        if (is_string($value)) {
            return preg_replace('/upstox/i', 'market data source', $value);
        }

        return $value;
    }
}
