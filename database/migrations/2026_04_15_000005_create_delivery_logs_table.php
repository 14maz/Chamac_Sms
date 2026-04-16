<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_recipient_id')->nullable()->constrained('campaign_recipients')->nullOnDelete();
            $table->string('provider_message_id', 120)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('status', 30);
            $table->jsonb('status_details')->nullable();
            $table->jsonb('raw_payload')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->string('idempotency_key', 120)->unique();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['provider_message_id', 'status']);
            $table->index(['campaign_recipient_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_logs');
    }
};