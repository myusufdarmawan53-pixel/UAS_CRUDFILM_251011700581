<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FilmController extends Controller
{
    /**
     * Menampilkan daftar seluruh data film pada halaman Dashboard Admin (DataTables).
     */
    public function index(): View
    {
        $films = Film::latest()->get();

        $stats = [
            'total' => $films->count(),
            'hits' => $films->where('status_tayang', 'hits')->count(),
            'unggulan' => $films->where('status_tayang', 'unggulan')->count(),
            'tayang' => $films->where('status_tayang', 'tayang')->count(),
            'segera' => $films->where('status_tayang', 'segera')->count(),
        ];

        return view('admin.films.index', compact('films', 'stats'));
    }

    /**
     * Menampilkan formulir tambah data film baru (dengan pilihan Genre terstruktur).
     */
    public function create(): View
    {
        $statusOptions = Film::STATUS_OPTIONS;
        $genreOptions = Film::GENRE_OPTIONS;
        $nextNumber = ((int) Film::max('id')) + 1;
        $suggestedId = 'FLM-'.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('admin.films.create', compact('statusOptions', 'genreOptions', 'suggestedId'));
    }

    /**
     * Memvalidasi dan menyimpan data film baru beserta upload poster ke storage publik (maks. 12 MB).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'id_film' => ['required', 'string', 'max:20', 'unique:films,id_film'],
                'gambar' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:12288'],
                'judul' => ['required', 'string', 'max:255'],
                'genre' => ['required', Rule::in(Film::GENRE_OPTIONS)],
                'sutradara' => ['required', 'string', 'max:150'],
                'tahun_rilis' => ['required', 'integer', 'min:1900', 'max:2100'],
                'status_tayang' => ['required', Rule::in(array_keys(Film::STATUS_OPTIONS))],
                'deskripsi' => ['nullable', 'string', 'max:5000'],
            ],
            $this->validationMessages()
        );

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('films', 'public');
        }

        $film = Film::create($validated);

        return redirect()
            ->route('admin.films.index')
            ->with('success', 'Data film "'.$film->judul.'" berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman detail informasi film secara lengkap.
     */
    public function show(Request $request, Film $film): View
    {
        [$backUrl, $backLabel] = $this->resolveBackTarget($request);

        return view('films.show', compact('film', 'backUrl', 'backLabel'));
    }

    /**
     * Menampilkan formulir edit data film (dengan pilihan Genre terstruktur).
     */
    public function edit(Film $film): View
    {
        $statusOptions = Film::STATUS_OPTIONS;
        $genreOptions = Film::GENRE_OPTIONS;

        return view('admin.films.edit', compact('film', 'statusOptions', 'genreOptions'));
    }

    /**
     * Memvalidasi dan memperbarui data film serta mengganti gambar poster bila diunggah (maks. 12 MB).
     */
    public function update(Request $request, Film $film): RedirectResponse
    {
        $validated = $request->validate(
            [
                'id_film' => [
                    'required',
                    'string',
                    'max:20',
                    Rule::unique('films', 'id_film')->ignore($film->id),
                ],
                'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:12288'],
                'judul' => ['required', 'string', 'max:255'],
                'genre' => ['required', Rule::in(Film::GENRE_OPTIONS)],
                'sutradara' => ['required', 'string', 'max:150'],
                'tahun_rilis' => ['required', 'integer', 'min:1900', 'max:2100'],
                'status_tayang' => ['required', Rule::in(array_keys(Film::STATUS_OPTIONS))],
                'deskripsi' => ['nullable', 'string', 'max:5000'],
            ],
            $this->validationMessages()
        );

        if ($request->hasFile('gambar')) {
            if (! empty($film->gambar) && Storage::disk('public')->exists($film->gambar)) {
                Storage::disk('public')->delete($film->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('films', 'public');
        } else {
            unset($validated['gambar']);
        }

        $film->update($validated);

        return redirect()
            ->route('admin.films.index')
            ->with('success', 'Data film "'.$film->judul.'" berhasil diperbarui.');
    }

    /**
     * Menghapus data film beserta file gambar poster dari storage publik.
     */
    public function destroy(Film $film): RedirectResponse
    {
        $judulFilm = $film->judul;

        if (! empty($film->gambar) && Storage::disk('public')->exists($film->gambar)) {
            Storage::disk('public')->delete($film->gambar);
        }

        $film->delete();

        return redirect()
            ->route('admin.films.index')
            ->with('success', 'Data film "'.$judulFilm.'" berhasil dihapus.');
    }

    /**
     * Export laporan seluruh data film ke PDF menggunakan DomPDF.
     *
     * Poster asli berukuran besar (hingga 2000x3000 px, PNG beralpha). DomPDF memproses PNG
     * beralpha dengan loop per-piksel di PHP, sehingga 21 poster asli hampir pasti timeout /
     * kehabisan memori. Karena itu PDF memakai thumbnail kecil (di-cache) berupa data URI.
     */
    public function exportPdf()
    {
        // Export pertama membuat cache thumbnail untuk semua poster, jadi beri waktu lebih longgar.
        set_time_limit(120);

        $films = Film::latest()->get();

        foreach ($films as $film) {
            $film->setAttribute('pdf_poster', $this->posterForPdf($film->gambar));
        }

        $pdf = Pdf::loadView('admin.films.pdf', compact('films'))
            ->setPaper('a4', 'landscape')
            ->setOption(['isRemoteEnabled' => false]);

        return $pdf->download('laporan-film-pustakafilm.pdf');
    }

    /**
     * Membuat (atau mengambil dari cache) thumbnail poster 90x120 px berformat JPEG
     * dalam bentuk data URI. Mengembalikan null bila poster tidak ada / GD tidak tersedia.
     */
    private function posterForPdf(?string $path): ?string
    {
        if (empty($path) || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        try {
            $publicDisk = Storage::disk('public');

            if (! $publicDisk->exists($path)) {
                return null;
            }

            $cacheDisk = Storage::disk('local');
            $cacheFile = 'pdf-thumbs/'.md5($path.'|'.$publicDisk->lastModified($path)).'.jpg';

            if ($cacheDisk->exists($cacheFile)) {
                return 'data:image/jpeg;base64,'.base64_encode($cacheDisk->get($cacheFile));
            }

            $source = @imagecreatefromstring($publicDisk->get($path));

            if ($source === false) {
                return null;
            }

            $targetW = 90;
            $targetH = 120; // rasio 3:4, sama dengan ukuran tampil di PDF (45x60 px)
            $srcW = imagesx($source);
            $srcH = imagesy($source);

            // Crop bagian tengah agar rasio 3:4 tanpa gambar menjadi gepeng.
            if (($srcW / $srcH) > ($targetW / $targetH)) {
                $cropH = $srcH;
                $cropW = (int) round($srcH * $targetW / $targetH);
            } else {
                $cropW = $srcW;
                $cropH = (int) round($srcW * $targetH / $targetW);
            }
            $cropX = (int) floor(($srcW - $cropW) / 2);
            $cropY = (int) floor(($srcH - $cropH) / 2);

            $thumb = imagecreatetruecolor($targetW, $targetH);
            imagefill($thumb, 0, 0, imagecolorallocate($thumb, 255, 255, 255)); // latar putih (ganti alpha)
            imagecopyresampled($thumb, $source, 0, 0, $cropX, $cropY, $targetW, $targetH, $cropW, $cropH);

            ob_start();
            imagejpeg($thumb, null, 80);
            $jpeg = (string) ob_get_clean();

            unset($source, $thumb);

            $cacheDisk->put($cacheFile, $jpeg);

            return 'data:image/jpeg;base64,'.base64_encode($jpeg);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    /**
     * Menentukan tujuan tombol "Kembali" pada halaman detail film berdasarkan asal pengunjung.
     * Hanya nilai whitelist yang diterima (bukan URL bebas) agar aman dari open redirect.
     *
     * @return array{0: string, 1: string} [url, label]
     */
    private function resolveBackTarget(Request $request): array
    {
        $user = $request->user();
        $from = $request->query('from');

        if ($from === 'admin' && $user && $user->isAdmin()) {
            return [route('admin.films.index'), 'Kembali ke Kelola Data Film'];
        }

        if ($from === 'user' && $user && ! $user->isAdmin()) {
            return [route('user.films'), 'Kembali ke Daftar Film'];
        }

        return [route('films.catalog'), 'Kembali ke Katalog Film'];
    }

    /**
     * Daftar pesan error validasi berbahasa Indonesia agar informatif bagi pengguna.
     *
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'id_film.required' => 'ID Film wajib diisi (contoh: FLM-001).',
            'id_film.unique' => 'ID Film tersebut sudah terdaftar, gunakan ID unik lainnya.',
            'id_film.max' => 'ID Film maksimal 20 karakter.',
            'gambar.required' => 'Poster atau gambar film wajib diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 12 MB.',
            'judul.required' => 'Judul film wajib diisi.',
            'genre.required' => 'Genre film wajib dipilih.',
            'genre.in' => 'Genre yang dipilih harus berasal dari daftar pilihan yang tersedia.',
            'sutradara.required' => 'Nama sutradara wajib diisi.',
            'tahun_rilis.required' => 'Tahun rilis wajib diisi.',
            'tahun_rilis.integer' => 'Tahun rilis harus berupa angka valid.',
            'tahun_rilis.min' => 'Tahun rilis minimal 1900.',
            'tahun_rilis.max' => 'Tahun rilis maksimal 2100.',
            'status_tayang.required' => 'Status tayang wajib dipilih.',
            'status_tayang.in' => 'Status tayang yang dipilih tidak valid.',
        ];
    }
}
