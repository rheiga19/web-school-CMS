<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller{
    public function index(){
        $event = Event::orderBy('event_date','asc')->get();
        return view('frontend.pages.event.event', compact('event'));
    }

    public function single($id){
    $item = Event::findOrFail($id);
    return view('frontend.pages.event.singleevent', compact('item'));
}

}