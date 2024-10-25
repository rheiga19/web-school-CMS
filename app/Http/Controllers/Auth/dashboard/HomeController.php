<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'totalAdmin' => User::count(),
            'totalNews' => 0, // You can add other counts as needed
            'totalEvents' => 0,
            'totalStats' => 0
        ];

        return view('backend.layouts.home', $data);
    }
}
