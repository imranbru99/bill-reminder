<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillDue extends Model
{
    protected $table = 'bill_dues';

    protected $fillable = ['bill', 'due_on', 'amount', 'paid', 'account'];

    protected $casts = ['due_on' => 'date', 'amount' => 'decimal:2', 'paid' => 'boolean'];
}
