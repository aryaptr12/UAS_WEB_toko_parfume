<?php

namespace Database\Seeders;

use App\Models\Jasa;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ParfumSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['kategori' => 'Parfum Pria'],
            ['kategori' => 'Parfum Wanita'],
            ['kategori' => 'Unisex'],
            ['kategori' => 'Body Mist'],
        ];

        foreach ($kategoris as $k) {
            Kategori::firstOrCreate(['kategori' => $k['kategori']], $k);
        }

        $pria = Kategori::where('kategori', 'Parfum Pria')->first();
        $wanita = Kategori::where('kategori', 'Parfum Wanita')->first();
        $unisex = Kategori::where('kategori', 'Unisex')->first();

        $produks = [
            [
                'kode' => 'PRF00001', 'nama' => 'Noir Élégance', 'kategori_id' => $pria->id,
                'merk' => 'Laravel Parfum', 'jenis' => 'EDP', 'ukuran_ml' => 100,
                'harga_beli' => 450000, 'harga_jual' => 890000, 'diskon' => 10, 'stok' => 25,
                'deskripsi' => 'Aroma woody-spicy dengan sentuhan vanila dan amber. Maskulin, hangat, dan berkelas untuk malam istimewa.',
                'gambar' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=600&q=80',
            ],
            [
                'kode' => 'PRF00002', 'nama' => 'Velvet Rose', 'kategori_id' => $wanita->id,
                'merk' => 'Laravel Parfum', 'jenis' => 'EDP', 'ukuran_ml' => 75,
                'harga_beli' => 380000, 'harga_jual' => 750000, 'diskon' => 0, 'stok' => 40,
                'deskripsi' => 'Bunga mawar damask dipadukan peony dan musk lembut. Romantis dan feminin sepanjang hari.',
                'gambar' => 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?w=600&q=80',
            ],
            [
                'kode' => 'PRF00003', 'nama' => 'Golden Oud', 'kategori_id' => $unisex->id,
                'merk' => 'Maison Luxe', 'jenis' => 'Parfum', 'ukuran_ml' => 50,
                'harga_beli' => 1200000, 'harga_jual' => 2450000, 'diskon' => 5, 'stok' => 12,
                'deskripsi' => 'Oud murni dengan saffron dan kayu cedar. Kemewahan oriental yang memukau.',
                'gambar' => 'https://images.unsplash.com/photo-1615634260167-c8cdede054de?w=600&q=80',
            ],
            [
                'kode' => 'PRF00004', 'nama' => 'Citrus Bloom', 'kategori_id' => $wanita->id,
                'merk' => 'Laravel Parfum', 'jenis' => 'EDT', 'ukuran_ml' => 100,
                'harga_beli' => 280000, 'harga_jual' => 520000, 'diskon' => 15, 'stok' => 55,
                'deskripsi' => 'Jeruk bergamot segar berpadu bunga jasmine. Ringan dan ceria untuk siang hari.',
                'gambar' => 'https://images.unsplash.com/photo-1587017539504-67cfbddac569?w=600&q=80',
            ],
            [
                'kode' => 'PRF00005', 'nama' => 'Midnight Sage', 'kategori_id' => $pria->id,
                'merk' => 'Maison Luxe', 'jenis' => 'EDP', 'ukuran_ml' => 100,
                'harga_beli' => 520000, 'harga_jual' => 980000, 'diskon' => 0, 'stok' => 18,
                'deskripsi' => 'Aromatik herbal dengan lavender dan vetiver. Fresh namun berkarakter kuat.',
                'gambar' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?w=600&q=80',
            ],
            [
                'kode' => 'PRF00006', 'nama' => 'Pearl Musk', 'kategori_id' => $unisex->id,
                'merk' => 'Laravel Parfum', 'jenis' => 'EDT', 'ukuran_ml' => 75,
                'harga_beli' => 320000, 'harga_jual' => 620000, 'diskon' => 0, 'stok' => 30,
                'deskripsi' => 'Musk bersih dengan iris dan white tea. Minimalis dan sophisticated.',
                'gambar' => 'https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=600&q=80',
            ],
        ];

        foreach ($produks as $p) {
            Produk::firstOrCreate(['kode' => $p['kode']], $p);
        }

        Jasa::firstOrCreate(['nama' => 'Gift Wrapping Premium'], [
            'kategori_id' => $wanita->id, 'harga' => 75000,
        ]);
        Jasa::firstOrCreate(['nama' => 'Personal Scent Consultation'], [
            'kategori_id' => $unisex->id, 'harga' => 150000,
        ]);
    }
}
