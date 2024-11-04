<?php
namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller{

  
    public function index()
{
    $blogs = Blog::where('status','published') // Simplify query first to test
    ->orderBy('created_at', 'desc')
    ->get();
    // dd($blogs); // Add this temporarily to check data
    return view('frontend.pages.blog.blog', compact('blogs'));
}

public function show($slug)
{
    $blog = Blog::where('slug', $slug)->firstOrFail();
    return view('frontend.pages.blog.singleblog', compact('blog'));
}

}
?>