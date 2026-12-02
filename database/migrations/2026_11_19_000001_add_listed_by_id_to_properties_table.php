<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('properties', 'listed_by_id')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->foreignId('listed_by_id')
                    ->nullable()
                    ->after('owner_id')
                    ->constrained('users')
                    ->nullOnDelete();

                $table->index('listed_by_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('properties', 'listed_by_id')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->dropForeign(['listed_by_id']);
                $table->dropIndex(['listed_by_id']);
                $table->dropColumn('listed_by_id');
            });
        }
    }
};
