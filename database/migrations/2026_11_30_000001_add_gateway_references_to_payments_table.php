<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('gateway_transaction_id')->nullable()->unique()->after('transaction_reference');
            $table->string('gateway_reference')->nullable()->unique()->after('gateway_transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique(['gateway_transaction_id']);
            $table->dropUnique(['gateway_reference']);
            $table->dropColumn(['gateway_transaction_id', 'gateway_reference']);
        });
    }
};
