<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\VideoGallery;
use App\Services\ActivityLogService;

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

    //Controller Video Gallery
    public function video()
    {
        $videos = VideoGallery::latest()->get();
        return view('backend.Video.Videogallery', compact('videos'));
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

        $video = VideoGallery::create($request->all());
        
        // Tambahkan logging
        ActivityLogService::log("Menambahkan video baru: {$video->title}", 'create');
        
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
        
        // Tambahkan logging
        ActivityLogService::log("Memperbarui video: {$video->title}", 'update');
        
        return redirect()->route('dashboard.video')->with('success', 'Video berhasil diperbarui');
    }


    public function deleteVideo(VideoGallery $video)
    {
        $videoTitle = $video->title;
        $video->delete();
        
        // Tambahkan logging
        ActivityLogService::log("Menghapus video: {$videoTitle}", 'delete');
        
        return redirect()->route('dashboard.video')->with('success', 'Video berhasil dihapus');
    }
}
