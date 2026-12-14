<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class FilmApiController extends Controller
{
    /**
     * Mengambil seluruh daftar data film untuk API (DataTables AJAX / Postman).
     */
    public function index(): JsonResponse
    {
        $films = Film::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Data film berhasil diambil.',
            'data' => $films,
        ]);
    }

    /**
     * Menyimpan film baru melalui API Sanctum (khusus admin).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_film' => ['required', 'string', 'max:20', 'unique:films,id_film'],
            'gambar' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:12288'],
            'judul' => ['required', 'string', 'max:255'],
            'genre' => ['required', Rule::in(Film::GENRE_OPTIONS)],
            'sutradara' => ['required', 'string', 'max:150'],
            'tahun_rilis' => ['required', 'integer', 'min:1900', 'max:2100'],
            'status_tayang' => ['required', Rule::in(array_keys(Film::STATUS_OPTIONS))],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('films', 'public');
        }

        $film = Film::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data film berhasil ditambahkan.',
            'data' => $film,
        ], 201);
    }

    /**
     * Menampilkan detail 1 film melalui API.
     */
    public function show(Film $film): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail film berhasil diambil.',
            'data' => $film,
        ]);
    }

    /**
     * Memperbarui data film melalui API Sanctum (khusus admin).
     */
    public function update(Request $request, Film $film): JsonResponse
    {
        $validated = $request->validate([
            'id_film' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('films', 'id_film')->ignore($film->id)],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:12288'],
            'judul' => ['sometimes', 'required', 'string', 'max:255'],
            'genre' => ['sometimes', 'required', Rule::in(Film::GENRE_OPTIONS)],
            'sutradara' => ['sometimes', 'required', 'string', 'max:150'],
            'tahun_rilis' => ['sometimes', 'required', 'integer', 'min:1900', 'max:2100'],
            'status_tayang' => ['sometimes', 'required', Rule::in(array_keys(Film::STATUS_OPTIONS))],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
        ]);

        if ($request->hasFile('gambar')) {
            if (! empty($film->gambar) && Storage::disk('public')->exists($film->gambar)) {
                Storage::disk('public')->delete($film->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('films', 'public');
        } else {
            unset($validated['gambar']);
        }

        $film->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data film berhasil diperbarui.',
            'data' => $film,
        ]);
    }

    /**
     * Menghapus film beserta gambarnya melalui API Sanctum (khusus admin).
     */
    public function destroy(Film $film): JsonResponse
    {
        if (! empty($film->gambar) && Storage::disk('public')->exists($film->gambar)) {
            Storage::disk('public')->delete($film->gambar);
        }

        $film->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data film berhasil dihapus.',
        ]);
    }
}
