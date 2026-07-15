<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

  class Ticket extends Model
{
    protected $fillable = ['user_id', 'payment_id', 'plan_id', 'ticket_code', 'status'];
}
