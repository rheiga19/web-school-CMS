<?php
namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::where('status','published')
        ->orderBy('created_at', 'desc')
        ->get();
        return view('frontend.pages.blog.blog', compact('blogs'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        return view('frontend.pages.blog.singleblog', compact('blog'));
    }

   public function facebook()
    {
        $pageId = env('FACEBOOK_CHANNEL_ID');
        $accessToken = env('FACEBOOK_API_KEY');

        $response = Http::get("https://graph.facebook.com/v17.0/{$pageId}/posts", [
            'access_token' => $accessToken,
            'fields' => 'id,message,created_time,full_picture,permalink_url'
        ]);

        return response()->json($response->json());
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

}
