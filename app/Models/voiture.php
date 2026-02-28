<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Reservation;

class voiture extends Model
{
    protected $fillable = [
        'matricule',
        'marque',
        'modele',
        'user_id'
    ];


    public function user()
    {
        return $this->hasMany(User::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);

    }
}