<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certificate extends Model
{
    use SoftDeletes;

 protected $fillable = [
    'certificate_number',
    'test_request_id',
    'user_id',
    'engineer_id',
    'admin_id',
    'status',           // draft, issued, revoked
    'issued_at',
    'expires_at',
    'pdf_path',
    'remarks',
    'metadata',         // JSON - test results, parameters etc.
    'is_sent_to_user',  // <-- Yeh naya column yahan add kar dein
];


    protected $casts = [
        'issued_at'  => 'datetime',
        'expires_at' => 'datetime',
        'metadata'   => 'array',
    ];

    // ─── Relationships ─────────────────────────────────────────────────────────

    public function testRequest()
    {
        return $this->belongsTo(TestRequest::class, 'test_request_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function engineer()
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    // ─── Scopes ────────────────────────────────────────────────────────────────

    public function scopeIssued($query)
    {
        return $query->where('status', 'issued');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeRevoked($query)
    {
        return $query->where('status', 'revoked');
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    public static function generateCertNumber(): string
    {
        $year   = now()->format('Y');
        $month  = now()->format('m');
        $last   = static::whereYear('created_at', $year)->count() + 1;

        return "COA-{$year}{$month}-" . str_pad($last, 4, '0', STR_PAD_LEFT);
    }

    public function isRevoked(): bool
    {
        return $this->status === 'revoked';
    }

    public function isIssued(): bool
    {
        return $this->status === 'issued';
    }
}