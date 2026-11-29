<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('merchant_kybs')) {
            Schema::table('merchant_kybs', function (Blueprint $table) {
                if (!Schema::hasColumn('merchant_kybs', 'admin_comment')) {
                    $table->text('admin_comment')->nullable()->after('submitted_at');
                }
                if (!Schema::hasColumn('merchant_kybs', 'reviewed_at')) {
                    $table->timestamp('reviewed_at')->nullable()->after('admin_comment');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('merchant_kybs')) {
            Schema::table('merchant_kybs', function (Blueprint $table) {
                $cols = [];
                if (Schema::hasColumn('merchant_kybs', 'admin_comment')) {
                    $cols[] = 'admin_comment';
                }
                if (Schema::hasColumn('merchant_kybs', 'reviewed_at')) {
                    $cols[] = 'reviewed_at';
                }
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};

