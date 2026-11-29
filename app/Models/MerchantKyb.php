<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MerchantKyb extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'pep_declaration' => 'boolean',
        'is_settlement_suspended' => 'boolean',
        'settlement_verified_at' => 'datetime',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Safely ensure the admin_comment and reviewed_at columns exist on merchant_kybs.
     */
    public static function ensureReviewColumns(): void
    {
        try {
            if (Schema::hasTable('merchant_kybs') && !Schema::hasColumn('merchant_kybs', 'admin_comment')) {
                Schema::table('merchant_kybs', function (Blueprint $table) {
                    $table->text('admin_comment')->nullable()->after('submitted_at');
                    $table->timestamp('reviewed_at')->nullable()->after('admin_comment');
                });
            }
        } catch (\Throwable $e) {
            logger('Could not auto-add admin_comment to merchant_kybs: ' . $e->getMessage());
        }
    }
}

