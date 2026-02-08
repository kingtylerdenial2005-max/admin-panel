<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use Illuminate\Http\Request;

class RideController extends Controller
{
    public function index()
    {
        $rides = Ride::where('is_active', true)->get();
        return view('rides.index', compact('rides'));
    }
}
