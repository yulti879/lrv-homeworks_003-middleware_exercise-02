<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Защита авторизацией
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Метод для отображения информации о пользователе
    public function index()
    {
        $user = Auth::user(); // Получаем текущего авторизованного пользователя

        return view('dashboard', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }
}