<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Modules\Buku\Models\Buku;
use Modules\Peminjaman\Models\Peminjaman;
use Tests\TestCase;

class HmvcReactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['inertia.testing.ensure_pages_exist' => false]);
    }

    public function test_buku_catalog_is_an_inertia_page_available_to_authenticated_users(): void
    {
        Buku::factory()->create(['judul' => 'Belajar Laravel']);

        $this->actingAs(User::factory()->create())
            ->get('/bukus')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Buku/Index')
                ->where('canManage', false)
                ->has('buku.data', 1)
                ->where('buku.data.0.judul', 'Belajar Laravel'));
    }

    public function test_only_admins_can_open_the_book_creation_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/bukus/create')
            ->assertForbidden();

        $this->actingAs(User::factory()->admin()->create())
            ->get('/bukus/create')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Buku/Create'));
    }

    public function test_peminjaman_page_uses_inertia_and_its_ajax_data_endpoint_returns_json(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/peminjaman')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Peminjaman/Index')
                ->has('buku'));

        $this->getJson('/peminjaman/data')
            ->assertOk()
            ->assertExactJson([]);
    }

    public function test_peminjaman_ajax_crud_uploads_replaces_and_deletes_bukti(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->postJson('/peminjaman', [
            'nama_peminjam' => 'Ayu',
            'judul_buku' => 'Belajar Laravel',
            'tanggal_pinjam' => '2026-11-10',
            'tanggal_kembali' => '2026-11-17',
            'status' => 'Dipinjam',
            'bukti' => UploadedFile::fake()->create('bukti-lama.pdf', 100, 'application/pdf'),
        ])->assertOk()->assertJsonPath('success', 'Data peminjaman berhasil disimpan.');

        $peminjaman = Peminjaman::firstOrFail();
        $oldEvidence = $peminjaman->bukti;
        Storage::disk('public')->assertExists($oldEvidence);

        $this->postJson("/peminjaman/{$peminjaman->id}", [
            '_method' => 'PUT',
            'nama_peminjam' => 'Ayu',
            'judul_buku' => 'Belajar Laravel',
            'tanggal_pinjam' => '2026-11-10',
            'tanggal_kembali' => '2026-11-17',
            'status' => 'Dikembalikan',
            'bukti' => UploadedFile::fake()->create('bukti-baru.pdf', 100, 'application/pdf'),
        ])->assertOk()->assertJsonPath('success', 'Data peminjaman berhasil diperbarui.');

        $peminjaman->refresh();
        $this->assertSame('Dikembalikan', $peminjaman->status);
        $this->assertNotSame($oldEvidence, $peminjaman->bukti);
        Storage::disk('public')->assertMissing($oldEvidence);
        Storage::disk('public')->assertExists($peminjaman->bukti);

        $this->deleteJson("/peminjaman/{$peminjaman->id}")
            ->assertOk()
            ->assertJsonPath('success', 'Data peminjaman berhasil dihapus.');

        $this->assertDatabaseMissing('peminjamans', ['id' => $peminjaman->id]);
        Storage::disk('public')->assertMissing($peminjaman->bukti);
    }
}
