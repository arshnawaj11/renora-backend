<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_settings', function (Blueprint $table) {
            $table->id();

            $table->string('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_video')->nullable();
            $table->string('hero_button_text')->nullable();
            $table->string('hero_button_link')->nullable();

            $table->string('drop_label')->nullable();
            $table->string('drop_title')->nullable();
            $table->text('drop_subtitle')->nullable();
            $table->string('drop_video')->nullable();

            $table->string('genesis_title')->nullable();
            $table->text('genesis_subtitle')->nullable();

            $table->string('manifesto_title')->nullable();
            $table->text('manifesto_description')->nullable();
            $table->string('manifesto_image')->nullable();

            $table->string('reviews_title')->nullable();
            $table->text('reviews_subtitle')->nullable();

            $table->string('bestsellers_title')->nullable();
            $table->text('bestsellers_subtitle')->nullable();
            $table->string('bestsellers_background_video')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_settings');
    }
};