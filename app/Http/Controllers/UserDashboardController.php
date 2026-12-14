<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    /**
     * Menampilkan Dashboard khusus untuk pengguna biasa (role: user) dengan akses terbatas.
     */
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $totalFilm = Film::count();
        $totalHits = Film::where('status_tayang', 'hits')->count();
        $totalUnggulan = Film::where('status_tayang', 'unggulan')->count();
        $totalTayang = Film::where('status_tayang', 'tayang')->count();
        $latestFilms = Film::latest()->take(6)->get();

        return view('user.dashboard', compact(
            'user',
            'totalFilm',
            'totalHits',
            'totalUnggulan',
            'totalTayang',
            'latestFilms'
        ));
    }

    /**
     * Menampilkan daftar film (read-only dengan DataTables) pada Dashboard User.
     */
    public function films(): View
    {
        $films = Film::latest()->get();

        return view('user.films', compact('films'));
    }

    /**
     * Menampilkan halaman profil akun user yang sedang login.
     */
    public function profile(): View
    {
        /** @var User $user */
        $user = Auth::user();

        return view('user.profile', compact('user'));
    }

    /**
     * Memperbarui data profil akun user sendiri (tanpa izin mengubah role).
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'phone' => ['nullable', 'string', 'max:30'],
                'address' => ['nullable', 'string', 'max:255'],
                'password' => ['nullable', 'string', 'min:4', 'confirmed'],
            ],
            [
                'name.required' => 'Nama lengkap wajib diisi.',
                'password.min' => 'Password baru minimal 4 karakter.',
                'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            ]
        );

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('user.profile')
            ->with('success', 'Profil akun Anda berhasil diperbarui.');
    }
}
