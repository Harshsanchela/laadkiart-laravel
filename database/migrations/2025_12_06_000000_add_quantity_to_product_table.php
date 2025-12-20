<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('product') && !Schema::hasColumn('product', 'quantity')) {
            Schema::table('product', function (Blueprint $table) {
                $table->integer('quantity')->default(0)->after('price');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('product') && Schema::hasColumn('product', 'quantity')) {
            Schema::table('product', function (Blueprint $table) {
                $table->dropColumn('quantity');
            });
        }
    }
};
