<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('gateway_transactions', function (Blueprint $table) {
            $table->string('charge_mode')->default('merchant')->after('method');
            $table->unsignedBigInteger('charge_fee')->default(0)->after('charge_mode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gateway_transactions', function (Blueprint $table) {
            $table->dropColumn(['charge_mode', 'charge_fee']);
        });
    }
};
