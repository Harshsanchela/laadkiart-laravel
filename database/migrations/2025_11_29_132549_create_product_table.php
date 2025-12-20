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
        if (!Schema::hasTable('product')) {
            Schema::create('product', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('category_id')->index();
                $table->unsignedBigInteger('subcategory_id')->index();
                $table->string('product_name');
                $table->decimal('price', 10, 2);
                $table->integer('quantity')->default(0);
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->timestamps();
            });

            Schema::table('product', function (Blueprint $table) {
                $table->foreign('category_id')->references('id')->on('product_category')->onDelete('cascade');
                $table->foreign('subcategory_id')->references('id')->on('product_subcategory')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
