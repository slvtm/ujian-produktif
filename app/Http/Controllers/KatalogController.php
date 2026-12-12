<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with(['peminjaman' => function ($q) {
            $q->whereNotNull('ulasan')
              ->where('ulasan', '!=', '')
              ->with('user')
              ->latest();
        }]);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('judul', 'like', "%{$q}%")
                  ->orWhere('pengarang', 'like', "%{$q}%")
                  ->orWhere('kode_buku', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $bukus = $query->latest()->paginate(12);

        $kategoris = Buku::select('kategori')
            ->distinct()
            ->pluck('kategori')
            ->filter();

        return view('siswa.katalog', compact('bukus', 'kategoris'));
    }
}