<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('businesses')) {
            Schema::table('businesses', function (Blueprint $table) {
                if (!Schema::hasColumn('businesses', 'slug')) {
                    $table->string('slug')->nullable()->after('name');
                }
                $table->unique('slug');
            });
        }

        foreach (['users', 'sender_ids', 'contacts', 'contact_groups', 'campaigns', 'campaign_recipients', 'wallets', 'wallet_transactions', 'delivery_logs', 'payment_requests', 'subscriptions'] as $tableName) {
            if (!Schema::hasTable($tableName) || !Schema::hasColumn($tableName, 'business_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!$this->hasIndex($tableName, ['business_id'])) {
                    $table->index('business_id');
                }
            });
        }

        if (Schema::hasTable('contacts') && Schema::hasColumn('contacts', 'business_id') && Schema::hasColumn('contacts', 'phone')) {
            Schema::table('contacts', function (Blueprint $table) {
                $table->unique(['business_id', 'phone']);
            });
        }

        if (Schema::hasTable('contact_groups') && Schema::hasColumn('contact_groups', 'business_id') && Schema::hasColumn('contact_groups', 'name')) {
            Schema::table('contact_groups', function (Blueprint $table) {
                $table->unique(['business_id', 'name']);
            });
        }

        if (Schema::hasTable('sender_ids') && Schema::hasColumn('sender_ids', 'business_id') && Schema::hasColumn('sender_ids', 'sender_id')) {
            Schema::table('sender_ids', function (Blueprint $table) {
                $table->unique(['business_id', 'sender_id']);
            });
        }
    }

    public function down(): void
    {
    }

    private function hasIndex(string $tableName, array $columns): bool
    {
        $schema = Schema::getConnection()->getDoctrineSchemaManager();
        $table = $schema->listTableDetails($tableName);

        foreach ($table->getIndexes() as $index) {
            if ($index->getColumns() === $columns) {
                return true;
            }
        }

        return false;
    }
};