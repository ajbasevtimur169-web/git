<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // ← Добавьте эту строку

class HomeController extends Controller
{
    public function index()
    {
        $users = User::all(); // Теперь User найден
        return view('welcome', compact('users'));
    }
}
