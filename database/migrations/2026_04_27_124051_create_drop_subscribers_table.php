<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drop_subscribers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('drop_id')
                ->nullable()
                ->constrained('drops')
                ->nullOnDelete();

            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();

            $table->timestamps();

            $table->unique(['drop_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drop_subscribers');
    }
};