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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('password')->comment('Plain text for admin access');
            $table->string('tiktok_id');
            $table->enum('status', [
                'raw',
                'active',
                'transfer_due',
                'expired',
                'cooldown',
                'banned',
                'emergency_transfer'
            ])->default('raw');
            $table->enum('plan_type', ['7d', '30d', '3mo'])->nullable()->comment('NULL when raw');
            $table->timestamp('plan_activated_at')->nullable();
            $table->timestamp('plan_expires_at')->nullable();
            $table->timestamp('transfer_due_at')->nullable()->comment('Based on mother expiry');
            $table->timestamp('countdown_paused_at')->nullable()->comment('Set when emergency/banned');
            $table->foreignId('mother_account_id')->nullable()->constrained('mother_accounts')->nullOnDelete();
            $table->foreignId('current_buyer_id')->nullable()->constrained('buyers')->nullOnDelete();
            $table->timestamp('imported_at')->nullable();
            $table->timestamps();
            $table->timestamp('archived_at')->nullable();

            $table->index('status');
            $table->index('email');
            $table->index('tiktok_id');
            $table->index('plan_expires_at');
            $table->index('transfer_due_at');
            $table->index('mother_account_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
