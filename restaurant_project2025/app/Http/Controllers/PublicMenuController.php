<?php

namespace App\Http\Controllers;

use App\Models\Meal;

class PublicMenuController extends Controller
{
    public function index()
    {
        $meals = Meal::all();
        return view('menu', compact('meals'));
    }
}