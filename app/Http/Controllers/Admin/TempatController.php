<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tempat;
use App\Models\TempatGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class TempatController extends Controller
{
    public function index(Request $request)
    {
        $query = Tempat::with('galleries');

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

    private function getCoordinates($address, $name = '')
    {
        $client = new \GuzzleHttp\Client();
        
        // Strategies to try
        $queries = [];
        $queries[] = $address; // 1. Full Address
        if($name) $queries[] = "$name, Pekanbaru"; // 2. Name + City
        
        // 3. Extract Street Name + City
        if (preg_match('/(Jl\.|Jalan)\s+[^,]+/', $address, $matches)) {
            $queries[] = $matches[0] . ", Pekanbaru";
        }

        foreach ($queries as $q) {
            try {
                $response = $client->request('GET', 'https://nominatim.openstreetmap.org/search', [
                    'query' => ['q' => $q, 'format' => 'json', 'limit' => 1],
                    'headers' => ['User-Agent' => 'HangSpot-App/1.0']
                ]);

                $data = json_decode($response->getBody(), true);
                if (!empty($data)) {
                    return [
                        'latitude' => $data[0]['lat'],
                        'longitude' => $data[0]['lon']
                    ];
                }
            } catch (\Exception $e) {
                Log::error('Geocoding error for ' . $q . ': ' . $e->getMessage());
            }
            sleep(1); // Anti-rate limit
        }

        // 4. FALLBACK: Pekanbaru City Center (with slight jitter to avoid stacking)
        // Ensures distance is always calculated (approx 0-10km usually)
        return [
            'latitude' => 0.5071 + (rand(-50,50)/10000),
            'longitude' => 101.4478 + (rand(-50,50)/10000)
        ];
    }


    public function store(Request $request)
    {
        // Upload header
        if ($request->hasFile('header_image')) {
            $header = $request->file('header_image')->store('tempat', 'public');
        } else {
            $header = null;
        }

        // Get Coordinates (Auto with robust Fallback)
        $coords = $this->getCoordinates($request->alamat, $request->nama);

        $tempat = Tempat::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi,
            'jam_buka' => $request->jam_buka,
            'jam_tutup' => $request->jam_tutup,
            'kategori_id' => $request->kategori_id,
            'fasilitas' => json_encode($request->fasilitas),
            'header_image' => $header,
            'status' => $request->status ?? 'active',
            'latitude' => $coords['latitude'],
            'longitude' => $coords['longitude']
        ]);

        // Handle Menu Images
        if ($request->hasFile('menu_images')) {
            foreach($request->file('menu_images') as $file) {
                $path = $file->store('tempat/menu', 'public');
                TempatGambar::create([
                    'tempat_id' => $tempat->id,
                    'jenis' => 'menu',
                    'path' => $path
                ]);
            }
        }

        // Handle Atmosphere Images
        if ($request->hasFile('atmosphere_images')) {
            foreach($request->file('atmosphere_images') as $file) {
                $path = $file->store('tempat/suasana', 'public');
                TempatGambar::create([
                    'tempat_id' => $tempat->id,
                    'jenis' => 'suasana',
                    'path' => $path
                ]);
            }
        }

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

            // Update coords if address changed or currently null
            if ($request->alamat != $tempat->alamat || !$tempat->latitude) {
                 $coords = $this->getCoordinates($request->alamat, $request->nama);
                 $data['latitude'] = $coords['latitude'];
                 $data['longitude'] = $coords['longitude'];
            }

            // Handle File Uploads (Header)
            if ($request->hasFile('header_image')) {
                // Delete old image
                if ($tempat->header_image) {
                    Storage::disk('public')->delete($tempat->header_image);
                }
                $data['header_image'] = $request->file('header_image')->store('tempat', 'public');
            }

            $tempat->update($data);

            // Handle Menu Images (Append)
            if ($request->hasFile('menu_images')) {
                foreach($request->file('menu_images') as $file) {
                    $path = $file->store('tempat/menu', 'public');
                    TempatGambar::create([
                        'tempat_id' => $tempat->id,
                        'jenis' => 'menu',
                        'path' => $path
                    ]);
                }
            }

            // Handle Atmosphere Images (Append)
            if ($request->hasFile('atmosphere_images')) {
                foreach($request->file('atmosphere_images') as $file) {
                    $path = $file->store('tempat/suasana', 'public');
                    TempatGambar::create([
                        'tempat_id' => $tempat->id,
                        'jenis' => 'suasana',
                        'path' => $path
                    ]);
                }
            }

            return redirect()->route('admin.tempat.index')->with('success', 'Data tempat berhasil diperbarui');

        } catch (\Exception $e) {
            Log::error('Error updating tempat: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal update data: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $tempat = Tempat::with('galleries')->findOrFail($id);

            // Delete Header Image
            if ($tempat->header_image) {
                Storage::disk('public')->delete($tempat->header_image);
            }

            // Delete Gallery Images
            foreach($tempat->galleries as $gallery) {
                if ($gallery->path) {
                    Storage::disk('public')->delete($gallery->path);
                }
                $gallery->delete();
            }

            $tempat->delete();

            return redirect()->route('admin.tempat.index')->with('success', 'Data tempat berhasil dihapus');
        } catch (\Exception $e) {
             Log::error('Error deleting tempat: ' . $e->getMessage());
             return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
