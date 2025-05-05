<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LinkTerkait;
use App\Services\ActivityLogService;

class LinkTerkaitController extends Controller
{
    public function show()
    {
        $linkTerkaits = LinkTerkait::where('status', 1)->get();
        return view('frontend.partials.link', compact('linkTerkaits'));
    }

    //Controller Link Terkait
    public function linkterkait()
    {
        $links = LinkTerkait::all();
        return view('backend.LinkTerkait.LinkTerkait', compact('links'));
    }

    public function storeLinkTerkait(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'url' => 'required|url',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'deskripsi' => 'nullable|string',
                'status' => 'required|in:aktif,nonaktif'
            ]);

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images/linkterkait'), $imageName);
                $validated['image'] = 'images/linkterkait/' . $imageName;
            }

            $link = LinkTerkait::create($validated);
            
            // Tambahkan logging
            ActivityLogService::log("Menambahkan link terkait baru: {$link->nama}", 'create');
            
            return redirect()->route('dashboard.linkterkait')->with('success', 'Link berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('dashboard.linkterkait')->with('error', 'Gagal menambahkan link: ' . $e->getMessage());
        }
    }


    public function updateLinkTerkait(Request $request, $id)
    {
        try {
            $link = LinkTerkait::findOrFail($id);
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'url' => 'required|url',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'deskripsi' => 'nullable|string',
                'status' => 'required|in:aktif,nonaktif'
            ]);

            if ($request->hasFile('image')) {
                if ($link->image && file_exists(public_path($link->image))) {
                    unlink(public_path($link->image));
                }
                
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images/linkterkait'), $imageName);
                $validated['image'] = 'images/linkterkait/' . $imageName;
            }

            $link->update($validated);
            
            // Tambahkan logging
            ActivityLogService::log("Memperbarui link terkait: {$link->nama}", 'update');
            
            return redirect()->route('dashboard.linkterkait')->with('success', 'Link berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->route('dashboard.linkterkait')->with('error', 'Gagal memperbarui link: ' . $e->getMessage());
        }
    }

    public function deleteLinkTerkait($id)
    {
        try {
            $link = LinkTerkait::findOrFail($id);
            $linkName = $link->nama;
            
            if ($link->image && file_exists(public_path($link->image))) {
                unlink(public_path($link->image));
            }
            
            $link->delete();
            
            // Tambahkan logging
            ActivityLogService::log("Menghapus link terkait: {$linkName}", 'delete');
            
            return redirect()->route('dashboard.linkterkait')->with('success', 'Link berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('dashboard.linkterkait')->with('error', 'Gagal menghapus link: ' . $e->getMessage());
        }
    }
}
