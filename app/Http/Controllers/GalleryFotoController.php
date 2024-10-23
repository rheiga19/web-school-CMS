<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GalleryFoto;

class GalleryFotoController extends Controller{
    public function index(){
        return view('frontend.pages.GalleryFoto.galleryfoto'); 
    }
}