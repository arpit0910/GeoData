<?php

namespace App\Console\Commands;

use App\Services\EquityIconSyncService;
use Illuminate\Console\Command;
use RuntimeException;

class SyncEquityIconsCommand extends Command
{
    protected $signature = 'equities:sync-icons
        {--force : Download icons that already exist again}
        {--limit= : Limit the number of equities processed}';

    protected $description = 'Download company icons for active stocks from the configured ISIN logo source';

    public function handle(EquityIconSyncService $iconSync): int
    {
        try {
            $urlTemplate = $iconSync->urlTemplate();
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            return self::FAILURE;
        }

        $limit = $this->option('limit') === null ? null : max(1, (int) $this->option('limit'));
        $query = $iconSync->eligibleQuery();
        if ($limit !== null) {
            $query->limit($limit);
        }

        $equities = $query->get(['id', 'isin', 'company_name', 'logo_url']);
        if ($equities->isEmpty()) {
            $this->warn('No active stocks were found.');
            return self::SUCCESS;
        }

        set_time_limit(0);
        $counts = ['downloaded' => 0, 'existing' => 0, 'missing' => 0, 'connection_skipped' => 0, 'failed' => 0];
        $force = (bool) $this->option('force');
        $progress = $this->output->createProgressBar($equities->count());
        $progress->start();

        foreach ($equities->chunk(15) as $chunk) {
            foreach ($iconSync->syncBatch($chunk, $urlTemplate, $force) as $result) {
                $counts[$result['status']] = ($counts[$result['status']] ?? 0) + 1;

                if ($result['status'] === 'connection_skipped' || $result['status'] === 'failed') {
                    $this->newLine();
                    $this->warn("{$result['isin']} ({$result['company_name']}): {$result['message']}");
                }

                $progress->advance();
            }
        }

        $progress->finish();
        $this->newLine(2);
        $this->info("Equity icon sync complete: {$counts['downloaded']} downloaded, {$counts['existing']} already present, {$counts['missing']} unavailable, {$counts['connection_skipped']} connection skipped, {$counts['failed']} failed.");

        return $counts['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}
