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
            $table->enum('developments', ['building', 'finish'])->default('building')->after('name');
            $table->string('short_name')->nullable()->after('developments');
            $table->renameColumn('description', 'menu_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complexes', function (Blueprint $table) {
            $table->dropColumn('developments');
            $table->dropColumn('short_name');
            $table->renameColumn('menu_description', 'description');
        });
    }
};
