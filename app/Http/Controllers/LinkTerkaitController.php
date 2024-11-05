<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LinkTerkaitController extends Controller
{
public function show()
{
    $linkTerkaits = LinkTerkait::where('status', 1)->get();
    return view('frontend.partials.link', compact('linkTerkaits'));
}


}
