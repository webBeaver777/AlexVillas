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
        Schema::create('constructions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 50);
            $table->string('unit_price', 50)->nullable();
            $table->string('space', 50)->nullable();
            $table->string('land_lease_term', 50)->nullable();
            $table->string('monthly_roi', 50)->nullable();
            $table->string('average_monthly_income', 50)->nullable();
            $table->string('average_annual_income', 50)->nullable();

            $table->unsignedBigInteger('complex_id');
            $table->timestamps();

            // Создаем внешний ключ
            $table->foreign('complex_id')->references('id')->on('complexes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('constructions');
    }
};
