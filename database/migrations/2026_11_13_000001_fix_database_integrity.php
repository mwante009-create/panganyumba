<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('properties', 'size_sqm')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->unsignedInteger('size_sqm')->nullable()->comment('Floor area in square metres');
            });
        }

        if (! Schema::hasColumn('payments', 'network_provider')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('network_provider', 30)->nullable()
                    ->comment('Mobile network or payment provider');
            });
        }

        $this->repairLeasePropertyReference();

        if (Schema::hasTable('rent_invoices') && ! $this->hasIndex('rent_invoices', ['tenant_id', 'status'])) {
            Schema::table('rent_invoices', function (Blueprint $table) {
                $table->index(['tenant_id', 'status'], 'ri_tenant_status_idx');
            });
        }

        if (Schema::hasTable('payments') && ! $this->hasIndex('payments', ['status', 'payment_date'])) {
            Schema::table('payments', function (Blueprint $table) {
                $table->index(['status', 'payment_date'], 'pay_status_date_idx');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('leases') && Schema::hasColumn('leases', 'property_id')) {
            $foreignKey = $this->propertyForeignKey();
            $columnType = strtolower(Schema::getColumnType('leases', 'property_id'));
            $isStringType = in_array($columnType, ['string', 'varchar', 'character varying'], true);

            if ($foreignKey || ! $isStringType) {
                $driver = DB::getDriverName();

                Schema::table('leases', function (Blueprint $table) use ($foreignKey, $isStringType, $driver) {
                    if ($foreignKey && $foreignKey['name']) {
                        $table->dropForeign($foreignKey['name']);
                    }

                    if (! $isStringType) {
                        $column = $table->string('property_id');
                        if ($driver === 'pgsql') {
                            $column->using('property_id::text');
                        }
                        $column->change();
                    }
                });
            }
        }

        if (Schema::hasColumn('properties', 'size_sqm')) {
            Schema::table('properties', fn (Blueprint $table) => $table->dropColumn('size_sqm'));
        }

        if (Schema::hasColumn('payments', 'network_provider')) {
            Schema::table('payments', fn (Blueprint $table) => $table->dropColumn('network_provider'));
        }

        if ($this->hasIndex('rent_invoices', ['tenant_id', 'status'], 'ri_tenant_status_idx')) {
            Schema::table('rent_invoices', fn (Blueprint $table) => $table->dropIndex('ri_tenant_status_idx'));
        }

        if ($this->hasIndex('payments', ['status', 'payment_date'], 'pay_status_date_idx')) {
            Schema::table('payments', fn (Blueprint $table) => $table->dropIndex('pay_status_date_idx'));
        }
    }

    private function repairLeasePropertyReference(): void
    {
        if (! Schema::hasTable('leases') || ! Schema::hasColumn('leases', 'property_id')) {
            throw new \RuntimeException('Cannot repair leases.property_id: the leases table or property_id column is missing.');
        }

        $driver = DB::getDriverName();
        $columnType = strtolower(Schema::getColumnType('leases', 'property_id'));
        $isIntegerType = in_array($columnType, ['bigint', 'biginteger', 'integer', 'int'], true);
        $foreignKey = $this->propertyForeignKey();

        if ($isIntegerType && $foreignKey) {
            return;
        }

        $this->assertLeasePropertyIdsAreValid();

        Schema::table('leases', function (Blueprint $table) use ($driver, $isIntegerType, $foreignKey) {
            if (! $isIntegerType && $foreignKey && $foreignKey['name']) {
                $table->dropForeign($foreignKey['name']);
            }

            if (! $isIntegerType) {
                $column = $table->unsignedBigInteger('property_id');
                if ($driver === 'pgsql') {
                    $column->using('property_id::bigint');
                }
                $column->change();
            }

            if (! $foreignKey || ! $isIntegerType) {
                $table->foreign('property_id', 'leases_property_id_foreign')
                    ->references('id')
                    ->on('properties')
                    ->cascadeOnDelete();
            }
        });
    }

    private function propertyForeignKey(): ?array
    {
        if (! Schema::hasTable('leases')) {
            return null;
        }

        return collect(Schema::getForeignKeys('leases'))->first(
            fn (array $foreignKey) => in_array('property_id', $foreignKey['columns'], true)
                && $foreignKey['foreign_table'] === 'properties'
                && $foreignKey['foreign_columns'] === ['id']
        );
    }

    private function hasIndex(string $table, array $columns, ?string $name = null): bool
    {
        if (! Schema::hasTable($table)) {
            return false;
        }

        return collect(Schema::getIndexes($table))->contains(
            fn (array $index) => $index['columns'] === $columns
                && ($name === null || $index['name'] === $name)
        );
    }

    private function assertLeasePropertyIdsAreValid(): void
    {
        $values = DB::table('leases')
            ->whereNotNull('property_id')
            ->distinct()
            ->pluck('property_id');

        $ids = [];
        $invalid = [];

        foreach ($values as $value) {
            $value = trim((string) $value);
            $normalized = ltrim($value, '0');
            $normalized = $normalized === '' ? '0' : $normalized;
            $maxId = (string) PHP_INT_MAX;

            if (! preg_match('/^[0-9]+$/D', $value)
                || strlen($normalized) > strlen($maxId)
                || (strlen($normalized) === strlen($maxId) && strcmp($normalized, $maxId) > 0)) {
                $invalid[] = $value;
                continue;
            }

            $ids[] = $normalized;
        }

        if ($invalid !== []) {
            throw new \RuntimeException(
                'Cannot convert leases.property_id to an integer. Invalid or out-of-range values: '
                .implode(', ', array_slice($invalid, 0, 5))
                .'. Correct these lease records and retry the migration.'
            );
        }

        $existingIds = collect();
        foreach (array_chunk(array_values(array_unique($ids)), 500) as $chunk) {
            $existingIds = $existingIds->merge(
                DB::table('properties')->whereIn('id', $chunk)->pluck('id')->map(fn ($id) => (string) $id)
            );
        }

        $orphans = array_values(array_diff(array_unique($ids), $existingIds->all()));
        if ($orphans !== []) {
            throw new \RuntimeException(
                'Cannot add the leases.property_id foreign key. These property IDs do not exist: '
                .implode(', ', array_slice($orphans, 0, 5))
                .'. Restore the properties or correct the lease records, then retry the migration.'
            );
        }
    }
};
