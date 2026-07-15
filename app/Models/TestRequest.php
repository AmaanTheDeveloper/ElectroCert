<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TestRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'assigned_engineer_id',
        'admin_id',
        'status',
        'priority',
        'engineer_result_status',
        'engineer_results',
        'test_parameters',
        'product_name',
        'product_details',
        'test_name',
        'sample_id',
        'approved_at',
    ];

    protected $casts = [
        'engineer_results' => 'array',
        'test_parameters' => 'array',
        'approved_at' => 'datetime',
    ];

    public function getTestNameOrProductAttribute(): string
    {
        return $this->test_name
            ?: $this->product_name
            ?: $this->product?->name
            ?: "Test Request #{$this->id}";
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(product::class, 'product_id');
    }

    public function assignedEngineer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_engineer_id');
    }

    /**
     * =========================================================================
     * 🛠️ SYSTEM INTEGRITY FIX: RelationNotFoundException ALIAS
     * =========================================================================
     * System controllers ya event listeners data load karte waqt 'engineer' load 
     * karne ki koshish kar rahe hain. Yeh function query builder ko direct 
     * 'assigned_engineer_id' mapping par channelize karke crash clear karega.
     */
    public function engineer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_engineer_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function assignment(): HasOne
    {
        return $this->hasOne(TestAssignment::class);
    }

    public function report(): HasOne
    {
        return $this->hasOne(TestReport::class);
    }
}
