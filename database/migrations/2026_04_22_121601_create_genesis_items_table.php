<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGenesisItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('genesis_items', function (Blueprint $table) {
        $table->id();
        $table->string('title')->nullable();
        $table->string('label')->nullable();
        $table->text('description')->nullable();

        $table->string('preview_image')->nullable();
        $table->string('main_image')->nullable();
        $table->json('sub_images')->nullable();

        $table->string('feature_1')->nullable();
        $table->string('feature_2')->nullable();
        $table->string('feature_3')->nullable();

        $table->string('button_1_text')->nullable();
        $table->string('button_1_link')->nullable();
        $table->string('button_2_text')->nullable();
        $table->string('button_2_link')->nullable();

        $table->integer('sort_order')->default(0);
        $table->boolean('is_active')->default(true);

        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('genesis_items');
}
}
