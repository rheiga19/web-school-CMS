<?php
namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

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

}
