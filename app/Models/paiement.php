<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class paiement extends Model
{
    protected $fillable = [
        'montant',
        'methode_paiement',
        'date_paiement',
        'statut',
        'facture_id',
    ];
}
