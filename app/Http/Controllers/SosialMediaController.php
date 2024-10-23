<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\SosialMedia;


class SosialMediaController extends Controller{
    public function index(){
        return view('frontend.pages.Sosmed.socialmedia');
    }
}

