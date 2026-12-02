<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite' && ! $this->hasForeignKey('sessions', ['user_id'], 'users')) {
            Schema::table('sessions', function (Blueprint $table) {
                $table->foreign('user_id', 'sessions_user_id_foreign')
                    ->references('id')
                    ->on('users')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();
            });
        }

        if (! $this->hasIndex('users', ['phone'], true)) {
            $hasDuplicatePhones = DB::table('users')
                ->whereNotNull('phone')
                ->select('phone')
                ->groupBy('phone')
                ->havingRaw('COUNT(*) > ?', [1])
                ->limit(1)
                ->exists();

            if (! $hasDuplicatePhones) {
                Schema::table('users', function (Blueprint $table) {
                    $table->unique('phone', 'users_phone_unique');
                });
            }
        }

        if (Schema::hasTable('password_reset_tokens')
            && ! $this->hasIndex('password_reset_tokens', ['created_at'], false, 'password_reset_tokens_created_at_index')) {
            Schema::table('password_reset_tokens', function (Blueprint $table) {
                $table->index('created_at', 'password_reset_tokens_created_at_index');
            });
        }
    }

    public function down(): void
    {
        $sessionForeignKey = $this->foreignKey('sessions', ['user_id'], 'users');
        if ($sessionForeignKey && $sessionForeignKey['name']) {
            Schema::table('sessions', fn (Blueprint $table) => $table->dropForeign($sessionForeignKey['name']));
        }

        if ($this->hasIndex('users', ['phone'], true, 'users_phone_unique')) {
            Schema::table('users', fn (Blueprint $table) => $table->dropUnique('users_phone_unique'));
        }

        if ($this->hasIndex('password_reset_tokens', ['created_at'], false, 'password_reset_tokens_created_at_index')) {
            Schema::table('password_reset_tokens', fn (Blueprint $table) => $table->dropIndex('password_reset_tokens_created_at_index'));
        }
    }

    private function foreignKey(string $table, array $columns, string $foreignTable): ?array
    {
        if (! Schema::hasTable($table)) {
            return null;
        }

        return collect(Schema::getForeignKeys($table))->first(
            fn (array $key) => $key['columns'] === $columns && $key['foreign_table'] === $foreignTable
        );
    }

    private function hasForeignKey(string $table, array $columns, string $foreignTable): bool
    {
        return $this->foreignKey($table, $columns, $foreignTable) !== null;
    }

    private function hasIndex(string $table, array $columns, ?bool $unique = null, ?string $name = null): bool
    {
        if (! Schema::hasTable($table)) {
            return false;
        }

        return collect(Schema::getIndexes($table))->contains(
            fn (array $index) => $index['columns'] === $columns
                && ($unique === null || $index['unique'] === $unique)
                && ($name === null || $index['name'] === $name)
        );
    }
};
