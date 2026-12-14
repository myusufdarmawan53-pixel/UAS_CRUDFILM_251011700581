<?php

namespace Tests\Feature;

use App\Models\Film;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FilmCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_and_public_pages_display_noirscreen_with_auth_navbar(): void
    {
        Film::factory()->create([
            'id_film' => 'FLM-101',
            'judul' => 'Bayangan Malam',
            'status_tayang' => 'hits',
        ]);
        Film::factory()->create([
            'id_film' => 'FLM-102',
            'judul' => 'Mocca Noir',
            'status_tayang' => 'unggulan',
        ]);
        Film::factory()->create([
            'id_film' => 'FLM-103',
            'judul' => 'Layar Emas',
            'status_tayang' => 'tayang',
        ]);
        Film::factory()->create([
            'id_film' => 'FLM-104',
            'judul' => 'Tirai Besok',
            'status_tayang' => 'segera',
        ]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('NoirScreen');
        $response->assertSee('Bayangan Malam');
        $response->assertSee('Film Unggulan');
        $response->assertSee('Sudah Tayang / Tersedia');
        $response->assertSee('Menarik, Terbaru & Akan Segera Tayang');
        $response->assertSee('Tampilkan Lebih Banyak Lagi');
        $response->assertSee('Dashboard');
        $response->assertSee('Login');

        $this->get(route('films.catalog', ['status' => 'tayang', 'q' => 'Layar']))
            ->assertStatus(200)
            ->assertSee('Layar Emas');

        $this->get(route('about'))
            ->assertStatus(200)
            ->assertSee('NoirScreen');
    }

    public function test_web_login_generates_sanctum_token_and_separates_admin_and_user_dashboards(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@noirscreen.com',
            'password' => Hash::make('admin'),
        ]);

        $user = User::factory()->create([
            'email' => 'user@noirscreen.com',
            'password' => Hash::make('user'),
            'role' => 'user',
        ]);

        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.home'))->assertRedirect(route('login'));
        $this->get(route('user.dashboard'))->assertRedirect(route('login'));

        // Login sebagai Admin -> diarahkan ke /admin dengan session api_token dan tombol Logout di navbar
        $adminLogin = $this->post(route('login.action'), [
            'email' => 'admin@noirscreen.com',
            'password' => 'admin',
        ]);

        $adminLogin->assertRedirect(route('admin.home'));
        $this->assertNotEmpty(session('api_token'));
        $this->assertSame(1, $admin->tokens()->where('name', 'web_auth_token')->count());

        $this->get(route('admin.home'))
            ->assertStatus(200)
            ->assertSee('Admin Dashboard')
            ->assertSee('Lihat Website');

        // Admin tidak diarahkan ke dashboard user biasa (dibatasi 403)
        $this->get(route('user.dashboard'))->assertStatus(403);

        // Navbar publik saat login menampilkan tombol Logout
        $this->get(route('home'))->assertSee('Logout');

        // Logout membersihkan session dan token
        $this->get(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertSame(0, $admin->tokens()->count());

        // Login sebagai User biasa -> diarahkan ke /user/dashboard dan diblokir dari /admin
        $userLogin = $this->post(route('login.action'), [
            'email' => 'user@noirscreen.com',
            'password' => 'user',
        ]);

        $userLogin->assertRedirect(route('user.dashboard'));
        $this->assertNotEmpty(session('api_token'));
        $this->assertSame(1, $user->tokens()->where('name', 'web_auth_token')->count());

        $this->get(route('user.dashboard'))
            ->assertStatus(200)
            ->assertSee('User Dashboard')
            ->assertSee('Lihat Website');

        $this->get(route('user.films'))->assertStatus(200);
        $this->get(route('user.profile'))->assertStatus(200);

        // User biasa dilarang mengakses dashboard & CRUD admin
        $this->get(route('admin.home'))->assertStatus(403);
        $this->get(route('admin.films.index'))->assertStatus(403);
        $this->get(route('admin.users.index'))->assertStatus(403);
    }

    public function test_admin_film_crud_and_validation_work_without_popups(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->get(route('admin.films.create'))
            ->assertStatus(200)
            ->assertSee('Tambah Data Film');

        $this->post(route('admin.films.store'), [])
            ->assertSessionHasErrors([
                'id_film',
                'gambar',
                'judul',
                'genre',
                'sutradara',
                'tahun_rilis',
                'status_tayang',
            ]);

        $file = UploadedFile::fake()->image('poster.jpg', 600, 800);

        $storeResponse = $this->post(route('admin.films.store'), [
            'id_film' => 'FLM-401',
            'gambar' => $file,
            'judul' => 'Detektif Espresso',
            'genre' => 'Noir / Thriller',
            'sutradara' => 'Rama Wijaya',
            'tahun_rilis' => 2026,
            'status_tayang' => 'hits',
            'deskripsi' => 'Kasus misterius di kedai kopi klasik.',
        ]);

        $storeResponse->assertRedirect(route('admin.films.index'));
        $storeResponse->assertSessionHas('success');

        $film = Film::where('id_film', 'FLM-401')->firstOrFail();
        Storage::disk('public')->assertExists($film->gambar);

        $this->get(route('films.show', $film))
            ->assertStatus(200)
            ->assertSee('Detektif Espresso');

        $this->get(route('admin.films.edit', $film))
            ->assertStatus(200)
            ->assertSee('Detektif Espresso');

        $oldPath = $film->gambar;
        $newFile = UploadedFile::fake()->image('new-poster.png', 600, 800);

        $updateResponse = $this->put(route('admin.films.update', $film), [
            'id_film' => 'FLM-401',
            'gambar' => $newFile,
            'judul' => 'Detektif Espresso 2',
            'genre' => 'Drama / Noir',
            'sutradara' => 'Siti Nurbaya',
            'tahun_rilis' => 2026,
            'status_tayang' => 'unggulan',
            'deskripsi' => 'Deskripsi terbaru.',
        ]);

        $updateResponse->assertRedirect(route('admin.films.index'));
        $film->refresh();
        $this->assertSame('Detektif Espresso 2', $film->judul);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($film->gambar);

        $newPath = $film->gambar;

        $this->delete(route('admin.films.destroy', $film))
            ->assertRedirect(route('admin.films.index'));

        $this->assertDatabaseMissing('films', ['id' => $film->id]);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_admin_users_crud_and_sanctum_api_endpoints_enforce_roles(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin-api@noirscreen.com',
            'password' => Hash::make('secret123'),
        ]);
        $regularUser = User::factory()->create([
            'email' => 'user-api@noirscreen.com',
            'password' => Hash::make('secret123'),
            'role' => 'user',
        ]);

        // Login API menghasilkan Bearer token
        $apiLogin = $this->postJson('/api/login', [
            'email' => 'admin-api@noirscreen.com',
            'password' => 'secret123',
        ]);

        $apiLogin->assertStatus(200)->assertJsonStructure(['access_token', 'user']);
        $adminToken = $apiLogin->json('access_token');

        $userToken = $regularUser->createToken('test_user')->plainTextToken;

        // User biasa bisa baca /api/films tetapi diblokir dari /api/list-users
        $this->withToken($userToken)->getJson('/api/films')->assertStatus(200);
        $this->withToken($userToken)->getJson('/api/list-users')->assertStatus(403);

        // Reset in-memory guard cache antar token di dalam satu test case
        $this->app['auth']->forgetGuards();

        // Admin bisa akses /api/list-users dan CRUD user lewat halaman terpisah (tanpa modal)
        $this->withToken($adminToken)->getJson('/api/list-users')->assertStatus(200);

        $this->actingAs($admin);
        $this->get(route('admin.users.create'))->assertStatus(200);

        $this->post(route('admin.users.store'), [
            'name' => 'Member Baru',
            'email' => 'member@noirscreen.com',
            'password' => 'pass123',
            'phone' => '0811111111',
            'address' => 'Tangerang',
            'role' => 'user',
        ])->assertRedirect(route('admin.users.index'));

        $created = User::where('email', 'member@noirscreen.com')->firstOrFail();

        $this->get(route('admin.users.edit', $created))->assertStatus(200);
        $this->put(route('admin.users.update', $created), [
            'name' => 'Member Updated',
            'email' => 'member@noirscreen.com',
            'phone' => '0822222222',
            'address' => 'Jakarta',
            'role' => 'user',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertSame('Member Updated', $created->fresh()->name);
    }
}
