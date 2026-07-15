<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class TestReport extends Model
{
    protected $fillable = [
        'test_request_id',
        'engineer_id',
        'report_data',
        'observations',
        'result_status',
        'status',
        'admin_comment', // Added to support admin rejection notes
        'submitted_at',
    ];

    protected $casts = [
        'report_data' => 'array',
        'submitted_at' => 'datetime',
    ];

    /**
     * Test Request Association Relation
     */
    public function testRequest(): BelongsTo
    {
        return $this->belongsTo(TestRequest::class, 'test_request_id');
    }

    /**
     * Engineer Account Relation
     */
    public function engineer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    /**
     * 🎯 MISSING RELATIONSHIP FIXED: testAssignment
     * Connects TestReport to TestAssignment through the TestRequest model safely
     */
    public function testAssignment(): HasOneThrough
    {
        return $this->hasOneThrough(
            TestAssignment::class, // Target model humein jo chahiye
            TestRequest::class,    // Intermediate/Center model jis se guzarna hai
            'id',                  // Foreign key on TestRequest table (Intermediate local key)
            'test_request_id',     // Foreign key on TestAssignment table (Target local key)
            'test_request_id',     // Local key on TestReport table
            'id'                   // Local key on TestRequest table
        );
    }

    /**
     * Test Results Breakdown Relation
     */
    public function testResults(): HasMany
    {
        return $this->hasMany(TestResult::class);
    }

    /**
     * Document Attachments File Logs
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }
}