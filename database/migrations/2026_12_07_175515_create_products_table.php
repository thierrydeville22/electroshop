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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('product_id')->unique()->index();
            $table->uuid('product_uuid')->unique()->index();
            $table->bigInteger('category_id')->index();
            $table->foreign('category_id')->references('category_id')->on('categories')->onDelete('cascade');
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->string('product_image')->nullable();
            $table->float('product_price')->nullable();
            $table->string('product_discount')->nullable();
            $table->string('product_slug')->nullable();
            $table->string('product_brand')->nullable();
            $table->integer('product_quantity')->nullable();
            $table->mediumText('product_description')->nullable();
            $table->mediumText('product_short_description')->nullable();
            $table->mediumText('product_long_description')->nullable();
            $table->mediumText('product_tags')->nullable();
            $table->string('product_condition',20)->default('used')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
