<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Event;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $logs = ActivityLog::with('user')
                    ->orderBy('created_at', 'desc')
                    ->get();
                    
        $totalAdmin = User::count();
        $totalNews = Blog::count(); 
        $totalEvents = Event::count();
        $totalGallery = Gallery::count();
        $totalStats = ActivityLog::count();
        
        return view('dashboard', compact('logs', 'totalAdmin', 'totalNews', 'totalEvents'));
    }


    public function blog()
    {
        return view('backend.Blog.blog');
    }
    
    public function addblog()
    {
        return view('backend.Blog.addblog');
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
