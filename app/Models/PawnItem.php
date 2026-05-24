<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PawnItem extends Model
{
    protected $fillable = ['pawn_id', 'product_name', 'quantity', 'weight', 'rate', 'total', 'status', 'redeemed_at'];

    public function pawn()
    {
        return $this->belongsTo(Pawn::class);
    }
}
