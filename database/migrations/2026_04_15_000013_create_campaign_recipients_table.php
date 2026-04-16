<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained('contacts')->nullOnDelete();
            $table->string('phone', 30);
            $table->string('status', 30)->default('queued');
            $table->string('provider_message_id', 255)->nullable();
            $table->unsignedInteger('segments')->default(1);
            $table->decimal('cost', 18, 6)->default(0);
            $table->timestamp('queued_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->string('error_code', 50)->nullable();
            $table->text('error_message')->nullable();
            $table->jsonb('payload')->default(DB::raw("'{}'::jsonb"));
            $table->timestamps();

            $table->unique(['campaign_id', 'phone']);
            $table->index(['business_id', 'campaign_id', 'status']);
            $table->index(['business_id', 'status', 'created_at']);
            $table->index(['provider_message_id']);
        });

        DB::statement("ALTER TABLE campaign_recipients ADD CONSTRAINT campaign_recipients_status_valid CHECK (status IN ('queued', 'sent', 'delivered', 'failed', 'pending', 'processing'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_recipients');
    }
};
