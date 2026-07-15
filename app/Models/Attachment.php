<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attachment extends Model
{
    protected $fillable = [
        'test_report_id',
        'file_path',
        'type',
        'original_name',
        'mime_type',
        'size',
    ];

    public function testReport(): BelongsTo
    {
        return $this->belongsTo(TestReport::class);
    }
}
