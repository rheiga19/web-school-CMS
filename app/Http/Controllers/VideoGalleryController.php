<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class VideoGalleryController extends Controller
{
    public function index()
    {
        try {
            $response = Http::get('https://www.googleapis.com/youtube/v3/search', [
                'key' => env('YOUTUBE_API_KEY'),
                'channelId' => env('YOUTUBE_CHANNEL_ID'),
                'part' => 'snippet,id',
                'order' => 'date',
                'maxResults' => 50, // Increased to maximum allowed per request
                'type' => 'video'
            ]);

            $data = $response->json();

            return view('frontend.pages.videogallery.videogallery', [
                'videos' => $data['items']
            ]);
        } catch (\Exception $e) {
            return view('frontend.pages.videogallery.videogallery', [
                'videos' => [],
                'error' => 'Unable to fetch videos. Please try again later.'
            ]);
        }
    }
}
