<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complex_contents', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('text')->nullable();
            $table->unsignedBigInteger('complex_id');
            $table->timestamps();

            $table->foreign('complex_id')->references('id')->on('complexes')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complex_contents');
    }
};
