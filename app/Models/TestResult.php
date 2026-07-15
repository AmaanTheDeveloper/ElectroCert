<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestResult extends Model
{
    protected $fillable = [
        'test_report_id',
        'parameter_name',
        'measured_value',
        'expected_value',
        'status',
    ];

    public function testReport(): BelongsTo
    {
        return $this->belongsTo(TestReport::class);
    }
}
