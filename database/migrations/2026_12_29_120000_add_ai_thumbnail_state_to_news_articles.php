<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news_articles', function (Blueprint $table) {
            $table->string('thumbnail_status', 16)->default('skipped')->index();
            $table->string('generated_thumbnail_path', 500)->nullable();
            $table->string('thumbnail_model', 120)->nullable();
            $table->dateTime('thumbnail_generated_at')->nullable();
            $table->unsignedTinyInteger('thumbnail_attempts')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('news_articles', function (Blueprint $table) {
            $table->dropIndex(['thumbnail_status']);
            $table->dropColumn([
                'thumbnail_status', 'generated_thumbnail_path', 'thumbnail_model',
                'thumbnail_generated_at', 'thumbnail_attempts',
            ]);
        });
    }
};
