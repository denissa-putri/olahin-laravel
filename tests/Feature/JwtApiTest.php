<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class JwtApiTest extends TestCase
{
    private User $admin;
    private User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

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
            'username' => 'admin_jwt',
            'email' => 'admin_jwt@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
        ]);

        $this->regularUser = User::create([
            'username' => 'user_jwt',
            'email' => 'user_jwt@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'user',
        ]);
    }

    public function test_user_can_register_and_get_jwt_token(): void
    {
        $res = $this->postJson('/api/register', [
            'username' => 'new_user',
            'email' => 'new_user@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $res->assertCreated()
            ->assertJsonStructure(['token', 'token_type', 'expires_in', 'user' => ['id_user', 'username', 'email', 'role']]);

        $token = $res->json('token');

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('user.username', 'new_user');
    }

    public function test_login_me_refresh_and_logout_flow(): void
    {
        // Unauthenticated
        $this->getJson('/api/me')->assertUnauthorized();

        // Wrong password
        $this->postJson('/api/login', [
            'email' => 'user_jwt@example.com',
            'password' => 'wrong',
        ])->assertUnauthorized();

        // Login via username
        $login = $this->postJson('/api/login', [
            'username' => 'user_jwt',
            'password' => 'secret123',
        ])->assertOk();

        $token = $login->json('token');
        $this->assertNotEmpty($token);

        // Me
        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'user_jwt@example.com');

        // Refresh invalidates old token and returns new token
        $refresh = $this->withToken($token)
            ->postJson('/api/refresh')
            ->assertOk();

        $newToken = $refresh->json('token');
        $this->assertNotSame($token, $newToken);

        // Old token is now blacklisted
        $this->withToken($token)->getJson('/api/me')->assertUnauthorized();

        // New token works, then logout invalidates it
        $this->withToken($newToken)->postJson('/api/logout')->assertOk();
        $this->withToken($newToken)->getJson('/api/me')->assertUnauthorized();
    }

    public function test_non_admin_jwt_is_forbidden_from_admin_api(): void
    {
        $token = $this->postJson('/api/login', [
            'email' => 'user_jwt@example.com',
            'password' => 'secret123',
        ])->json('token');

        $this->withToken($token)->getJson('/api/admin/dashboard')->assertForbidden();
        $this->withToken($token)->getJson('/api/admin/berita')->assertForbidden();
        $this->withToken($token)->getJson('/api/admin/users')->assertForbidden();
        $this->withToken($token)->getJson('/api/admin/master-bahan')->assertForbidden();
        $this->withToken($token)->getJson('/api/admin/master-kategori')->assertForbidden();
    }

    public function test_admin_jwt_can_access_dashboard_and_crud_resources(): void
    {
        $token = $this->postJson('/api/login', [
            'email' => 'admin_jwt@example.com',
            'password' => 'secret123',
        ])->json('token');

        // Dashboard
        $this->withToken($token)
            ->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonStructure(['stats' => ['total_users', 'total_admin', 'total_berita', 'total_views', 'total_bahan', 'total_kategori']]);

        // Berita CRUD
        $beritaId = $this->withToken($token)->postJson('/api/admin/berita', [
            'judul' => 'Berita API',
            'link_tujuan' => 'https://example.com/api-news',
            'views' => 15,
        ])->assertCreated()->json('data.id_berita');

        $this->withToken($token)->putJson("/api/admin/berita/{$beritaId}", [
            'judul' => 'Berita API Updated',
            'link_tujuan' => 'https://example.com/api-news-2',
            'views' => 30,
        ])->assertOk()->assertJsonPath('data.judul', 'Berita API Updated');

        $this->withToken($token)->deleteJson("/api/admin/berita/{$beritaId}")->assertOk();

        // Kategori & Bahan CRUD
        $katId = $this->withToken($token)->postJson('/api/admin/master-kategori', [
            'nama_kategori' => 'Bumbu Dapur',
        ])->assertCreated()->json('data.id_kategori');

        $bahanId = $this->withToken($token)->postJson('/api/admin/master-bahan', [
            'id_kategori' => $katId,
            'nama_bahan' => 'Bawang Merah',
            'satuan_terkecil' => 'gr',
            'harga_estimasi' => 5000,
        ])->assertCreated()->json('data.id_bahan');

        $this->withToken($token)->deleteJson("/api/admin/master-bahan/{$bahanId}")->assertOk();
        $this->withToken($token)->deleteJson("/api/admin/master-kategori/{$katId}")->assertOk();

        // User CRUD
        $userId = $this->withToken($token)->postJson('/api/admin/users', [
            'username' => 'api_created_user',
            'email' => 'api_created@example.com',
            'password' => 'secret123',
            'role' => 'user',
        ])->assertCreated()->json('data.id_user');

        $this->withToken($token)->putJson("/api/admin/users/{$userId}", [
            'username' => 'api_created_admin',
            'email' => 'api_created@example.com',
            'role' => 'admin',
        ])->assertOk()->assertJsonPath('data.role', 'admin');

        $this->withToken($token)->deleteJson("/api/admin/users/{$userId}")->assertOk();
    }
}
