<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListingController extends Controller
{
    public function show($id)
    {
        $listing = Listing::findOrFail($id);
        $users = $listing->favoritedBy;

        return view('listings.show', compact('listing', 'users'));
    }

    public function index(){
        $listings = Listing::all();
        return view('listings.index', compact('listings'));
    }

    public function create(){
        return view('listings.create', [
            'categories' => Category::all(),
            // 'user' => Auth::user(), пока нет авторизации
            'users' => User::all(), // временная реализация
            'cities' => City::all()
        ]);
    }

    public function store(Request $request){

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'price' => 'required|numeric|min:0',
            'user_id' => 'required|integer|exists:users,id',
            'category_id' => 'required|integer|exists:categories,id',
            'city_id' => 'required|integer|exists:cities,id',
            'description' => 'nullable|string|max:1023',
            'size' => 'required|string|max:20',
            'gender' => 'required|string|in:Мужской,Женский,Унисекс,Не указан',
            'condition' => 'required|string|in:Новое,Отличное,Хорошее,Удовлетворительное',
            'status' => 'required|string|in:Активно,Завершено,Скрыто',
            'offer_type' => 'required|string|in:sell,free,change'
        ]);

        Listing::create($validated);
    }

    public function edit($id)
    {
        $listing = Listing::findOrFail($id);

        return view('listings.edit', [
            'listing' => $listing,
            'categories' => Category::all(),
            'users' => User::all(),
            'cities' => City::all()
        ]);
    }

    public function update(Request $request, $id){
        $listing = Listing::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'price' => 'required|numeric|min:0',
            'user_id' => 'required|integer|exists:users,id',
            'category_id' => 'required|integer|exists:categories,id',
            'city_id' => 'required|integer|exists:cities,id',
            'description' => 'nullable|string|max:1023',
            'size' => 'required|string|max:20',
            'gender' => 'required|string|in:Мужской,Женский,Унисекс,Не указан',
            'condition' => 'required|string|in:Новое,Отличное,Хорошее,Удовлетворительное',
            'status' => 'required|string|in:Активно,Завершено,Скрыто',
            'offer_type' => 'required|string|in:sell,free,change'
        ]);

        $listing->update($validated);

        return redirect('/listings');
    }

    public function destroy($id){
        $listing = Listing::findOrFail($id);

        $listing->delete();

        return redirect('/listings');
    }
}