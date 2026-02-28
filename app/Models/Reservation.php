<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Services;    
use App\Models\Voiture;

class Reservation extends Model
{
    protected $fillable = [
        'date_reservation',
        'heure_reservation',
        'jour_reservation',
        'matricule',
        'statut',
        'service_id',
        'user_id',
        'voiture_id',
        
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function voiture()
    {
        return $this->belongsTo(Voiture::class);
    }

    public function service()
    {
        return $this->belongsTo(Services::class);
    }

    public function facture()
    {
        return $this->hasOne(Facture::class);
    }

}
