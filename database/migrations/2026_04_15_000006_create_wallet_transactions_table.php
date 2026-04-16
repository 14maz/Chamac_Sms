<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('wallet_id')->constrained('wallets')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 30);
            $table->string('direction', 10);
            $table->decimal('amount', 18, 2);
            $table->decimal('balance_before', 18, 2);
            $table->decimal('balance_after', 18, 2);
            $table->string('reference_type', 100)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('description')->nullable();
            $table->jsonb('metadata')->default(DB::raw("'{}'::jsonb"));
            $table->timestamps();

            $table->index(['business_id', 'wallet_id', 'created_at']);
            $table->index(['business_id', 'reference_type', 'reference_id']);
            $table->index(['business_id', 'type', 'direction']);
        });

        DB::statement("ALTER TABLE wallet_transactions ADD CONSTRAINT wallet_transactions_amount_positive CHECK (amount > 0)");
        DB::statement("ALTER TABLE wallet_transactions ADD CONSTRAINT wallet_transactions_direction_valid CHECK (direction IN ('credit', 'debit'))");
        DB::statement("ALTER TABLE wallet_transactions ADD CONSTRAINT wallet_transactions_balance_after_valid CHECK (balance_after >= 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
