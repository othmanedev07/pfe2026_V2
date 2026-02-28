<?php

namespace App\Http\Controllers;
use App\Models\Services;


use Illuminate\Http\Request;

class Servivescontroller extends Controller
{
    public function index(){
        $services=Services::where("statut","disponible")->get();

        return view("services.service",compact("services"));
    }
}
