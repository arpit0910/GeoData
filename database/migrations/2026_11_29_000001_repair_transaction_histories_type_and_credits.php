<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Some environments recorded the 2026_04_02 type/credits migrations as run
 * without the columns existing. Re-add them idempotently.
 */
return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('transaction_histories')) {
            return;
        }

        if (!Schema::hasColumn('transaction_histories', 'type')) {
            Schema::table('transaction_histories', function (Blueprint $table) {
                $table->string('type')->default('payment')->after('status');
            });
        }

        if (!Schema::hasColumn('transaction_histories', 'credits')) {
            Schema::table('transaction_histories', function (Blueprint $table) {
                $table->unsignedInteger('credits')->default(0)->after('type');
            });
        }
    }

    public function down()
    {
        // Columns are owned by the original 2026_04_02 migrations.
    }
};
