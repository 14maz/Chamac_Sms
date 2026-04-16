<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sender_ids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->string('sender_id', 50);
            $table->string('country_code', 2)->nullable();
            $table->string('type', 20);
            $table->string('status', 20)->default('pending');
            $table->boolean('is_default')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->unique(['business_id', 'sender_id']);
            $table->index(['business_id', 'status']);
            $table->index(['business_id', 'is_default']);
        });

        DB::statement("ALTER TABLE sender_ids ADD CONSTRAINT sender_ids_status_valid CHECK (status IN ('pending', 'approved', 'rejected', 'suspended'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('sender_ids');
    }
};
