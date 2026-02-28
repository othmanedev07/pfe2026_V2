<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Services;
use Illuminate\Http\Request;

class reservationcontroller extends Controller
{
    /* Afficher les services dispo */
    public function reserves(Request $request)
    {

        $services = Services::where("statut", "disponible")->get();
        $reservation = Reservation::find($request->id);
        return view("reservation.reserver", compact("services" , "reservation"));
    }

    /* Reserver un services */
    public function store(Request $req)
    {
        /* Valider les champs */
        $req->validate([
            "date_reservation" => "required|date",
            "heure_reservation" => "required|date_format:H:i",
            "jour_reservation" => "required|date_format:Y-m-d",
            "matricule" => "required|string|max:255",
            "service_id" => "required|exists:services,id"
        ]);

        Reservation::create([
            "date_reservation" => $req->date_reservation,
            "heure_reservation" => $req->heure_reservation,
            "jour_reservation" => $req->jour_reservation,
            "matricule" => $req->matricule,
            "statut" => "en attente",
            "service_id" => $req->service_id,
            "user_id" => auth()->id(),
        ]);

        return redirect()->route("services.service")->with("success", "Votre réservation a été effectuée avec succès !");
    }

    
}
