<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     * Fix the transfer_reason column to accept all valid TransferReason enum values
     */
    public function up(): void
    {
        // For SQLite, we need to recreate the table since ALTER COLUMN is limited
        // First check if we're using SQLite
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            // SQLite doesn't support ALTER COLUMN well, so we recreate
            Schema::table('account_transfers', function (Blueprint $table) {
                $table->string('transfer_reason_new')->nullable()->after('to_mother_id');
            });

            // Copy data
            DB::statement('UPDATE account_transfers SET transfer_reason_new = transfer_reason');

            // SQLite workaround: create temp table, drop old, rename
            DB::statement('CREATE TABLE account_transfers_temp AS SELECT id, account_id, from_mother_id, to_mother_id, transfer_reason_new as transfer_reason, transferred_at, transferred_by, notes, created_at FROM account_transfers');

            Schema::dropIfExists('account_transfers');

            Schema::create('account_transfers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();
                $table->foreignId('from_mother_id')->nullable()->constrained('mother_accounts')->nullOnDelete();
                $table->foreignId('to_mother_id')->constrained('mother_accounts')->cascadeOnDelete();
                $table->string('transfer_reason'); // Changed from enum to string
                $table->timestamp('transferred_at');
                $table->foreignId('transferred_by')->constrained('admins')->cascadeOnDelete();
                $table->text('notes')->nullable();
                $table->timestamp('created_at')->nullable();

                $table->index('account_id');
                $table->index('transferred_at');
            });

            // Restore data
            DB::statement('INSERT INTO account_transfers SELECT * FROM account_transfers_temp');
            DB::statement('DROP TABLE account_transfers_temp');
        } else {
            // MySQL/PostgreSQL - can use MODIFY COLUMN
            Schema::table('account_transfers', function (Blueprint $table) {
                $table->string('transfer_reason')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No easy reversal - would need to recreate with original enum
    }
};
