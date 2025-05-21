<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Services\ActivityLogService;
use App\Models\Event;

class EventController extends Controller{
    
    public function index()
    {
        $event = Event::orderBy('event_date','asc')->get();
        return view('frontend.pages.event.event', compact('event'));
    }

    public function single($id)
    {
        $item = Event::findOrFail($id);
        return view('frontend.pages.event.singleevent', compact('item'));
    }

    //Controller Event
    public function event()
    {
        $events = Event::latest()->get();
        return view('backend.Event.event', compact('events'));
    }

    public function addevent()
    {
        return view('backend.Event.addevent');
    }

    public function storeEvent(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'event_date' => 'required|date',
            'location' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:upcoming,ongoing,completed'
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/events'), $imageName);
            $validated['image'] = 'images/events/' . $imageName;
        }

        $event = Event::create($validated);
        
        // Tambahkan logging aktivitas
        ActivityLogService::log("Menambahkan event baru: {$event->name}", 'create');

        return redirect()->route('dashboard.event')->with('success', 'Event berhasil ditambahkan');
    }

    public function editEvent(Event $event)
    {
        return response()->json($event);
    }

    public function updateEvent(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'event_date' => 'required|date',
            'location' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:upcoming,ongoing,completed'
        ]);

        if ($request->hasFile('image')) {
            if ($event->image && file_exists(public_path($event->image))) {
                unlink(public_path($event->image));
            }
            
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/events'), $imageName);
            $validated['image'] = 'images/events/' . $imageName;
        }

        $event->update($validated);
        
        // Tambahkan logging aktivitas
        ActivityLogService::log("Memperbarui event: {$event->name}", 'update');

        return redirect()->route('dashboard.event')->with('success', 'Event berhasil diperbarui');
    }

    public function deleteEvent(Event $event)
    {
        $eventName = $event->name;
        
        if ($event->image && file_exists(public_path($event->image))) {
            unlink(public_path($event->image));
        }
        
        $event->delete();
        
        // Tambahkan logging aktivitas
        ActivityLogService::log("Menghapus event: {$eventName}", 'delete');

        return redirect()->route('dashboard.event')->with('success', 'Event berhasil dihapus');
    }

}