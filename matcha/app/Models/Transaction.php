<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_number', 
        'user_id', 
        'total_amount', 
        'pay_amount', 
        'change_amount', 
        'status', 
        'payment_method', 
        'payment_status', 
        'payment_proof',
        'delivery_type',
        'address'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
}
