<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;

class MerchantApiKey extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'last_used_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Safely ensure the token_encrypted column exists on merchant_api_keys.
     */
    public static function ensureTokenColumn(): void
    {
        try {
            if (Schema::hasTable('merchant_api_keys') && !Schema::hasColumn('merchant_api_keys', 'token_encrypted')) {
                Schema::table('merchant_api_keys', function (Blueprint $table) {
                    $table->text('token_encrypted')->nullable()->after('token_hash');
                });
            }
        } catch (\Throwable $e) {
            logger('Could not auto-add token_encrypted to merchant_api_keys: ' . $e->getMessage());
        }
    }

    /**
     * Decrypt and return the full API key for admin visibility, if stored.
     */
    public function getPlainTokenAttribute(): ?string
    {
        if (empty($this->token_encrypted)) {
            return null;
        }

        try {
            return Crypt::decryptString($this->token_encrypted);
        } catch (\Throwable $e) {
            return null;
        }
    }
}

