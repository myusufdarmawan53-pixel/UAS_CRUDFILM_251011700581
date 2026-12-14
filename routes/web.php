<?php

use App\Http\Controllers\AdminArtikelController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserDashboardController;
use App\Models\Artikel;
use App\Models\Film;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ========================================================
// 1. AUTENTIKASI MANUAL
// ========================================================
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/actionlogin', [LoginController::class, 'login'])->name('login.action');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/logout', [LoginController::class, 'logout']);

// ========================================================
// 2. HALAMAN PUBLIK PUSTAKAFILM
// ========================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'catalog'])->name('films.catalog');
Route::get('/film', [HomeController::class, 'catalog']);
Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');
Route::get('/artikel', [HomeController::class, 'articles'])->name('articles.index');
Route::get('/artikel/{artikel}', [HomeController::class, 'articleDetail'])->name('articles.show');
Route::get('/profile', [HomeController::class, 'profile'])->name('profile');
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Pengarah otomatis Dashboard sesuai role (Admin -> /admin, User -> /user/dashboard)
Route::get('/dashboard', function () {
    /** @var User $user */
    $user = Auth::user();

    return $user->isAdmin()
        ? redirect()->route('admin.home')
        : redirect()->route('user.dashboard');
})->middleware('auth')->name('dashboard');

// ========================================================
// 3. DASHBOARD ADMIN (DILINDUNGI MIDDLEWARE 'auth' & 'role:admin')
// ========================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/', function () {
        $totalFilm = Film::count();
        $totalArtikel = Artikel::count();
        $totalHits = Film::where('status_tayang', 'hits')->count();
        $totalUsers = User::count();

        return view('admin.home', compact(
            'totalFilm',
            'totalArtikel',
            'totalHits',
            'totalUsers'
        ));
    })->name('home');

    // Export PDF Data Film (DomPDF) - HARUS di atas resource agar tidak bentrok dengan route {film}
    Route::get('/films/pdf', [FilmController::class, 'exportPdf'])->name('films.pdf');

    // Export PDF Data Artikel (DomPDF) - HARUS di atas resource agar tidak bentrok dengan route {artikel}
    Route::get('/artikel/pdf', [AdminArtikelController::class, 'exportPdf'])->name('artikel.pdf');

    // CRUD Data Film Bioskop (FilmController)
    Route::resource('films', FilmController::class)->except(['show']);

    // CRUD Artikel / Berita Film
    Route::resource('artikel', AdminArtikelController::class)->except(['show']);

    // CRUD Kelola Users 
    Route::resource('users', AdminUserController::class)->except(['show']);
});

// ========================================================
// 4. DASHBOARD USER (DILINDUNGI MIDDLEWARE 'auth' & 'role:user')
// ========================================================
Route::prefix('user')->name('user.')->middleware(['auth', 'role:user'])->group(function (): void {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/films', [UserDashboardController::class, 'films'])->name('films');
    Route::get('/profile', [UserDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserDashboardController::class, 'updateProfile'])->name('profile.update');
});
