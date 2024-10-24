<?php
namespace App\Http\Controllers\Auth\dashboard;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BlogController extends Controller{
    public function index(){
        return view('backend.Blog.blog');
    }
}