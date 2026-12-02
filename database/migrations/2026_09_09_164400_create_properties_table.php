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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            $table->foreignId('owner_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title');

            $table->text('description')
                ->nullable();

            $table->string('location');

            $table->decimal('price', 15, 2);

            $table->string('property_type');

            $table->unsignedInteger('bedrooms')
                ->nullable();

            $table->unsignedInteger('bathrooms')
                ->nullable();

            $table->string('status')
                ->default('available');

            $table->timestamps();

            $table->index('location');
            $table->index('property_type');
            $table->index('status');
            $table->index('price');
            $table->index('bedrooms');
            $table->index('bathrooms');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};