<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Upstox news times were stored as UTC wall-clock values but read back as IST,
 * so they displayed 5h30m early. Recompute each from the original Upstox
 * epoch timestamp; idempotent, so it is safe to run more than once.
 */
return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('market_news')) {
            return;
        }

        $timezone = config('app.timezone');

        DB::table('market_news')
            ->whereNotNull('raw_data')
            ->select(['id', 'raw_data'])
            ->orderBy('id')
            ->chunkById(500, function ($rows) use ($timezone) {
                foreach ($rows as $row) {
                    $ms = json_decode((string) $row->raw_data, true)['published_time'] ?? null;
                    if (!is_numeric($ms)) {
                        continue;
                    }

                    DB::table('market_news')->where('id', $row->id)->update([
                        'published_at' => Carbon::createFromTimestampMsUTC((int) $ms)
                            ->setTimezone($timezone)
                            ->toDateTimeString(),
                    ]);
                }
            });
    }

    public function down()
    {
        // Not reversible: the previous values were wrong.
    }
};
