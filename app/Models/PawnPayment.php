<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PawnPayment extends Model
{
    protected $fillable = ['pawn_id', 'amount', 'payment_date', 'month_number', 'payment_type', 'notes'];

    protected $casts = [
        'payment_date' => 'date',
    ];

    public function pawn()
    {
        return $this->belongsTo(Pawn::class);
    }
}
