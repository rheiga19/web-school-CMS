<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\SosialMedia;
use App\Services\ActivityLogService;


class SosialMediaController extends Controller{

    public function index(){
        // Ambil semua sosial media yang aktif
        $sosmeds = SosialMedia::where('status', 'active')->get();
        
        return view('frontend.pages.Sosmed.socialmedia', compact('sosmeds'));
    }

    public function sosmed()
    {
        $sosmeds = SosialMedia::all();
        return view('backend.Sosmed.sosmed', compact('sosmeds'));
    }
    
    public function addSosmed()
    {
        return view('backend.Sosmed.addsosmed');
    }
    
    public function storeSosmed(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url',
            'icon' => 'required|string',
            'status' => 'required|in:active,inactive'
        ]);
        
        $sosmed = SosialMedia::create($validated);
        
        // Tambahkan logging aktivitas jika diperlukan
        if (class_exists('App\Services\ActivityLogService')) {
            ActivityLogService::log("Menambahkan sosial media baru: {$sosmed->name}", 'create');
        }
        
        return redirect()->route('dashboard.sosmed')->with('success', 'Sosial media berhasil ditambahkan');
    }
    
    public function editSosmed(SosialMedia $sosmed)
    {
        return response()->json($sosmed);
    }
    
    public function updateSosmed(Request $request, SosialMedia $sosmed)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'url' => 'required|url',
        'icon' => 'required|string',
        'status' => 'required|in:active,inactive'
    ]);
    
    $sosmed->update($validated);
    
    // Log activity if ActivityLogService exists
    if (method_exists('App\Services\ActivityLogService', 'log')) {
        ActivityLogService::log("Memperbarui sosial media: {$sosmed->name}", 'update');
    }
    
    return redirect()->route('dashboard.sosmed')->with('success', 'Sosial media berhasil diperbarui');
}
    
    public function deleteSosmed(SosialMedia $sosmed)
    {
        $sosmedName = $sosmed->name;
        $sosmed->delete();
        
        // Tambahkan logging aktivitas jika diperlukan
        if (class_exists('App\Services\ActivityLogService')) {
            ActivityLogService::log("Menghapus sosial media: {$sosmedName}", 'delete');
        }
        
        return redirect()->route('dashboard.sosmed')->with('success', 'Sosial media berhasil dihapus');
    }
}

