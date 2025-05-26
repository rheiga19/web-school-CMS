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
        // Ambil video dari database yang statusnya publish
        $databaseVideos = VideoGallery::where('status', 'publish')
                                     ->orderBy('created_at', 'desc')
                                     ->get();

        // Jika Anda masih ingin menampilkan YouTube API juga
        $youtubeVideos = [];
        try {
            $response = Http::get('https://www.googleapis.com/youtube/v3/search', [
                'key' => env('YOUTUBE_API_KEY'),
                'channelId' => env('YOUTUBE_CHANNEL_ID'),
                'part' => 'snippet,id',
                'order' => 'date',
                'maxResults' => 50,
                'type' => 'video'
            ]);

            $data = $response->json();
            $youtubeVideos = $data['items'] ?? [];
        } catch (\Exception $e) {
            // Jika YouTube API error, tetap lanjut dengan database videos
        }

        return view('frontend.pages.videogallery.videogallery', [
            'databaseVideos' => $databaseVideos,
            'youtubeVideos' => $youtubeVideos
        ]);
    }

    // Method lainnya tetap sama...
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
        
        ActivityLogService::log("Memperbarui video: {$video->title}", 'update');
        
        return redirect()->route('dashboard.video')->with('success', 'Video berhasil diperbarui');
    }

    public function deleteVideo(VideoGallery $video)
    {
        $videoTitle = $video->title;
        $video->delete();
        
        ActivityLogService::log("Menghapus video: {$videoTitle}", 'delete');
        
        return redirect()->route('dashboard.video')->with('success', 'Video berhasil dihapus');
    }
}
