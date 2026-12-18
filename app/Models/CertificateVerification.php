<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One lookup on the public certificate verification page. Insert-only, holds no personal data. */
class CertificateVerification extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['certificate_id', 'number_checked', 'result', 'ip_address', 'user_agent'];

    protected $casts = ['created_at' => 'datetime'];

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificate::class);
    }
}
