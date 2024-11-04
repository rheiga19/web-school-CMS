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

   // Blog Controller Methods
    public function blog()
    {
        $blogs = Blog::latest()->get();
        return view('backend.Blog.blog', compact('blogs'));
    }

    public function addBlog()
    {
        return view('backend.Blog.addblog');
    }

    public function storeBlog(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|unique:blogs',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'category' => 'required',
            'status' => 'required|in:draft,published'
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/blogs'), $imageName);
            $validated['image'] = 'images/blogs/' . $imageName;
        }

        Blog::create($validated);
        return redirect()->route('dashboard.blog')->with('success', 'Blog berhasil ditambahkan');
    }

    public function editBlog(Blog $blog)
    {
        return view('backend.Blog.editblog', compact('blog'));
    }

    public function updateBlog(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|unique:blogs,slug,' . $blog->id,
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'category' => 'required',
            'status' => 'required|in:draft,published'
        ]);

        if ($request->hasFile('image')) {
            if ($blog->image && file_exists(public_path($blog->image))) {
                unlink(public_path($blog->image));
            }
            
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/blogs'), $imageName);
            $validated['image'] = 'images/blogs/' . $imageName;
        }

        $blog->update($validated);
        return redirect()->route('dashboard.blog')->with('success', 'Blog berhasil diperbarui');
    }

    public function deleteBlog(Blog $blog)
    {
        if ($blog->image && file_exists(public_path($blog->image))) {
            unlink(public_path($blog->image));
        }
        
        $blog->delete();
        return redirect()->route('dashboard.blog')->with('success', 'Blog berhasil dihapus');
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

        Event::create($validated);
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
        return redirect()->route('dashboard.event')->with('success', 'Event berhasil diperbarui');
    }

    public function deleteEvent(Event $event)
    {
        if ($event->image && file_exists(public_path($event->image))) {
            unlink(public_path($event->image));
        }
        
        $event->delete();
        return redirect()->route('dashboard.event')->with('success', 'Event berhasil dihapus');
    }


    //Controller Gallery Foto`
        public function galleryfoto()
    {
        $galleries = Gallery::latest()->get();
        return view('backend.Gallery.galleryfoto', compact('galleries'));
    }

    public function addgalleryfoto()
    {
        return view('backend.Gallery.addgallery');
    }

    public function storeGallery(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'category' => 'required',
            'description' => 'nullable',
            'is_active' => 'boolean|nullable'
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/gallery'), $imageName);
            $validated['image'] = 'images/gallery/' . $imageName;
        }

        Gallery::create($validated);
        return redirect()->route('dashboard.galleryfoto')->with('success', 'Foto berhasil ditambahkan');
    }

    public function editGallery(Gallery $gallery)
    {
        return response()->json($gallery);
    }

    public function updateGallery(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'category' => 'required',
            'description' => 'nullable',
            'is_active' => 'boolean|nullable'
        ]);

        if ($request->hasFile('image')) {
            if ($gallery->image && file_exists(public_path($gallery->image))) {
                unlink(public_path($gallery->image));
            }
            
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/gallery'), $imageName);
            $validated['image'] = 'images/gallery/' . $imageName;
        }

        $gallery->update($validated);
        return redirect()->route('dashboard.galleryfoto')->with('success', 'Foto berhasil diperbarui');
    }

    public function deleteGallery(Gallery $gallery)
    {
        if ($gallery->image && file_exists(public_path($gallery->image))) {
            unlink(public_path($gallery->image));
        }
        
        $gallery->delete();
        return redirect()->route('dashboard.galleryfoto')->with('success', 'Foto berhasil dihapus');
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
