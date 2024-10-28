<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function blog()
    {
        return view('backend.Blog.blog');
    }

    public function event()
    {
        return view('backend.Event.event');
    }

    public function galleryfoto()
    {
        return view('backend.GalleryFoto.galleryfoto'); 
    }
}
