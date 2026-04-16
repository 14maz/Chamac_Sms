<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->char('currency', 3)->default('USD');
            $table->decimal('balance', 18, 2)->default(0);
            $table->decimal('reserved_balance', 18, 2)->default(0);
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table->unique(['business_id', 'currency']);
            $table->index(['business_id', 'status']);
        });

        DB::statement("ALTER TABLE wallets ADD CONSTRAINT wallets_balance_nonnegative CHECK (balance >= 0)");
        DB::statement("ALTER TABLE wallets ADD CONSTRAINT wallets_reserved_balance_nonnegative CHECK (reserved_balance >= 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
