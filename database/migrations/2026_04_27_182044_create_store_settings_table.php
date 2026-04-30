<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();

            $table->integer('shipping_fee')->default(350);
            $table->integer('free_shipping_minimum')->default(5000);

            $table->string('cart_trust_text')->nullable();
            $table->string('free_delivery_message')->nullable();

            $table->string('product_badge_1')->nullable();
            $table->string('product_badge_2')->nullable();
            $table->string('product_badge_3')->nullable();

            $table->text('size_guide_text')->nullable();
            $table->text('shipping_info_text')->nullable();
            $table->text('return_info_text')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};