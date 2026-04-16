<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('wallet_id')->nullable()->constrained('wallets')->nullOnDelete();
            $table->string('reference', 100);
            $table->string('provider', 50);
            $table->decimal('amount', 18, 2);
            $table->char('currency', 3);
            $table->string('status', 20)->default('pending');
            $table->string('external_reference', 255)->nullable();
            $table->jsonb('callback_payload')->default(DB::raw("'{}'::jsonb"));
            $table->timestamp('requested_at');
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->unique('reference');
            $table->index(['business_id', 'status', 'requested_at']);
            $table->index(['business_id', 'provider']);
            $table->index(['external_reference']);
        });

        DB::statement("ALTER TABLE payment_requests ADD CONSTRAINT payment_requests_status_valid CHECK (status IN ('pending', 'processing', 'paid', 'failed', 'expired', 'cancelled'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_requests');
    }
};
