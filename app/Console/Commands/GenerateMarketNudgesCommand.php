<?php

namespace App\Console\Commands;

use App\Services\MarketNudgeService;
use Illuminate\Console\Command;

class GenerateMarketNudgesCommand extends Command
{
    protected $signature = 'market:nudges:generate {--type=all : all, ipo, activity, corporate_action, or calendar}';

    protected $description = 'Generate deduplicated IPO, institutional activity, corporate action, and calendar nudges';

    public function handle(MarketNudgeService $nudges): int
    {
        $type = strtolower(trim((string) $this->option('type')));
        if (!in_array($type, ['all', 'ipo', 'activity', 'corporate_action', 'calendar'], true)) {
            $this->error('--type must be all, ipo, activity, corporate_action, or calendar.');
            return self::INVALID;
        }

        $created = match ($type) {
            'ipo' => $nudges->generateOpenIpoNudges(),
            'activity' => $nudges->generateInstitutionalNudges(),
            'corporate_action' => $nudges->generateCorporateActionNudges(),
            'calendar' => $nudges->generateCalendarNudges(),
            default => $nudges->generateAll(),
        };

        $this->info("Created {$created} market nudge(s).");
        return self::SUCCESS;
    }
}
