<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class facture extends Model
{
    protected $fillable = [
        'date',
        'montant',
        'reservation_id'
    ];
}
