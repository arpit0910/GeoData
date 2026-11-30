<?php

namespace App\Services;

use App\Models\CompanyFundamental;
use App\Models\Equity;
use Throwable;

class CompanyFundamentalsSyncService
{
    public const DATASETS = [
        'profile',
        'balance_sheet',
        'cash_flow',
        'income_statement',
        'share_holdings',
        'key_ratios',
        'corporate_actions',
        'competitors',
    ];

    public function __construct(
        private readonly UpstoxMarketDataService $marketData
    ) {
    }

    /** @return array{requested: int, saved: int, skipped: int, failed: int, errors: array<int, string>, unavailable: array<int, string>} */
    public function sync(Equity $equity, array $datasets = [], int $delayMs = 250): array
    {
        $definitions = collect($this->definitions())
            ->when($datasets !== [], fn ($items) => $items->whereIn('dataset', $datasets))
            ->values();

        $stats = [
            'requested' => 0,
            'saved' => 0,
            'skipped' => 0,
            'failed' => 0,
            'errors' => [],
            'unavailable' => [],
        ];

        foreach ($definitions as $index => $definition) {
            $stats['requested']++;

            try {
                $payload = $this->marketData->fundamentals(
                    $equity->isin,
                    $definition['endpoint'],
                    $definition['query']
                );

                CompanyFundamental::updateOrCreate(
                    [
                        'isin' => $equity->isin,
                        'dataset' => $definition['dataset'],
                        'statement_type' => $definition['statement_type'],
                        'time_period' => $definition['time_period'],
                    ],
                    [
                        'equity_id' => $equity->id,
                        'payload' => $payload,
                        'synced_at' => now()->utc(),
                    ]
                );

                if ($definition['dataset'] === 'profile') {
                    $this->applyProfileToEquity($equity, $payload);
                }

                $stats['saved']++;
            } catch (Throwable $exception) {
                if ($this->isUnavailableInstrument($exception)) {
                    $stats['skipped']++;
                    $stats['unavailable'][] = $definition['dataset'];
                } else {
                    $stats['failed']++;
                    $stats['errors'][] = $definition['dataset'].': '.$exception->getMessage();
                    report($exception);

                    if (preg_match('/HTTP (401|403)\b/', $exception->getMessage()) === 1) {
                        break;
                    }
                }
            }

            if ($delayMs > 0 && $index < $definitions->count() - 1) {
                usleep($delayMs * 1000);
            }
        }

        return $stats;
    }

    private function isUnavailableInstrument(Throwable $exception): bool
    {
        return preg_match(
            '/HTTP (400|404)\b.*(?:Invalid Instrument key|instrument.*not found)/i',
            $exception->getMessage()
        ) === 1;
    }

    /** @param array<string, mixed> $profile */
    private function applyProfileToEquity(Equity $equity, array $profile): void
    {
        $sector = trim((string) ($profile['sector'] ?? ''));
        $industry = trim((string) ($profile['industry'] ?? ''));
        $basicIndustry = trim((string) ($profile['basic_industry'] ?? ''));
        $description = trim((string) ($profile['company_profile'] ?? $profile['about'] ?? $profile['description'] ?? ''));
        $website = trim((string) ($profile['company_website'] ?? $profile['website'] ?? ''));
        $cin = trim((string) ($profile['cin'] ?? ''));
        $updates = [];

        if ($sector !== '') {
            $updates['sector'] = mb_substr($sector, 0, 255);
            if ($industry === '' && trim((string) $equity->industry) === '') {
                $updates['industry'] = mb_substr($sector, 0, 255);
            }
        }
        if ($industry !== '') {
            $updates['industry'] = mb_substr($industry, 0, 255);
        }
        if ($basicIndustry !== '') {
            $updates['basic_industry'] = mb_substr($basicIndustry, 0, 255);
        }
        if ($description !== '') {
            $updates['company_profile'] = $description;
        }
        if ($website !== '') {
            $updates['company_website'] = mb_substr($website, 0, 255);
        }
        if ($cin !== '') {
            $updates['cin'] = mb_substr($cin, 0, 50);
        }

        if ($updates !== []) {
            $equity->forceFill($updates)->save();
        }
    }

    /** @return array<int, array{dataset: string, endpoint: string, statement_type: string, time_period: string, query: array<string, scalar>}> */
    private function definitions(): array
    {
        $definitions = [
            $this->definition('profile', 'profile'),
            $this->definition('share_holdings', 'share-holdings', 'not_applicable', 'quarterly'),
            $this->definition('key_ratios', 'key-ratios'),
            $this->definition('corporate_actions', 'corporate-actions'),
            $this->definition('competitors', 'competitors'),
        ];

        foreach (['consolidated', 'standalone'] as $statementType) {
            $definitions[] = $this->definition(
                'balance_sheet',
                'balance-sheet',
                $statementType,
                'yearly',
                ['type' => $statementType, 'fs' => 'true']
            );
            $definitions[] = $this->definition(
                'cash_flow',
                'cash-flow',
                $statementType,
                'yearly',
                ['type' => $statementType, 'fs' => 'true']
            );

            foreach (['yearly', 'quarterly'] as $timePeriod) {
                $definitions[] = $this->definition(
                    'income_statement',
                    'income-statement',
                    $statementType,
                    $timePeriod,
                    ['type' => $statementType, 'time_period' => $timePeriod, 'fs' => 'true']
                );
            }
        }

        return $definitions;
    }

    /** @param array<string, scalar> $query */
    private function definition(
        string $dataset,
        string $endpoint,
        string $statementType = 'not_applicable',
        string $timePeriod = 'not_applicable',
        array $query = []
    ): array {
        return [
            'dataset' => $dataset,
            'endpoint' => $endpoint,
            'statement_type' => $statementType,
            'time_period' => $timePeriod,
            'query' => $query,
        ];
    }
}
