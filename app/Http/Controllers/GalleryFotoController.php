<?php


namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Http\Controllers\ActivityLogService;

class GalleryFotoController extends Controller{
    public function index()
    {
        $gallery = Gallery::where('is_active', true)
        ->orderBy('order','asc')
        ->get();
        return view('frontend.pages.Galleryfoto.galleryfoto',['gallery'=>$gallery]); 
    }

    public function prestasi()
    {
        $gallery = Gallery::where('is_active', true)
        ->where('category', 'prestasi')
        ->orderBy('order', 'asc')
        ->get();
        
        return view('frontend.partials.prestasi', ['gallery' => $gallery]);
    }

    //Controller Gallery Foto`
    public function galleryfoto()
    {
        $galleries = Gallery::latest()->get();
        return view('backend.Gallery.galleryfoto', compact('galleries'));
    }

    public function addgalleryfoto()
    {
        return view('backend.Gallery.addgallery');
    }

    public function storeGallery(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'category' => 'required',
            'description' => 'nullable',
            'is_active' => 'boolean|nullable'
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/gallery'), $imageName);
            $validated['image'] = 'images/gallery/' . $imageName;
        }

        $gallery = Gallery::create($validated);
        
        // Tambahkan logging
        ActivityLogService::log("Menambahkan foto baru ke galeri: {$gallery->title}", 'create');
        
        return redirect()->route('dashboard.galleryfoto')->with('success', 'Foto berhasil ditambahkan');
    }

    public function editGallery(Gallery $gallery)
    {
        return response()->json($gallery);
    }

    public function updateGallery(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'category' => 'required',
            'description' => 'nullable',
            'is_active' => 'boolean|nullable'
        ]);

        if ($request->hasFile('image')) {
            if ($gallery->image && file_exists(public_path($gallery->image))) {
                unlink(public_path($gallery->image));
            }
            
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/gallery'), $imageName);
            $validated['image'] = 'images/gallery/' . $imageName;
        }

        $gallery->update($validated);
        
        // Tambahkan logging
        ActivityLogService::log("Memperbarui foto di galeri: {$gallery->title}", 'update');
        
        return redirect()->route('dashboard.galleryfoto')->with('success', 'Foto berhasil diperbarui');
    }

    public function deleteGallery(Gallery $gallery)
    {
        $galleryTitle = $gallery->title;
        
        if ($gallery->image && file_exists(public_path($gallery->image))) {
            unlink(public_path($gallery->image));
        }
        
        $gallery->delete();
        
        // Tambahkan logging
        ActivityLogService::log("Menghapus foto dari galeri: {$galleryTitle}", 'delete');
        
        return redirect()->route('dashboard.galleryfoto')->with('success', 'Foto berhasil dihapus');
    }

}