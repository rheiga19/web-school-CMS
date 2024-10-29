<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Event;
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
        
        return view('dashboard', compact('logs', 'totalAdmin', 'totalNews', 'totalEvents', 'totalGallery'));
    }
    //Controller Admin
    public function admin()
    {
        return view('backend.Admin.admin');
    }

    //Controller Blog
    public function blog()
    {
        return view('backend.Blog.blog');
    }
    
    public function addblog()
    {
        return view('backend.Blog.addblog');
    }

    //Controller Event
    public function event()
    {
        return view('backend.Event.event');
    }
    public function addevent()
    {
        return view('backend.Event.addevent');
    }

    //Controller Gallery Foto`
    public function galleryfoto()
    {
        return view('backend.GalleryFoto.galleryfoto'); 
    }

    public function addgalleryfoto()
    {
        return view('backend.GalleryFoto.addgallery');
    }

    //Controller Video Gallery
    public function video()
    {
        $videos = VideoGallery::latest()->get();
        return view('backend.Video.videogallery', compact('videos'));
    }

    public function addVideo()
    {
        return view('backend.Video.addvideo');
    }

    public function storeVideo(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'video_url' => 'required',
            'description' => 'nullable',
            'status' => 'required|in:publish,private'
        ]);

        VideoGallery::create($request->all());
        return redirect()->route('dashboard.video')->with('success', 'Video berhasil ditambahkan');
    }


        public function editVideo(VideoGallery $video)
    {
        return response()->json($video);
    }

    public function updateVideo(Request $request, VideoGallery $video)
    {
        $request->validate([
            'title' => 'required',
            'video_url' => 'required',
            'description' => 'nullable',
            'status' => 'required|in:publish,private'
        ]);

        $video->update($request->all());
        return redirect()->route('dashboard.video')->with('success', 'Video berhasil diperbarui');
    }


    public function deleteVideo(VideoGallery $video)
    {
        $video->delete();
        return redirect()->route('dashboard.video')->with('success', 'Video berhasil dihapus');
    }


    //Controller Link Terkait
    public function linkterkait()
    {
        $links = LinkTerkait::all();
        return view('backend.LinkTerkait.linkterkait', compact('links'));
    }

    public function storeLinkTerkait(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'url' => 'required|url',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'deskripsi' => 'nullable|string',
                'status' => 'required|in:aktif,nonaktif'
            ]);

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images/linkterkait'), $imageName);
                $validated['image'] = 'images/linkterkait/' . $imageName;
            }

            LinkTerkait::create($validated);
            return redirect()->route('dashboard.linkterkait')->with('success', 'Link berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('dashboard.linkterkait')->with('error', 'Gagal menambahkan link: ' . $e->getMessage());
        }
    }


    public function updateLinkTerkait(Request $request, $id)
    {
        try {
            $link = LinkTerkait::findOrFail($id);
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'url' => 'required|url',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'deskripsi' => 'nullable|string',
                'status' => 'required|in:aktif,nonaktif'
            ]);

            if ($request->hasFile('image')) {
                if ($link->image && file_exists(public_path($link->image))) {
                    unlink(public_path($link->image));
                }
                
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images/linkterkait'), $imageName);
                $validated['image'] = 'images/linkterkait/' . $imageName;
            }

            $link->update($validated);
            return redirect()->route('dashboard.linkterkait')->with('success', 'Link berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->route('dashboard.linkterkait')->with('error', 'Gagal memperbarui link: ' . $e->getMessage());
        }
    }

    public function deleteLinkTerkait($id)
    {
        try {
            $link = LinkTerkait::findOrFail($id);
            if ($link->image && file_exists(public_path($link->image))) {
                unlink(public_path($link->image));
            }
            
            $link->delete();
            return redirect()->route('dashboard.linkterkait')->with('success', 'Link berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('dashboard.linkterkait')->with('error', 'Gagal menghapus link: ' . $e->getMessage());
        }
    }


    
}
