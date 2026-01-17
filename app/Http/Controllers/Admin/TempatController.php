<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tempat;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

class TempatController extends Controller
{
    public function index(Request $request)
    {
        $query = Tempat::query();

        // Search Filter (Nama or Alamat)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        // Category Filter
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori_id', $request->kategori);
        }

        $tempat = $query->get();
        return view('admin.tempat.index', compact('tempat'));
    }

    public function store(Request $request)
    {
        // Upload header
        if ($request->hasFile('header_image')) {
            $header = $request->file('header_image')->store('tempat', 'public');
        } else {
            $header = null;
        }

        Tempat::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi,
            'jam_buka' => $request->jam_buka,
            'jam_tutup' => $request->jam_tutup,
            'kategori_id' => $request->kategori_id,
            'fasilitas' => json_encode($request->fasilitas),
            'header_image' => $header
        ]);

        return redirect()->route('admin.tempat.index')
                         ->with('success','Data tempat berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        // Add Validation
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kategori_id' => 'required',
        ]);

        try {
            $tempat = Tempat::findOrFail($id);

            $data = [
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'deskripsi' => $request->deskripsi,
                'jam_buka' => $request->jam_buka,
                'jam_tutup' => $request->jam_tutup,
                'kategori_id' => $request->kategori_id,
                'fasilitas' => json_encode($request->fasilitas),
                'status' => $request->status ?? 'active',
            ];

            // Handle File Uploads
            if ($request->hasFile('header_image')) {
                // Delete old image
                if ($tempat->header_image) {
                    Storage::disk('public')->delete($tempat->header_image);
                }
                $data['header_image'] = $request->file('header_image')->store('tempat', 'public');
            }

            $tempat->update($data);

            return redirect()->route('admin.tempat.index')->with('success', 'Data tempat berhasil diperbarui');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error updating tempat: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal update data: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $tempat = Tempat::findOrFail($id);

            // Delete Associated Images
            if ($tempat->header_image) {
                Storage::disk('public')->delete($tempat->header_image);
            }

            // Note: If you implement multiple images (menu/atmosphere) in separate tables or columns,
            // make sure to delete them here as well. For now we only handle header_image.

            $tempat->delete();

            return redirect()->route('admin.tempat.index')->with('success', 'Data tempat berhasil dihapus');
        } catch (\Exception $e) {
             \Illuminate\Support\Facades\Log::error('Error deleting tempat: ' . $e->getMessage());
             return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
