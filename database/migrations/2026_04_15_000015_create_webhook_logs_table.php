<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->nullable()->constrained('businesses')->nullOnDelete();
            $table->string('source', 100);
            $table->string('event_type', 100);
            $table->string('external_reference', 255)->nullable();
            $table->integer('http_status')->nullable();
            $table->jsonb('headers')->default(DB::raw("'{}'::jsonb"));
            $table->jsonb('payload')->default(DB::raw("'{}'::jsonb"));
            $table->jsonb('response')->default(DB::raw("'{}'::jsonb"));
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index(['source', 'event_type', 'created_at']);
            $table->index(['external_reference']);
            $table->index(['business_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_logs');
    }
};
