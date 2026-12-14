<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminArtikelController extends Controller
{
    // ... method index, create, store, edit, update, destroy tetap sama ...

    /**
     * Mengekspor daftar artikel ke file PDF menggunakan DomPDF.
     */
    public function exportPdf()
    {
        $daftarArtikel = Artikel::latest()->get();

        foreach ($daftarArtikel as $artikel) {
            $artikel->setAttribute('pdf_gambar', $this->gambarForPdf($artikel->gambar));
        }

        $pdf = Pdf::loadView('admin.artikel.pdf', compact('daftarArtikel'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-artikel.pdf');
        // Jika ingin langsung download, ganti jadi:
        // return $pdf->download('laporan-artikel.pdf');
    }
}