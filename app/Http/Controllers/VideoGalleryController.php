<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VideoGallery;

class VideoGalleryController extends Controller{
    public function index(){
        return view('frontend.pages.Videogallery.videogallery');
    }
}