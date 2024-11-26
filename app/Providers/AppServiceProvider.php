<?php

namespace App\Providers;

use App\Models\LinkTerkait;
use App\Models\Gallery;
use App\Models\Blog;
use App\Models\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        //link
        View::composer('frontend.partials.link', function ($view) {
            $linkTerkaits = LinkTerkait::where('status', 1)->get();
            $view->with('linkTerkaits', $linkTerkaits);
        });

        //gallery
        View::composer('frontend.partials.prestasi', function ($view) {
        $gallery = Gallery::where('is_active', true)
            ->where('category', 'prestasi')
            ->orderBy('order', 'asc')
            ->get();
        $view->with('gallery', $gallery);
        });

        //blog
        View::composer('frontend.partials.blog', function ($view) {
        $blogs = Blog::where('status', 'published')
        ->orderBy('created_at', 'desc')
        ->take(3)
        ->get();
        $view->with('blogs', $blogs);
        });

        //Event
        View::composer('frontend.partials.event',function ($view){
            $events = Event::where('status','upcoming')
            ->orderBy('event_date','asc')
            ->get();
            $view->with('event',$events);
        });

        if (in_array($scheme = env('FORCE_SCHEMA', $_ENV["FORCE_SCHEMA"] ?? 'http'), ['http', 'https'])) {
            \Illuminate\Support\Facades\URL::forceScheme($scheme);
        }

    }

    
}
