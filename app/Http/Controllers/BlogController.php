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

}
