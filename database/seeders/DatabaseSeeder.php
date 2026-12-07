<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Buku\Models\Buku;
use Modules\Peminjaman\Models\Peminjaman;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'admin@sipustaka.test',
            'password' => 'password',
        ]);

        User::factory()->create([
            'name' => 'Anggota Perpustakaan',
            'email' => 'user@sipustaka.test',
            'password' => 'password',
        ]);

        $buku = [
            ['Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 5],
            ['Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 3],
            ['Pemrograman Web dengan Laravel', 'Budi Raharjo', 'Informatika', 2023, 8],
            ['Basis Data Relasional', 'Abdul Kadir', 'Andi Offset', 2019, 6],
            ['Algoritma dan Struktur Data', 'Rinaldi Munir', 'Informatika', 2020, 4],
            ['Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 7],
            ['Atomic Habits', 'James Clear', 'Gramedia Pustaka Utama', 2019, 5],
            ['Rekayasa Perangkat Lunak', 'Rosa A. S.', 'Informatika', 2018, 2],
        ];

        foreach ($buku as [$judul, $penulis, $penerbit, $tahun, $stok]) {
            Buku::create([
                'judul' => $judul,
                'penulis' => $penulis,
                'penerbit' => $penerbit,
                'tahun_terbit' => $tahun,
                'stok' => $stok,
            ]);
        }

        $peminjaman = [
            ['Anggota Perpustakaan', 'Laskar Pelangi', '2026-11-01', '2026-11-08', 'Dipinjam'],
            ['Dewi Lestari', 'Atomic Habits', '2026-10-20', '2026-10-27', 'Dikembalikan'],
            ['Rizky Ramadhan', 'Basis Data Relasional', '2026-11-03', '2026-11-10', 'Dipinjam'],
        ];

        foreach ($peminjaman as [$nama, $judul, $pinjam, $kembali, $status]) {
            Peminjaman::create([
                'nama_peminjam' => $nama,
                'judul_buku' => $judul,
                'tanggal_pinjam' => $pinjam,
                'tanggal_kembali' => $kembali,
                'status' => $status,
            ]);
        }
    }
}
