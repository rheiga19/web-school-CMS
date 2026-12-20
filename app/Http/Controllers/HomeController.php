<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;

class HomeController extends Controller
{
    public function index()
    {
        $extracurriculars = Extracurricular::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('frontend.home', compact('extracurriculars'));
    }
}
