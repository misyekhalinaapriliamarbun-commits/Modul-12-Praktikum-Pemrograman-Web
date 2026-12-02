<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Buku;
use App\Models\Kategori;

class AdminPatchTest extends TestCase
{
    public function test_admin_dapat_mengubah_buku_menggunakan_patch()
    {
        $admin = User::where('email', 'mahasiswa@example.test')->first();

        $this->assertNotNull($admin, 'Akun Admin tidak ditemukan.');

        $this->actingAs($admin);

        $kategori = Kategori::first();

        $this->assertNotNull($kategori, 'Kategori tidak ditemukan.');

        $buku = Buku::create([
            'kode' => 'BK998',
            'judul' => 'Buku Uji PATCH Admin',
            'kategori_id' => $kategori->id,
        ]);

        $response = $this->patch('/buku/' . $buku->id, [
            'kode' => 'BK998',
            'judul' => 'Buku Hasil PATCH Admin',
            'kategori_id' => $kategori->id,
        ]);

        $response->assertRedirect('/buku');

        $this->assertDatabaseHas('bukus', [
            'id' => $buku->id,
            'judul' => 'Buku Hasil PATCH Admin',
        ]);

        $buku->delete();
    }
}
