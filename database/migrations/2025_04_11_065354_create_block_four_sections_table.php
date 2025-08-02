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
        Schema::create('block_four_sections', function (Blueprint $table) {
            $table->id();
            $table->string('complex_name')->nullable();
            $table->string('yellow_digit')->nullable();
            $table->string('text_up')->nullable();
            $table->string('text_down')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('block_four_sections');
    }
};
