<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('market_news', function (Blueprint $table) {
            $table->boolean('thumbnail_is_custom')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('market_news', fn (Blueprint $table) => $table->dropColumn('thumbnail_is_custom'));
    }
};
