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
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->enum('type', [
                'transfer_due',
                'mother_expiring',
                'plan_expiring',
                'emergency_transfer',
                'account_expired'
            ]);
            $table->enum('priority', ['critical', 'high', 'medium', 'low'])->default('medium');
            $table->string('alertable_type')->comment('Polymorphic: Account or MotherAccount');
            $table->unsignedBigInteger('alertable_id');
            $table->text('message');
            $table->boolean('is_resolved')->default(false);
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->boolean('escalated')->default(false);
            $table->timestamp('escalated_at')->nullable();
            $table->timestamps();

            $table->index('type');
            $table->index('priority');
            $table->index('is_resolved');
            $table->index(['alertable_type', 'alertable_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
