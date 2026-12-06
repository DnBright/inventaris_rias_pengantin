<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_protected_routes_require_authentication(): void
    {
        $routes = [
            '/dashboard',
            '/kategori',
            '/barang',
            '/penyewa',
            '/transaksi',
            '/pengembalian',
            '/monitoring',
            '/riwayat-barang',
            '/laporan',
            '/scan-qr',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }
    }

    public function test_admin_can_login_with_username_and_logout(): void
    {
        $user = User::factory()->create([
            'nama' => 'Admin Test',
            'username' => 'admintest',
            'password' => Hash::make('rahasia123'),
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'username' => 'admintest',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();

        $this->post('/login', [
            'username' => 'admintest',
            'password' => 'rahasia123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
