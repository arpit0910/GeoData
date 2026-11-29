<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * full  = rewrite the complete article text supplied in the feed.
     * brief = write a short original brief from the headline and feed excerpt,
     *         crediting and linking the publisher; article text is never stored.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('news_sources', 'rewrite_mode')) {
            Schema::table('news_sources', function (Blueprint $table) {
                $table->string('rewrite_mode', 10)->default('full')->after('allow_ai_rewrite');
            });
        }
    }

    public function down(): void
    {
        Schema::table('news_sources', function (Blueprint $table) {
            $table->dropColumn('rewrite_mode');
        });
    }
};
