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
        Schema::create('auctions', function (Blueprint $table) {
            $table->id();

            $table->string('product_name');
            $table->text('product_description')->nullable();
            $table->decimal('product_price', 10, 2)->nullable();
            $table->string('product_image')->nullable();
            $table->string('product_sku')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('product_brand')->nullable();

            $table->decimal('start_price', 10, 2);
            $table->decimal('subscription_fee', 10, 2);
            $table->decimal('min_bid_value', 10, 2);
            $table->decimal('max_bid_value', 10, 2);
            $table->timestamp('start_time');
            $table->timestamp('end_time');
            $table->boolean('is_active')->default(true);

            $table->unsignedBigInteger('winner_user_id')->nullable();

            $table->unsignedBigInteger('admin_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auctions');
    }
};
