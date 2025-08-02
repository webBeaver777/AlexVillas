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
        Schema::create('main_head_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('adv_item_1');
            $table->string('adv_item_2');
            $table->string('adv_item_3');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('main_head_sections');
    }
};
