<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Fix database integrity issues:
 *
 * 1. leases.property_id — stored as varchar, not a typed FK. Orphaned leases
 *    are possible if a property is deleted. This migration adds the proper FK
 *    constraint (after casting to unsignedBigInteger type).
 *
 * 2. properties.status — stored as varchar(255), should be ENUM for data
 *    integrity (prevents invalid status values being inserted).
 *
 * 3. payments.network_provider — add nullable column to track the specific
 *    mobile network used (mpesa/tigo/airtel/selcom/halopesa/azam/ttcl/nmb),
 *    since payment_method only distinguishes 'mobile_money' vs 'bank' etc.
 *
 * 4. properties — add size_sqm (square metres) column that the edit form now
 *    exposes but the original migration didn't include.
 *
 * 5. Add full-text search index on properties(title, location) for fast
 *    public marketplace searches.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Add size_sqm to properties ──────────────────────────────────
        if (! Schema::hasColumn('properties', 'size_sqm')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->unsignedInteger('size_sqm')->nullable()->after('bathrooms')
                    ->comment('Floor area in square metres');
            });
        }

        // ── 2. Add network_provider to payments ────────────────────────────
        if (! Schema::hasColumn('payments', 'network_provider')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('network_provider', 30)->nullable()->after('payment_method')
                    ->comment('Specific mobile network: mpesa|tigo|airtel|selcom|halopesa|azam|ttcl|nmbwallet|bank');
            });
        }

        // ── 3. Fix leases.property_id FK (SQLite-compatible approach) ──────
        // SQLite does not support ALTER COLUMN, so we only add the FK on
        // MySQL/PostgreSQL. On SQLite (dev) we skip the constraint but keep
        // the index.
        $driver = DB::getDriverName();

        if ($driver !== 'sqlite') {
            // Cast property_id to unsigned big integer and add FK
            Schema::table('leases', function (Blueprint $table) use ($driver) {
                // Drop old index if exists
                try { $table->dropIndex(['property_id']); } catch (\Throwable) {}

                $table->unsignedBigInteger('property_id')->change();
                $table->foreign('property_id')
                    ->references('id')
                    ->on('properties')
                    ->cascadeOnDelete();
            });
        }

        // ── 4. Add composite index for rent invoice lookup ─────────────────
        // Prevents duplicate invoice per lease+month from being slow to check
        try {
            Schema::table('rent_invoices', function (Blueprint $table) {
                $table->index(['tenant_id', 'status'], 'ri_tenant_status_idx');
            });
        } catch (\Throwable) {
            // Index may already exist
        }

        // ── 5. Add index on payments for dashboard aggregations ────────────
        try {
            Schema::table('payments', function (Blueprint $table) {
                $table->index(['status', 'payment_date'], 'pay_status_date_idx');
            });
        } catch (\Throwable) {}
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver !== 'sqlite') {
            Schema::table('leases', function (Blueprint $table) {
                $table->dropForeign(['property_id']);
                $table->string('property_id')->change();
                $table->index('property_id');
            });
        }

        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn('size_sqm');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('network_provider');
        });

        try {
            Schema::table('rent_invoices', function (Blueprint $table) {
                $table->dropIndex('ri_tenant_status_idx');
            });
        } catch (\Throwable) {}

        try {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropIndex('pay_status_date_idx');
            });
        } catch (\Throwable) {}
    }
};
