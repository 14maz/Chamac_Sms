<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 18, 2)->default(0);
            $table->unsignedBigInteger('sms_credits')->default(0);
            $table->string('billing_interval', 20);
            $table->unsignedInteger('billing_interval_count')->default(1);
            $table->boolean('is_active')->default(true);
            $table->jsonb('features')->default(DB::raw("'{}'::jsonb"));
            $table->timestamps();

            $table->index(['is_active', 'billing_interval']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
