<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryFotoController;
use App\Http\Controllers\VideoGalleryController;
use App\Http\Controllers\SosialMediaController;
use App\Http\Controllers\LinkTerkaitController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PPDB\PpdbAdminController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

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

Route::get('/sosmed', [SosialMediaController::class, 'index'])->name('sosmed');

Route::get('/link-terkait', [LinkTerkaitController::class, 'index'])->name('link-terkait.index');
Route::get('/link-terkait', [LinkTerkaitController::class, 'show'])->name('linkterkait.show');

Route::get('/prestasi', [GalleryFotoController::class, 'prestasi'])->name('prestasi');

// Tes API
Route::get('/facebook-json', [BlogController::class, 'facebook']);

// Fallback
Route::fallback(function () {
    return view('error.404');
});

/*
|--------------------------------------------------------------------------
| Backend Routes (Auth)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    | Dashboard
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    | Profile
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    | Admin Management
    */
    Route::get('/dashboard/admin', [AdminController::class, 'index'])->name('dashboard.admin');
    Route::post('/admin', [AdminController::class, 'store'])->name('admin.store');
    Route::put('/admin/{admin}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/admin/{admin}', [AdminController::class, 'destroy'])->name('admin.destroy');
    Route::put('/admin/{admin}/password', [AdminController::class, 'updatePassword'])
        ->name('admin.update-password');

    /*
    | Blog
    */
    Route::get('/dashboard/blog', [BlogController::class, 'blog'])->name('dashboard.blog');
    Route::get('/dashboard/blog/add', [BlogController::class, 'addBlog'])->name('dashboard.blog.add');
    Route::post('/dashboard/blog/store', [BlogController::class, 'storeBlog'])->name('dashboard.blog.store');
    Route::get('/dashboard/blog/{blog}/edit', [BlogController::class, 'editBlog'])->name('dashboard.blog.edit');
    Route::put('/dashboard/blog/{blog}', [BlogController::class, 'updateBlog'])->name('dashboard.blog.update');
    Route::delete('/dashboard/blog/{blog}', [BlogController::class, 'deleteBlog'])->name('dashboard.blog.delete');

    /*
    | Event
    */
    Route::get('/dashboard/event', [EventController::class, 'event'])->name('dashboard.event');
    Route::get('/dashboard/event/add', [EventController::class, 'addevent'])->name('dashboard.event.add');
    Route::post('/dashboard/event/store', [EventController::class, 'storeEvent'])->name('dashboard.event.store');
    Route::get('/dashboard/event/{event}/edit', [EventController::class, 'editEvent'])->name('dashboard.event.edit');
    Route::put('/dashboard/event/{event}', [EventController::class, 'updateEvent'])->name('dashboard.event.update');
    Route::delete('/dashboard/event/{event}', [EventController::class, 'deleteEvent'])->name('dashboard.event.delete');

    /*
    | Gallery Foto
    */
    Route::get('/dashboard/galleryfoto', [GalleryFotoController::class, 'galleryfoto'])->name('dashboard.galleryfoto');
    Route::get('/dashboard/galleryfoto/add', [GalleryFotoController::class, 'addgalleryfoto'])->name('dashboard.galleryfoto.add');
    Route::post('/dashboard/galleryfoto/store', [GalleryFotoController::class, 'storeGallery'])->name('dashboard.galleryfoto.store');
    Route::get('/dashboard/galleryfoto/{gallery}/edit', [GalleryFotoController::class, 'editGallery'])->name('dashboard.galleryfoto.edit');
    Route::put('/dashboard/galleryfoto/{gallery}', [GalleryFotoController::class, 'updateGallery'])->name('dashboard.galleryfoto.update');
    Route::delete('/dashboard/galleryfoto/{gallery}', [GalleryFotoController::class, 'deleteGallery'])->name('dashboard.galleryfoto.delete');

    /*
    | Video Gallery
    */
    Route::get('/dashboard/video', [VideoGalleryController::class, 'video'])->name('dashboard.video');
    Route::get('/dashboard/video/add', [VideoGalleryController::class, 'addVideo'])->name('dashboard.video.add');
    Route::post('/dashboard/video/store', [VideoGalleryController::class, 'storeVideo'])->name('dashboard.video.store');
    Route::get('/dashboard/video/{video}/edit', [VideoGalleryController::class, 'editVideo'])->name('dashboard.video.edit');
    Route::put('/dashboard/video/{video}', [VideoGalleryController::class, 'updateVideo'])->name('dashboard.video.update');
    Route::delete('/dashboard/video/{video}', [VideoGalleryController::class, 'deleteVideo'])->name('dashboard.video.delete');

    /*
    | Link Terkait
    */
    Route::get('/linkterkait', [LinkTerkaitController::class, 'linkterkait'])->name('dashboard.linkterkait');
    Route::post('/linkterkait/store', [LinkTerkaitController::class, 'storeLinkTerkait'])->name('dashboard.linkterkait.store');
    Route::put('/linkterkait/{link}', [LinkTerkaitController::class, 'updateLinkTerkait'])->name('dashboard.linkterkait.update');
    Route::delete('/linkterkait/{link}', [LinkTerkaitController::class, 'deleteLinkTerkait'])->name('dashboard.linkterkait.delete');

    /*
    | Sosial Media
    */
    Route::get('/dashboard/sosmed', [SosialMediaController::class, 'sosmed'])->name('dashboard.sosmed');
    Route::get('/dashboard/sosmed/add', [SosialMediaController::class, 'addSosmed'])->name('dashboard.sosmed.add');
    Route::post('/dashboard/sosmed/store', [SosialMediaController::class, 'storeSosmed'])->name('dashboard.sosmed.store');
    Route::get('/dashboard/sosmed/{sosmed}/edit', [SosialMediaController::class, 'editSosmed'])->name('dashboard.sosmed.edit');
    Route::put('/dashboard/sosmed/{sosmed}', [SosialMediaController::class, 'updateSosmed'])->name('dashboard.sosmed.update');
    Route::delete('/dashboard/sosmed/{sosmed}', [SosialMediaController::class, 'deleteSosmed'])->name('dashboard.sosmed.delete');

    /*
    |--------------------------------------------------------------------------
    | PPDB (ADMIN)
    |--------------------------------------------------------------------------
    */
    Route::prefix('ppdb')
        ->name('ppdb.')
        ->group(function () {

            Route::prefix('admin')
                ->name('admin.')
                ->group(function () {

                    Route::get('/', [PpdbAdminController::class, 'index'])
                        ->name('index');

                    Route::get('/{ppdb}', [PpdbAdminController::class, 'show'])
                        ->name('show');

                    Route::post('/{ppdb}/verify', [PpdbAdminController::class, 'verify'])
                        ->name('verify');

                    Route::post('/{ppdb}/reject', [PpdbAdminController::class, 'reject'])
                        ->name('reject');
                });
        });
});

require __DIR__.'/auth.php';
