<?php

namespace App\Http\Controllers;
use App\Models\Listing;
use Illuminate\Http\Request;

class ListingControllerApi extends Controller
{
    public function index()
    {
        return response(Listing::all());
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        return response(Listing::find($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
