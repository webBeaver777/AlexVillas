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
        Schema::create('block_sixth_sections', function (Blueprint $table) {
            $table->id();
            $table->string('label_text')->nullable();
            $table->text('text_up')->nullable();
            $table->text('text_down')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('block_sixth_sections');
    }
};
