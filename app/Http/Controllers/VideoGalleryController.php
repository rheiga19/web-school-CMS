<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VideoGallery;
use App\Services\ActivityLogService;

class VideoGalleryController extends Controller
{
    // Frontend - hanya tampilkan video dari database
    public function index()
    {
        $videos = VideoGallery::where('status', 'publish')
                             ->orderBy('created_at', 'desc')
                             ->get();

        return view('frontend.pages.videogallery.videogallery', compact('videos'));
    }

    // Backend methods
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
            'title' => 'required|string|max:255',
            'video_url' => 'required|string',
            'description' => 'nullable|string',
            'status' => 'required|in:publish,private'
        ]);

        // Validasi apakah URL YouTube valid menggunakan method static
        if (!$this->isValidYouTubeUrl($request->video_url)) {
            return redirect()->back()
                           ->withErrors(['video_url' => 'Please enter a valid YouTube URL (e.g., https://www.youtube.com/watch?v=VIDEO_ID or https://youtu.be/VIDEO_ID)'])
                           ->withInput();
        }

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
            'title' => 'required|string|max:255',
            'video_url' => 'required|string',
            'description' => 'nullable|string',
            'status' => 'required|in:publish,private'
        ]);

        // Validasi apakah URL YouTube valid
        if (!$this->isValidYouTubeUrl($request->video_url)) {
            return redirect()->back()
                           ->withErrors(['video_url' => 'Please enter a valid YouTube URL'])
                           ->withInput();
        }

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

    // Helper method untuk validasi YouTube URL
    private function isValidYouTubeUrl($url)
    {
        $videoId = $this->extractYouTubeId($url);
        return preg_match('/^[a-zA-Z0-9_-]{11}$/', $videoId);
    }

    // Helper method untuk extract YouTube ID
    private function extractYouTubeId($url)
    {
        // Jika sudah berupa ID (11 karakter)
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
            return $url;
        }

        // Pattern untuk berbagai format URL YouTube
        $patterns = [
            '/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/v\/)([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/watch\?.*v=([a-zA-Z0-9_-]{11})/',
            '/youtu\.be\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/v\/([a-zA-Z0-9_-]{11})/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        return $url; // Return original jika tidak match
    }
}
