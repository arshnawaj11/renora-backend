<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSizeGuideGroupIdToProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('products', function (Blueprint $table) {
        $table->foreignId('size_guide_group_id')
            ->nullable()
            ->constrained('size_guide_groups')
            ->nullOnDelete();
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
   public function down()
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropForeign(['size_guide_group_id']);
        $table->dropColumn('size_guide_group_id');
    });
}
}
