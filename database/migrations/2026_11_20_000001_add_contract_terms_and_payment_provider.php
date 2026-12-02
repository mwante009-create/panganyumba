<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rent_invoices', function (Blueprint $table) {
            // A billing month is not unique for a multi-month tenancy invoice.
            $table->dropUnique('rent_invoice_lease_month_unique');
            $table->unsignedTinyInteger('contract_months')->nullable()->after('billing_month');
            $table->date('contract_start_date')->nullable()->after('contract_months');
            $table->index(['lease_id', 'contract_start_date', 'contract_months'], 'rent_invoice_contract_term_index');
        });

        Schema::table('payments', function (Blueprint $table) {
            if (! Schema::hasColumn('payments', 'network_provider')) {
                $table->string('network_provider', 30)->nullable()->after('payment_method');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'network_provider')) {
                $table->dropColumn('network_provider');
            }
        });

        Schema::table('rent_invoices', function (Blueprint $table) {
            $table->dropIndex('rent_invoice_contract_term_index');
            $table->dropColumn(['contract_months', 'contract_start_date']);
            $table->unique(['lease_id', 'billing_month'], 'rent_invoice_lease_month_unique');
        });
    }
};
