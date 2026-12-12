<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('market_news', function (Blueprint $table) {
            $table->string('thumbnail_check', 12)->default('clear')->index();
        });

        DB::table('market_news')->where('thumbnail', '<>', '')
            ->orWhere('raw_data->thumbnail', 'like', 'http%')
            ->update(['thumbnail_check' => 'pending']);
        Cache::forget('website.market.overview');
    }

    public function down(): void
    {
        Schema::table('market_news', function (Blueprint $table) {
            $table->dropIndex(['thumbnail_check']);
            $table->dropColumn('thumbnail_check');
        });
    }
};
