<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Blog;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\VideoGallery;
use Illuminate\Http\Request;
use App\Models\LinkTerkait;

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
        
        return view('dashboard', compact('logs', 'totalAdmin', 'totalNews', 'totalEvents','totalGallery'));
    }
    //Controller Admin
    public function admin()
    {
        return view('backend.Admin.admin');
    }

   


    
}
