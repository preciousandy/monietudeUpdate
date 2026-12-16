<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('merchant_api_keys') && !Schema::hasColumn('merchant_api_keys', 'token_encrypted')) {
            Schema::table('merchant_api_keys', function (Blueprint $table) {
                $table->text('token_encrypted')->nullable()->after('token_hash');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('merchant_api_keys') && Schema::hasColumn('merchant_api_keys', 'token_encrypted')) {
            Schema::table('merchant_api_keys', function (Blueprint $table) {
                $table->dropColumn('token_encrypted');
            });
        }
    }
};

