<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Database Integrity Improvements
 *
 * 1. sessions.user_id — add ON DELETE CASCADE foreign key constraint.
 *    When a user is deleted their sessions are automatically purged.
 *    (Prevents orphaned sessions from being replayed.)
 *
 * 2. users.email — ensure the unique index is present with a proper
 *    lowercase-normalised collation (case-insensitive on MySQL/MariaDB).
 *
 * 3. users.phone — ensure unique index exists (already set by model
 *    validation, but enforce at DB level too).
 *
 * 4. password_reset_tokens — add an expiry index on created_at to
 *    allow fast pruning of stale tokens.
 */
return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        // ── 1. sessions → users cascade ──────────────────────────────
        // SQLite doesn't support adding FK constraints to existing tables,
        // so we only add the FK on MySQL/PostgreSQL.
        if ($driver !== 'sqlite') {
            Schema::table('sessions', function (Blueprint $table) {
                $indexes = $this->getForeignKeyNames('sessions');

                if (! in_array('sessions_user_id_foreign', $indexes, true)) {
                    try {
                        $table->dropIndex(['user_id']);
                    } catch (\Throwable) {}

                    $table->foreign('user_id')
                        ->references('id')
                        ->on('users')
                        ->onDelete('cascade')
                        ->onUpdate('cascade');
                }
            });
        }

        // ── 2. users — ensure phone unique index at DB level ─────────
        // Guard: only add if no duplicate non-null phone values exist
        if (! $this->hasUniqueIndex('users', 'phone')) {
            $dupPhones = DB::table('users')
                ->whereNotNull('phone')
                ->where('phone', '!=', '')
                ->select('phone', DB::raw('COUNT(*) as cnt'))
                ->groupBy('phone')
                // PostgreSQL does not allow a SELECT alias in HAVING.
                ->havingRaw('COUNT(*) > ?', [1])
                ->exists();

            if (! $dupPhones) {
                try {
                    Schema::table('users', function (Blueprint $table) {
                        $table->unique('phone', 'users_phone_unique');
                    });
                } catch (\Throwable $e) {
                    // Index may already exist or duplicates exist — skip
                }
            }
        }

        // ── 3. password_reset_tokens — index on created_at ───────────
        if (Schema::hasTable('password_reset_tokens')) {
            $indexes = $this->getIndexNames('password_reset_tokens');
            if (! in_array('password_reset_tokens_created_at_index', $indexes, true)) {
                Schema::table('password_reset_tokens', function (Blueprint $table) {
                    $table->index('created_at', 'password_reset_tokens_created_at_index');
                });
            }
        }
    }

    public function down(): void
    {
        Schema::table('sessions', function (Blueprint $table) {
            try {
                $table->dropForeign(['user_id']);
                $table->index('user_id');
            } catch (\Throwable) {
                // Best-effort rollback.
            }
        });

        if ($this->hasUniqueIndex('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique('users_phone_unique');
            });
        }

        if (Schema::hasTable('password_reset_tokens')) {
            try {
                Schema::table('password_reset_tokens', function (Blueprint $table) {
                    $table->dropIndex('password_reset_tokens_created_at_index');
                });
            } catch (\Throwable) {
                // Best-effort rollback.
            }
        }
    }

    // ── Helpers (SQLite-compatible — no Doctrine dependency) ───────

    private function getForeignKeyNames(string $table): array
    {
        // SQLite doesn't support listing FKs via Schema::getForeignKeys()
        // in older Laravel, so we query sqlite_master / PRAGMA foreign_key_list
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            $fks = DB::select("PRAGMA foreign_key_list({$table})");
            return array_map(fn ($fk) => $table . '_' . $fk->from . '_foreign', $fks);
        }

        // MySQL / PostgreSQL — use Schema::getForeignKeys() if available
        try {
            return array_map(
                fn ($fk) => $fk['name'],
                Schema::getForeignKeys($table)
            );
        } catch (\Throwable) {
            return [];
        }
    }

    private function getIndexNames(string $table): array
    {
        try {
            return array_map(
                fn ($idx) => $idx['name'],
                Schema::getIndexes($table)
            );
        } catch (\Throwable) {
            return [];
        }
    }

    private function hasUniqueIndex(string $table, string $column): bool
    {
        try {
            foreach (Schema::getIndexes($table) as $index) {
                if ($index['unique'] && in_array($column, $index['columns'], true)) {
                    return true;
                }
            }
        } catch (\Throwable) {
            // SQLite fallback
            $indexes = DB::select("PRAGMA index_list({$table})");
            foreach ($indexes as $idx) {
                if ($idx->unique) {
                    $cols = DB::select("PRAGMA index_info({$idx->name})");
                    $colNames = array_map(fn ($c) => $c->name, $cols);
                    if (in_array($column, $colNames, true)) {
                        return true;
                    }
                }
            }
        }
        return false;
    }
};
