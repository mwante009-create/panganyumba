<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leases', function (Blueprint $table) {
            $table->id();

            $table->string('lease_number')->unique();

            $table->string('application_id')->unique();

            $table->string('property_id');

            $table->foreignId('tenant_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('start_date');

            $table->date('end_date');

            $table->decimal('monthly_rent', 15, 2);

            $table->decimal('security_deposit', 15, 2)
                ->default(0);

            $table->text('terms')
                ->nullable();

            $table->enum('status', [
                'active',
                'expired',
                'terminated',
            ])->default('active');

            $table->timestamp('terminated_at')
                ->nullable();

            $table->text('termination_reason')
                ->nullable();

            $table->timestamps();

            $table->index('property_id');
            $table->index('tenant_id');
            $table->index('status');
            $table->index('start_date');
            $table->index('end_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leases');
    }
};