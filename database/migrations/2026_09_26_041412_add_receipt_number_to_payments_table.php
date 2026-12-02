<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('payments', 'receipt_number')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('receipt_number')
                    ->nullable()
                    ->unique()
                    ->after('transaction_reference');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('payments', 'receipt_number')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropUnique([
                    'receipt_number',
                ]);

                $table->dropColumn('receipt_number');
            });
        }
    }
};