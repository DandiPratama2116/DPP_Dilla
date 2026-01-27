<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categoryName = $request->input('category');

        $query = \App\Models\Tempat::with(['kategori', 'galleries']);

        if ($categoryName) {
            $query->whereHas('kategori', function($q) use ($categoryName) {
                $q->where('nama', $categoryName);
            });
        }

        // Search Logic
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $allPlaces = $query->get();

        // All filtered places
        $nearest = $allPlaces; 

        // Newest based on created_at or just id
        $newest = $allPlaces->sortByDesc('created_at');

        return view('user.home', [
            'nearest' => $nearest,
            'newest' => $newest,
            'category' => $categoryName
        ]);
    }

    public function contact()
    {
        return view('user.contact');
    }

    public function about()
    {
        return view('user.about');
    }

    public function detail($id)
    {
        $place = \App\Models\Tempat::with(['kategori', 'galleries'])->findOrFail($id);
        
        return view('user.detail', compact('place'));
    }
}
