<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoGallery extends Model
{
    protected $fillable = [
        'title',
        'video_url',
        'description',
        'status'
    ];

    // Mutator untuk mengekstrak video ID dari URL YouTube
    public function setVideoUrlAttribute($value)
    {
        $this->attributes['video_url'] = $this->extractYouTubeId($value);
    }

    // Accessor untuk mendapatkan embed URL
    public function getEmbedUrlAttribute()
    {
        return "https://www.youtube.com/embed/{$this->video_url}";
    }

    // Accessor untuk mendapatkan thumbnail URL
    public function getThumbnailUrlAttribute()
    {
        return "https://img.youtube.com/vi/{$this->video_url}/maxresdefault.jpg";
    }

    // Accessor untuk mendapatkan watch URL
    public function getWatchUrlAttribute()
    {
        return "https://www.youtube.com/watch?v={$this->video_url}";
    }

    // Method untuk mengekstrak YouTube video ID dari berbagai format URL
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
