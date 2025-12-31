<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Item::create([
            'kode_barang' => 'LPT-001',
            'nama_barang' => 'Laptop Asus ROG',
            'kategori' => 'Elektronik',
            'deskripsi' => 'Laptop spek tinggi untuk desain dan multimedia',
            'stok' => 5,
            'gambar' => null, // dikosongkan (base64 nanti dari upload admin)
        ]);

        Item::create([
            'kode_barang' => 'PRJ-001',
            'nama_barang' => 'Proyektor Epson',
            'kategori' => 'Alat Presentasi',
            'deskripsi' => 'Proyektor HD untuk ruang rapat',
            'stok' => 2,
            'gambar' => null,
        ]);

        Item::create([
            'kode_barang' => 'KMR-001',
            'nama_barang' => 'Kamera Canon DSLR',
            'kategori' => 'Multimedia',
            'deskripsi' => 'Kamera untuk dokumentasi kegiatan',
            'stok' => 3,
            'gambar' => null,
        ]);
    }
}
