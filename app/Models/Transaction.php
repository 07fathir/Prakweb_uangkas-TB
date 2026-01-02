<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['member_name', 'purpose', 'treasurer_name', 'type', 'amount'];
}
