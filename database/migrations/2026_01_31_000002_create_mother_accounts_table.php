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
        Schema::create('mother_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('status', ['active', 'expiring', 'expired', 'archived', 'banned'])->default('active');
            $table->timestamps();
            $table->timestamp('expires_at')->nullable()->comment('Exactly 7 days from creation');
            $table->timestamp('banned_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->text('ban_reason')->nullable();
            $table->text('notes')->nullable();

            $table->index('status');
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mother_accounts');
    }
};
