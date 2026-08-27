<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Listing;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::all();
        return view('cities.index', compact('cities'));
    }

    public function show($id)
    {
        $city = City::findOrFail($id);
        $listings = $city->listings;

        return view('cities.show', compact('city','listings'));
    }
}
