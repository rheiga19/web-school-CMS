<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\SosialMedia;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class SosialMediaController extends Controller
{
    // Frontend method
    public function index()
    {
        $sosmeds = SosialMedia::where('status', 'active')->get();
        return view('frontend.pages.Sosmed.socialmedia', compact('sosmeds'));
    }
    
    // Backend methods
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
        
        // Log activity
        $this->logActivity("Menambahkan sosial media baru: {$sosmed->name}", 'create');
        
        return redirect()->route('dashboard.sosmed')->with('success', 'Sosial media berhasil ditambahkan');
    }
    
    public function editSosmed(SosialMedia $sosmed)
    {
        return view('backend.Sosmed.editsosmed', compact('sosmed'));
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
        
        // Log activity
        $this->logActivity("Memperbarui sosial media: {$sosmed->name}", 'update');
        
        return redirect()->route('dashboard.sosmed')->with('success', 'Sosial media berhasil diperbarui');
    }
    
    public function deleteSosmed(SosialMedia $sosmed)
    {
        $sosmedName = $sosmed->name;
        $sosmed->delete();
        
        // Log activity
        $this->logActivity("Menghapus sosial media: {$sosmedName}", 'delete');
        
        return redirect()->route('dashboard.sosmed')->with('success', 'Sosial media berhasil dihapus');
    }
    
    // Helper method for activity logging
    private function logActivity($description, $activity_type)
    {
        if (class_exists('App\Models\ActivityLog')) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'activity_type' => $activity_type,
                'description' => $description,
                'ip_address' => request()->ip()
            ]);
        }
    }
}
