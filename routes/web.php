<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryFotoController;
use App\Http\Controllers\VideoGalleryController;
use App\Http\Controllers\SosialMediaController;
use App\Http\Controllers\LinkTerkaitController;


use App\Http\Controllers\Auth\DashboardController;
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get('/', function () {
    return view('frontend.home');
})->name('home');

Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/event', [EventController::class, 'index'])->name('event');
Route::get('/event/{id}', [EventController::class, 'single'])->name('singleevent');

Route::get('/gallery-foto', [GalleryFotoController::class, 'index'])->name('galleryfoto');
Route::get('/video-gallery', [VideoGalleryController::class, 'index'])->name('videogallery');
Route::get('/sosmed',[SosialMediaController::class,'index'])->name('sosmed');

Route::get('/link-terkait', [LinkTerkaitController::class, 'show'])->name('linkterkait.show');
Route::get('/link-terkait', [LinkTerkaitController::class, 'index'])->name('link-terkait.index');

//tes Api get Facebook
Route::get('/facebook-json', [BlogController::class, 'facebook']);


Route::get('/prestasi', [GalleryFotoController::class, 'prestasi'])->name('prestasi');


// Backend Routes
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // Admin Routes
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');

    // Blog Routes
    Route::get('/dashboard/blog', [DashboardController::class, 'blog'])->name('dashboard.blog');
    Route::get('/dashboard/blog/add', [DashboardController::class, 'addBlog'])->name('dashboard.blog.add');
    Route::post('/dashboard/blog/store', [DashboardController::class, 'storeBlog'])->name('dashboard.blog.store');
    Route::get('/dashboard/blog/{blog}/edit', [DashboardController::class, 'editBlog'])->name('dashboard.blog.edit');
    Route::put('/dashboard/blog/{blog}', [DashboardController::class, 'updateBlog'])->name('dashboard.blog.update');
    Route::delete('/dashboard/blog/{blog}', [DashboardController::class, 'deleteBlog'])->name('dashboard.blog.delete');


    //event Routes
    Route::get('/dashboard/event', [DashboardController::class, 'event'])->name('dashboard.event');
    Route::get('/dashboard/event/add', [DashboardController::class, 'addevent'])->name('dashboard.event.add');
    Route::post('/dashboard/event/store', [DashboardController::class, 'storeEvent'])->name('dashboard.event.store');
    Route::get('/dashboard/event/{event}/edit', [DashboardController::class, 'editEvent'])->name('dashboard.event.edit');
    Route::put('/dashboard/event/{event}', [DashboardController::class, 'updateEvent'])->name('dashboard.event.update');
    Route::delete('/dashboard/event/{event}', [DashboardController::class, 'deleteEvent'])->name('dashboard.event.delete');

    
    //gallery foto Routes
    Route::get('/dashboard/galleryfoto', [DashboardController::class, 'galleryfoto'])->name('dashboard.galleryfoto');
    Route::get('/dashboard/galleryfoto/add', [DashboardController::class, 'addgalleryfoto'])->name('dashboard.galleryfoto.add');
    Route::post('/dashboard/galleryfoto/store', [DashboardController::class, 'storeGallery'])->name('dashboard.galleryfoto.store');
    Route::get('/dashboard/galleryfoto/{gallery}/edit', [DashboardController::class, 'editGallery'])->name('dashboard.galleryfoto.edit');
    Route::put('/dashboard/galleryfoto/{gallery}', [DashboardController::class, 'updateGallery'])->name('dashboard.galleryfoto.update');
    Route::delete('/dashboard/galleryfoto/{gallery}', [DashboardController::class, 'deleteGallery'])->name('dashboard.galleryfoto.delete');


    //video galery Routes
    Route::get('/dashboard/video', [DashboardController::class, 'video'])->name('dashboard.video');
    Route::get('/dashboard/video/add', [DashboardController::class, 'addVideo'])->name('dashboard.video.add');
    Route::post('/dashboard/video/store', [DashboardController::class, 'storeVideo'])->name('dashboard.video.store');
    Route::get('/dashboard/video/{video}/edit', [DashboardController::class, 'editVideo'])->name('dashboard.video.edit');
    Route::put('/dashboard/video/{video}', [DashboardController::class, 'updateVideo'])->name('dashboard.video.update');
    Route::delete('/dashboard/video/{video}', [DashboardController::class, 'deleteVideo'])->name('dashboard.video.delete');

    
    //link terkait Routes
    Route::get('/linkterkait', [DashboardController::class, 'linkterkait'])->name('dashboard.linkterkait');
    Route::post('/linkterkait/store', [DashboardController::class, 'storeLinkTerkait'])->name('dashboard.linkterkait.store');
    Route::put('/linkterkait/{link}', [DashboardController::class, 'updateLinkTerkait'])->name('dashboard.linkterkait.update');
    Route::delete('/linkterkait/{link}', [DashboardController::class, 'deleteLinkTerkait'])->name('dashboard.linkterkait.delete');

    //add
});

require __DIR__.'/auth.php';
