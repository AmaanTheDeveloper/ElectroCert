<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class payment extends Model
{
    protected $fillable = ['user_id', 'plan_id', 'transaction_id', 'amount', 'status'];

    // Yeh payment kis user ki hai
    public function user() {
        return $this->belongsTo(User::class);
    }
}
