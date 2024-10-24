<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller{
    public function index(){
        return view('frontend.pages.event.event');
    }

    public function single(){
        return view('frontend.pages.event.singleevent');
    }
}