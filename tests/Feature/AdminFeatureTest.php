<?php

namespace Tests\Feature;

use App\Models\BeritaTrending;
use App\Models\MasterBahan;
use App\Models\MasterKategori;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminFeatureTest extends TestCase
{
    private User $admin;
    private User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        Schema::dropIfExists('master_bahan');
        Schema::dropIfExists('master_kategori');
        Schema::dropIfExists('berita_trending');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->integer('id_user', true);
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->string('email', 100);
            $table->string('kategori_mhs', 50)->nullable();
            $table->string('foto_profil')->nullable()->default('default.png');
            $table->text('deskripsi')->nullable();
            $table->string('hobi')->nullable();
            $table->string('role')->nullable()->default('user');
            $table->rememberToken();
        });

        Schema::create('berita_trending', function (Blueprint $table) {
            $table->integer('id_berita', true);
            $table->string('judul', 150);
            $table->string('gambar_url')->nullable();
            $table->string('link_tujuan');
            $table->integer('views')->nullable()->default(0);
        });

        Schema::create('master_kategori', function (Blueprint $table) {
            $table->integer('id_kategori', true);
            $table->string('nama_kategori', 100)->unique();
        });

        Schema::create('master_bahan', function (Blueprint $table) {
            $table->integer('id_bahan', true);
            $table->integer('id_kategori');
            $table->string('nama_bahan', 150);
            $table->string('satuan_terkecil', 50);
            $table->integer('harga_estimasi');
        });

        $this->admin = User::create([
            'username' => 'admin_test',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->regularUser = User::create([
            'username' => 'user_test',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }

    public function test_guest_is_redirected_from_admin_routes(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee(route('register'))
            ->assertSee('Daftar sekarang');

        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/berita')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
        $this->get('/admin/master-bahan')->assertRedirect('/login');
        $this->get('/admin/master-kategori')->assertRedirect('/login');
    }

    public function test_non_admin_user_gets_forbidden_on_admin_routes(): void
    {
        $this->actingAs($this->regularUser)->get('/admin')->assertForbidden();
        $this->actingAs($this->regularUser)->get('/admin/berita')->assertForbidden();
        $this->actingAs($this->regularUser)->get('/admin/users')->assertForbidden();
        $this->actingAs($this->regularUser)->get('/admin/master-bahan')->assertForbidden();
        $this->actingAs($this->regularUser)->get('/admin/master-kategori')->assertForbidden();
    }

    public function test_admin_can_view_dashboard(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Selamat Datang, Admin!')
            ->assertSee('Total Berita')
            ->assertSee('Total User');
    }

    public function test_admin_can_crud_berita(): void
    {
        $this->actingAs($this->admin);

        // Create
        $this->post('/admin/berita', [
            'judul' => 'Tips Masak Hemat Anak Kos',
            'gambar_url' => 'https://example.com/img.jpg',
            'link_tujuan' => 'https://example.com/artikel',
            'views' => 120,
        ])->assertRedirect('/admin/berita');

        $berita = BeritaTrending::firstOrFail();
        $this->assertSame('Tips Masak Hemat Anak Kos', $berita->judul);

        // Index & Search
        $this->get('/admin/berita?q=Hemat')
            ->assertOk()
            ->assertSee('Tips Masak Hemat Anak Kos');

        // Update
        $this->put("/admin/berita/{$berita->id_berita}", [
            'judul' => 'Tips Masak Super Hemat',
            'gambar_url' => '',
            'link_tujuan' => 'https://example.com/artikel-2',
            'views' => 250,
        ])->assertRedirect('/admin/berita');

        $this->assertSame('Tips Masak Super Hemat', $berita->fresh()->judul);
        $this->assertSame(250, $berita->fresh()->views);

        // Delete
        $this->delete("/admin/berita/{$berita->id_berita}")->assertRedirect();
        $this->assertDatabaseCount('berita_trending', 0);
    }

    public function test_admin_can_crud_users_and_cannot_delete_or_demote_self(): void
    {
        $this->actingAs($this->admin);

        // Create user
        $this->post('/admin/users', [
            'username' => 'budi_baru',
            'email' => 'budi@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'user',
            'kategori_mhs' => 'Anak Kos',
        ])->assertRedirect('/admin/users');

        $budi = User::where('username', 'budi_baru')->firstOrFail();
        $this->assertSame('user', $budi->role);

        // Update user role without changing password
        $this->put("/admin/users/{$budi->id_user}", [
            'username' => 'budi_admin',
            'email' => 'budi@example.com',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'admin',
            'kategori_mhs' => 'Anak Kos',
        ])->assertRedirect('/admin/users');

        $this->assertSame('admin', $budi->fresh()->role);
        $this->assertSame('budi_admin', $budi->fresh()->username);

        // Cannot demote self
        $this->put("/admin/users/{$this->admin->id_user}", [
            'username' => $this->admin->username,
            'email' => $this->admin->email,
            'role' => 'user',
        ])->assertRedirect();
        $this->assertSame('admin', $this->admin->fresh()->role);

        // Cannot delete self
        $this->delete("/admin/users/{$this->admin->id_user}")->assertRedirect();
        $this->assertNotNull(User::find($this->admin->id_user));

        // Can delete other user
        $this->delete("/admin/users/{$budi->id_user}")->assertRedirect();
        $this->assertNull(User::find($budi->id_user));
    }

    public function test_admin_can_crud_master_kategori_and_master_bahan(): void
    {
        $this->actingAs($this->admin);

        // Create Kategori
        $this->post('/admin/master-kategori', [
            'nama_kategori' => 'Sayuran',
        ])->assertRedirect('/admin/master-kategori');

        $kategori = MasterKategori::firstOrFail();
        $this->assertSame('Sayuran', $kategori->nama_kategori);

        // Update Kategori
        $this->put("/admin/master-kategori/{$kategori->id_kategori}", [
            'nama_kategori' => 'Sayuran Segar',
        ])->assertRedirect('/admin/master-kategori');
        $this->assertSame('Sayuran Segar', $kategori->fresh()->nama_kategori);

        // Create Bahan
        $this->post('/admin/master-bahan', [
            'id_kategori' => $kategori->id_kategori,
            'nama_bahan' => 'Bayam',
            'satuan_terkecil' => 'ikat',
            'harga_estimasi' => 3000,
        ])->assertRedirect('/admin/master-bahan');

        $bahan = MasterBahan::firstOrFail();
        $this->assertSame('Bayam', $bahan->nama_bahan);

        // Update Bahan
        $this->put("/admin/master-bahan/{$bahan->id_bahan}", [
            'id_kategori' => $kategori->id_kategori,
            'nama_bahan' => 'Bayam Merah',
            'satuan_terkecil' => 'ikat',
            'harga_estimasi' => 4500,
        ])->assertRedirect('/admin/master-bahan');
        $this->assertSame('Bayam Merah', $bahan->fresh()->nama_bahan);
        $this->assertSame(4500, $bahan->fresh()->harga_estimasi);

        // Delete Bahan & Kategori
        $this->delete("/admin/master-bahan/{$bahan->id_bahan}")->assertRedirect();
        $this->assertDatabaseCount('master_bahan', 0);

        $this->delete("/admin/master-kategori/{$kategori->id_kategori}")->assertRedirect();
        $this->assertDatabaseCount('master_kategori', 0);
    }
}
