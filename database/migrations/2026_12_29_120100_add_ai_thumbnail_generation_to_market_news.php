<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('market_news', function (Blueprint $table) {
            $table->boolean('thumbnail_is_ai_generated')->default(false);
            $table->string('thumbnail_generation_status', 16)->default('skipped')->index();
            $table->string('thumbnail_ai_model', 120)->nullable();
            $table->dateTime('thumbnail_ai_generated_at')->nullable();
            $table->unsignedTinyInteger('thumbnail_generation_attempts')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('market_news', function (Blueprint $table) {
            $table->dropIndex(['thumbnail_generation_status']);
            $table->dropColumn([
                'thumbnail_is_ai_generated', 'thumbnail_generation_status', 'thumbnail_ai_model',
                'thumbnail_ai_generated_at', 'thumbnail_generation_attempts',
            ]);
        });
    }
};
