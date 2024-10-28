<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryFotoController;
use App\Http\Controllers\VideoGalleryController;
use App\Http\Controllers\SosialMediaController;
use App\Http\Controllers\Auth\DashboardController;
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get('/', function () {
    return view('frontend.home');
})->name('home');

Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/event', [EventController::class, 'index'])->name('event');
Route::get('/gallery-foto', [GalleryFotoController::class, 'index'])->name('galleryfoto');
Route::get('/video-gallery', [VideoGalleryController::class, 'index'])->name('videogallery');
Route::get('/sosmed',[SosialMediaController::class,'index'])->name('sosmed');
Route::get('/single-event',[EventController::class,'single'])->name('singleevent');

// Backend Routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/blog', [DashboardController::class, 'blog'])->name('dashboard.blog');
    Route::get('/dashboard/blog/add', [DashboardController::class, 'addBlog'])->name('dashboard.blog.add');
    Route::get('/dashboard/event', [DashboardController::class, 'event'])->name('dashboard.event');
    Route::get('/dashboard/galleryfoto', [DashboardController::class, 'galleryfoto'])->name('dashboard.galleryfoto');

    //add
});

require __DIR__.'/auth.php';
