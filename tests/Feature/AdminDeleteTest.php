<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Buku;
use App\Models\Kategori;

class AdminDeleteTest extends TestCase
{
    public function test_admin_dapat_menghapus_buku()
    {
        $admin = User::where('email', 'mahasiswa@example.test')->first();

        $this->assertNotNull($admin, 'Akun Admin tidak ditemukan.');

        $this->actingAs($admin);

        $kategori = Kategori::first();

        $this->assertNotNull($kategori, 'Kategori tidak ditemukan.');

        $buku = Buku::create([
            'kode' => 'BK999',
            'judul' => 'Buku Uji Hapus Admin',
            'kategori_id' => $kategori->id,
        ]);

        $response = $this->delete('/buku/' . $buku->id);

        $response->assertRedirect('/buku');

        $this->assertDatabaseMissing('bukus', [
            'id' => $buku->id,
        ]);
    }
}
