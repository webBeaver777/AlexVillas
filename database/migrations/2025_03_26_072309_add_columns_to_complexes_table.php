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
        Schema::table('complexes', function (Blueprint $table) {
            $table->string('total_object_area')->nullable();
            $table->string('total_site_area')->nullable();
            $table->string('units_available')->nullable();
            $table->string('expected_roi')->nullable();
            $table->string('price_range')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complexes', function (Blueprint $table) {
            $table->dropColumn('total_object_area');
            $table->dropColumn('total_site_area');
            $table->dropColumn('units_available');
            $table->dropColumn('expected_roi');
            $table->dropColumn('price_range');
        });
    }
};
