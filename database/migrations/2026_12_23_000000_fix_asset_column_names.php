<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->renameColumn('purchace_price', 'purchase_price');
        });

        if (Schema::hasColumn('assets', 'procurment_year')) {
            Schema::table('assets', function (Blueprint $table) {
                $table->dropColumn('procurment_year');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('assets', 'purchase_price')) {
            Schema::table('assets', function (Blueprint $table) {
                $table->renameColumn('purchase_price', 'purchace_price');
            });
        }

        if (! Schema::hasColumn('assets', 'procurment_year')) {
            Schema::table('assets', function (Blueprint $table) {
                $table->year('procurment_year')->nullable();
            });
        }
    }
};
