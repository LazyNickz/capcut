<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('account_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();
            $table->foreignId('from_mother_id')->nullable()->constrained('mother_accounts')->nullOnDelete();
            $table->foreignId('to_mother_id')->constrained('mother_accounts')->cascadeOnDelete();
            $table->enum('transfer_reason', ['scheduled', 'emergency', 'replacement', 'manual']);
            $table->timestamp('transferred_at');
            $table->foreignId('transferred_by')->constrained('admins')->cascadeOnDelete();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index('account_id');
            $table->index('transferred_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_transfers');
    }
};
