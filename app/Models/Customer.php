<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'address', 'kyc_type', 'kyc_no'];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function pawns()
    {
        return $this->hasMany(Pawn::class);
    }

    public function pawnPayments()
    {
        return $this->hasManyThrough(PawnPayment::class, Pawn::class);
    }
}
