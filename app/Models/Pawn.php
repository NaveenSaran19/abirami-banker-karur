<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pawn extends Model
{
    protected $fillable = ['ticket_no', 'customer_id', 'pawn_date', 'total_amount', 'total_interest', 'interest_rate', 'tenure_months', 'status', 'notes', 'redeemed_at'];

    protected $casts = [
        'pawn_date' => 'datetime',
        'redeemed_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(PawnItem::class);
    }

    public function payments()
    {
        return $this->hasMany(PawnPayment::class);
    }
}
