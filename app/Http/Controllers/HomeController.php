<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Owner;
use App\Models\Pet;
use App\Models\Services;

class HomeController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalOwners   = Owner::count();
        $totalPets     = Pet::count();
        $totalServices = Services::count();

        $latestPets = Pet::with('owner')->latest()->take(5)->get();

        return view('home', compact(
            'totalOwners', 'totalPets', 'totalServices', 'latestPets'
        ));
    }
}
