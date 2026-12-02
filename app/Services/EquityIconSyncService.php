<?php

namespace App\Services;

use App\Models\Equity;
use App\Support\TlsCaBundle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class EquityIconSyncService
{
    public function eligibleQuery(): Builder
    {
        return Equity::query()
            ->where('is_active', true)
            ->whereIn('series', Equity::STOCK_SERIES)
            ->whereNotNull('isin')
            ->where('isin', '<>', '')
            ->orderBy('id');
    }

    public function urlTemplate(): string
    {
        $urlTemplate = trim((string) config('market_data.equity_icons.url'));
        if ($urlTemplate === '' || ! str_contains($urlTemplate, '{isin}')) {
            throw new RuntimeException('The equity icon URL must contain an {isin} placeholder.');
        }

        return $urlTemplate;
    }

    /**
     * Sync a batch of equities concurrently using Http::pool, retrying transient connection drops.
     *
     * @param  Collection<int, Equity>  $equities
     * @return array<int, array{isin: string, company_name: string, status: string, message: ?string}>
     */
    public function syncBatch(Collection $equities, string $urlTemplate, bool $force = false): array
    {
        $results = [];
        foreach ($equities as $equity) {
            $results[] = $this->syncOne($equity, $urlTemplate, $force);
        }

        return $results;
    }

    /** @return array{isin: string, company_name: string, status: string, message: ?string} */
    public function syncOne(Equity $equity, string $urlTemplate, bool $force = false): array
    {
        $directory = public_path('assets/equity-icons');
        File::ensureDirectoryExists($directory);

        $isin = strtoupper(trim((string) $equity->isin));
        $relativePath = 'assets/equity-icons/'.$isin.'.svg';
        $logoUrl = asset($relativePath);
        $path = public_path($relativePath);

        if (! $force && File::exists($path)) {
            if ($equity->logo_url !== $logoUrl) {
                $equity->update(['logo_url' => $logoUrl]);
            }

            return [
                'isin' => $isin,
                'company_name' => (string) $equity->company_name,
                'status' => 'existing',
                'message' => null,
            ];
        }

        try {
            $response = Http::accept('image/svg+xml')
                ->connectTimeout(5)
                ->timeout(10)
                ->retry(2, 300, fn ($exception) => $exception instanceof ConnectionException
                    || ($exception instanceof RequestException && $exception->response->status() >= 500), throw: false)
                ->withOptions(['verify' => TlsCaBundle::resolve(config('market_data.ca_bundle'))])
                ->get(str_replace('{isin}', rawurlencode($isin), $urlTemplate));

            return $this->handleResponse($equity, $isin, $path, $logoUrl, $response);
        } catch (ConnectionException) {
            return [
                'isin' => $isin,
                'company_name' => (string) $equity->company_name,
                'status' => 'connection_skipped',
                'message' => 'connection unavailable; skipped.',
            ];
        } catch (Throwable $exception) {
            return [
                'isin' => $isin,
                'company_name' => (string) $equity->company_name,
                'status' => 'failed',
                'message' => $exception->getMessage(),
            ];
        }
    }

    /** @return array{isin: string, company_name: string, status: string, message: ?string} */
    private function handleResponse(Equity $equity, string $isin, string $path, string $logoUrl, Response $response): array
    {
        try {
            if ($response->status() === 404 || trim($response->header('X-Logo-Fallback')) !== '') {
                $equity->update(['logo_url' => null]);

                return [
                    'isin' => $isin,
                    'company_name' => (string) $equity->company_name,
                    'status' => 'missing',
                    'message' => null,
                ];
            }

            if (! $response->successful()) {
                throw new RuntimeException("HTTP {$response->status()}");
            }

            $svg = $response->body();
            if (! $this->isSafeSvg($svg)) {
                throw new RuntimeException('invalid or unsafe SVG');
            }

            File::put($path, $svg);
            $equity->update(['logo_url' => $logoUrl]);

            return [
                'isin' => $isin,
                'company_name' => (string) $equity->company_name,
                'status' => 'downloaded',
                'message' => null,
            ];
        } catch (Throwable $exception) {
            return [
                'isin' => $isin,
                'company_name' => (string) $equity->company_name,
                'status' => 'failed',
                'message' => $exception->getMessage(),
            ];
        }
    }

    private function isSafeSvg(string $svg): bool
    {
        return $svg !== ''
            && strlen($svg) <= 524288
            && stripos($svg, '<svg') !== false
            && preg_match('/<(?:script|foreignObject)\b|\bon\w+\s*=|javascript:/i', $svg) !== 1;
    }
}
