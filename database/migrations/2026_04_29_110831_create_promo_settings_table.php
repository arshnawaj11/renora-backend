<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promo_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('popup_enabled')->default(false);
            $table->string('popup_title')->nullable();
            $table->text('popup_message')->nullable();
            $table->string('coupon_code')->nullable();
            $table->boolean('checkout_hint_enabled')->default(false);
            $table->string('checkout_hint_text')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_settings');
    }
};