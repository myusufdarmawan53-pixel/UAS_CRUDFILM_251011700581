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
    /**
     * Mengekspor daftar artikel ke file PDF menggunakan DomPDF.
     */
    public function exportPdf()
    {
        // Export pertama membuat cache thumbnail untuk semua gambar, jadi beri waktu lebih longgar.
        set_time_limit(120);

        $daftarArtikel = Artikel::latest()->get();

        foreach ($daftarArtikel as $artikel) {
            $artikel->setAttribute('pdf_gambar', $this->gambarForPdf($artikel->gambar));
        }

        $pdf = Pdf::loadView('admin.artikel.pdf', compact('daftarArtikel'))
            ->setPaper('a4', 'landscape')
            ->setOption(['isRemoteEnabled' => false]);

        // Langsung download file PDF
        return $pdf->download('laporan-artikel-pustakafilm.pdf');

        // Jika ingin preview di browser / new tab, ganti baris di atas menjadi:
        // return $pdf->stream('laporan-artikel-pustakafilm.pdf');
    }

    /**
     * Menampilkan daftar seluruh artikel pada halaman Admin (DataTables).
     */
    public function index(): View
    {
        $daftarArtikel = Artikel::latest()->get();

        return view('admin.artikel.index', compact('daftarArtikel'));
    }

    /**
     * Menampilkan halaman form tambah artikel baru.
     */
    public function create(): View
    {
        $kategoriOptions = Artikel::KATEGORI_OPTIONS;

        return view('admin.artikel.create', compact('kategoriOptions'));
    }

    /**
     * Menyimpan artikel baru ke database beserta upload gambar opsional (maks. 12 MB).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'judul' => ['required', 'string', 'max:255'],
                'kategori' => ['required', Rule::in(Artikel::KATEGORI_OPTIONS)],
                'isi' => ['required', 'string'],
                'penulis' => ['nullable', 'string', 'max:150'],
                'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:12288'],
            ],
            $this->validationMessages()
        );

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        $validated['penulis'] = $validated['penulis'] ?: (Auth::user()->name ?? 'Muhamad Yusuf Darmawan');

        Artikel::create($validated);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman form edit artikel.
     */
    public function edit(Artikel $artikel): View
    {
        $kategoriOptions = Artikel::KATEGORI_OPTIONS;

        return view('admin.artikel.edit', compact('artikel', 'kategoriOptions'));
    }

    /**
     * Memperbarui artikel dan mengganti gambar jika diunggah file baru (maks. 12 MB).
     */
    public function update(Request $request, Artikel $artikel): RedirectResponse
    {
        $validated = $request->validate(
            [
                'judul' => ['required', 'string', 'max:255'],
                'kategori' => ['required', Rule::in(Artikel::KATEGORI_OPTIONS)],
                'isi' => ['required', 'string'],
                'penulis' => ['nullable', 'string', 'max:150'],
                'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:12288'],
            ],
            $this->validationMessages()
        );

        if ($request->hasFile('gambar')) {
            if (! empty($artikel->gambar) && Storage::disk('public')->exists($artikel->gambar)) {
                Storage::disk('public')->delete($artikel->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('artikel', 'public');
        } else {
            unset($validated['gambar']);
        }

        $validated['penulis'] = $validated['penulis'] ?: $artikel->penulis;

        $artikel->update($validated);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Menghapus artikel beserta gambarnya jika ada.
     */
    public function destroy(Artikel $artikel): RedirectResponse
    {
        if (! empty($artikel->gambar) && Storage::disk('public')->exists($artikel->gambar)) {
            Storage::disk('public')->delete($artikel->gambar);
        }

        $artikel->delete();

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * Menyiapkan path gambar lokal agar aman dirender oleh DomPDF.
     */
    private function gambarForPdf(?string $gambar): ?string
    {
        if (empty($gambar)) {
            return null;
        }

        $cleanPath = preg_replace('#^(storage/|public/)#', '', ltrim($gambar, '/'));

        $publicStoragePath = public_path('storage/' . $cleanPath);
        if (is_file($publicStoragePath)) {
            return $publicStoragePath;
        }

        $directPublicPath = public_path($cleanPath);
        if (is_file($directPublicPath)) {
            return $directPublicPath;
        }

        return null;
    }
 //    *
 //    * @return array<string, string>
  //   */
    private function validationMessages(): array
    {
        return [
            'judul.required' => 'Judul artikel wajib diisi.',
            'kategori.required' => 'Kategori artikel wajib dipilih.',
            'kategori.in' => 'Kategori artikel tidak valid.',
            'isi.required' => 'Isi artikel wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 12 MB.',
        ];
    }
}