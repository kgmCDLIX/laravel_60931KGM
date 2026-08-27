<?php

namespace App\Http\Controllers;

use App\Models\Listing;

class ListingController extends Controller
{
    public function show($id)
    {
        $listing = Listing::findOrFail($id);
        $users = $listing->favoritedBy;

        return view('listings.show', compact('listing', 'users'));
    }
}