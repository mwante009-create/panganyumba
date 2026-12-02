<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lease_id')
                ->constrained('leases')
                ->cascadeOnDelete();

            $table->foreignId('tenant_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->decimal('amount', 15, 2);

            $table->enum('payment_for', [
                'rent',
                'security_deposit',
                'late_fee',
                'other',
            ])->default('rent');

            $table->enum('payment_method', [
                'cash',
                'bank',
                'mobile_money',
                'card',
                'other',
            ])->default('mobile_money');

            $table->string('transaction_reference')->nullable()->unique();

            $table->date('payment_date');

            $table->date('due_date')->nullable();

            $table->string('billing_month', 7)->nullable();

            $table->enum('status', [
                'pending',
                'paid',
                'failed',
                'reversed',
            ])->default('pending');

            $table->timestamp('paid_at')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['lease_id', 'status']);
            $table->index(['tenant_id', 'status']);
            $table->index('payment_for');
            $table->index('billing_month');
            $table->index('payment_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
