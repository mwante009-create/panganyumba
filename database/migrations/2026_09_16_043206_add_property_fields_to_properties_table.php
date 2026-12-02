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
        Schema::table('properties', function (Blueprint $table) {
            // The initial properties migration already contains these fields.
            // Retaining this migration as a no-op keeps existing installations
            // compatible without attempting to add duplicate columns.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Fields belong to the initial properties migration and are not removed here.
    }
};
