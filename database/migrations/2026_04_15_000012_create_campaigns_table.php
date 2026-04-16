<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('message_template_id')->nullable()->constrained('message_templates')->nullOnDelete();
            $table->foreignId('sender_id_id')->nullable()->constrained('sender_ids')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->text('content');
            $table->string('status', 30)->default('draft');
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedBigInteger('total_recipients')->default(0);
            $table->unsignedBigInteger('queued_recipients')->default(0);
            $table->unsignedBigInteger('sent_recipients')->default(0);
            $table->unsignedBigInteger('delivered_recipients')->default(0);
            $table->unsignedBigInteger('failed_recipients')->default(0);
            $table->decimal('cost_per_sms', 18, 6)->default(0);
            $table->decimal('estimated_cost', 18, 2)->default(0);
            $table->decimal('actual_cost', 18, 2)->default(0);
            $table->jsonb('metadata')->default(DB::raw("'{}'::jsonb"));
            $table->timestamps();
            $table->softDeletes();

            $table->index(['business_id', 'status', 'created_at']);
            $table->index(['business_id', 'scheduled_at']);
            $table->index(['business_id', 'created_by']);
        });

        DB::statement("ALTER TABLE campaigns ADD CONSTRAINT campaigns_status_valid CHECK (status IN ('draft', 'scheduled', 'queued', 'processing', 'paused', 'completed', 'cancelled', 'failed'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
