<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashFlowTransaction extends Model
{
    protected $fillable = [
        'type', 'amount', 'description', 
        'transaction_date', 'payment_method', 'reference_number', 'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
    ];

}
