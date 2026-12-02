<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PembacaAuthorizationTest extends TestCase
{
    protected function loginSebagaiPembaca()
    {
        $pembaca = User::where('email', 'pembaca@example.test')->first();

        $this->assertNotNull($pembaca, 'Akun Pembaca tidak ditemukan.');

        $this->actingAs($pembaca);
    }

    public function test_pembaca_ditolak_menambahkan_buku()
    {
        $this->loginSebagaiPembaca();

        $response = $this->post('/buku', [
            'kode' => 'BK999',
            'judul' => 'Buku Uji Pembaca',
            'kategori_id' => 1,
        ]);

        $response->assertStatus(403);
    }

    public function test_pembaca_ditolak_mengubah_buku()
    {
        $this->loginSebagaiPembaca();

        $response = $this->put('/buku/1', [
            'kode' => 'BK001',
            'judul' => 'Dasar PHP',
            'kategori_id' => 1,
        ]);

        $response->assertStatus(403);
    }

    public function test_pembaca_ditolak_menghapus_buku()
    {
        $this->loginSebagaiPembaca();

        $response = $this->delete('/buku/1');

        $response->assertStatus(403);
    }

    public function test_pembaca_ditolak_menggunakan_patch()
    {
    $this->loginSebagaiPembaca();

    $response = $this->patch('/buku/1', [
        'kode' => 'BK001',
        'judul' => 'Dasar PHP',
        'kategori_id' => 1,
    ]);

    $response->assertStatus(403);
    }
}
