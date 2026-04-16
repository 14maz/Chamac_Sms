<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('slug', 150);
            $table->foreignId('sender_id_id')->nullable()->constrained('sender_ids')->nullOnDelete();
            $table->text('body');
            $table->jsonb('variables')->default(DB::raw("'{}'::jsonb"));
            $table->string('status', 20)->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['business_id', 'slug']);
            $table->index(['business_id', 'status']);
            $table->index(['business_id', 'created_by']);
        });

        DB::statement("ALTER TABLE message_templates ADD CONSTRAINT message_templates_status_valid CHECK (status IN ('draft', 'active', 'archived'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('message_templates');
    }
};
