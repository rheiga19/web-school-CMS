<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;

class GalleryFotoController extends Controller{
    public function index(){
        $gallery = Gallery::where('is_active', true)
        ->orderBy('order','asc')
        ->get();
        return view('frontend.pages.GalleryFoto.galleryfoto',['gallery'=>$gallery]); 
    }

    public function prestasi()
{
    $gallery = Gallery::where('is_active', true)
        ->where('category', 'prestasi')
        ->orderBy('order', 'asc')
        ->get();
        
    return view('frontend.partials.prestasi', ['gallery' => $gallery]);
}

}