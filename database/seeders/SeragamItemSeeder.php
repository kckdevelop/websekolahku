<?php

namespace Database\Seeders;

use App\Models\SeragamItem;
use Illuminate\Database\Seeder;

class SeragamItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama' => 'TC PUTIH NO.208',                'kategori' => 'Kain / Bahan',        'harga_standar' => 150000, 'harga_jumbo' => 190000, 'punya_ukuran' => false],
            ['nama' => 'DRILL KATUN ABU-ABU NO.286',     'kategori' => 'Kain / Bahan',        'harga_standar' => 165000, 'harga_jumbo' => 185000, 'punya_ukuran' => false],
            ['nama' => 'BATIK MUHAMMADIYAH',             'kategori' => 'Kain / Bahan',        'harga_standar' => 90000,  'harga_jumbo' => 115000, 'punya_ukuran' => false],
            ['nama' => 'DRILL HITAM',                    'kategori' => 'Kain / Bahan',        'harga_standar' => 97000,  'harga_jumbo' => 115000, 'punya_ukuran' => false],
            ['nama' => 'DRILL HW NO.585',                'kategori' => 'Kain / Bahan',        'harga_standar' => 125000, 'harga_jumbo' => 170000, 'punya_ukuran' => false],
            ['nama' => 'DRILL BIRU NO. 319',             'kategori' => 'Kain / Bahan',        'harga_standar' => 110000, 'harga_jumbo' => 125000, 'punya_ukuran' => false],
            ['nama' => '1 PAKET BED IPM',                'kategori' => 'Bed / Atribut',       'harga_standar' => 12000,  'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'PAKET BED HW',                   'kategori' => 'Bed / Atribut',       'harga_standar' => 12000,  'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'PAKET BED BATIK',                'kategori' => 'Bed / Atribut',       'harga_standar' => 10000,  'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'BED PAKET KOMPLIT ALL SERAGAM',  'kategori' => 'Bed / Atribut',       'harga_standar' => 90000,  'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'BED BENDERA',                    'kategori' => 'Bed / Atribut',       'harga_standar' => 2000,   'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'BED PELAJAR JOGJA',              'kategori' => 'Bed / Atribut',       'harga_standar' => 2500,   'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'BED MUSABA',                     'kategori' => 'Bed / Atribut',       'harga_standar' => 5000,   'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'BED IPM',                        'kategori' => 'Bed / Atribut',       'harga_standar' => 5000,   'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'BED QOBILAH',                    'kategori' => 'Bed / Atribut',       'harga_standar' => 3000,   'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'BED HW',                         'kategori' => 'Bed / Atribut',       'harga_standar' => 6000,   'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'BED MELATI',                     'kategori' => 'Bed / Atribut',       'harga_standar' => 3000,   'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'BED LOKASI',                     'kategori' => 'Bed / Atribut',       'harga_standar' => 3000,   'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'BED NAMA',                       'kategori' => 'Bed / Atribut',       'harga_standar' => 3000,   'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'BED KELAS',                      'kategori' => 'Bed / Atribut',       'harga_standar' => 3000,   'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'ONGKOS JAHIT IPM/BATIK 1 STEL',  'kategori' => 'Ongkos Jahit',        'harga_standar' => 130000, 'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'ONGKOS JAHIT HW',                'kategori' => 'Ongkos Jahit',        'harga_standar' => 160000, 'harga_jumbo' => null,   'punya_ukuran' => false],
            ['nama' => 'OLAH RAGA PENDEK 1 STEL',        'kategori' => 'Baju / Seragam Jadi', 'harga_standar' => 110000, 'harga_jumbo' => null,   'punya_ukuran' => true],
            ['nama' => 'OLAH RAGA PANJANG 1 STEL',       'kategori' => 'Baju / Seragam Jadi', 'harga_standar' => 120000, 'harga_jumbo' => null,   'punya_ukuran' => true],
            ['nama' => 'WEARPACK SEMUA JURUSAN',         'kategori' => 'Baju / Seragam Jadi', 'harga_standar' => 220000, 'harga_jumbo' => null,   'punya_ukuran' => true],
            ['nama' => 'JILBAB',                         'kategori' => 'Perlengkapan',        'harga_standar' => 50000,  'harga_jumbo' => null,   'punya_ukuran' => false],
        ];

        foreach ($items as $index => $item) {
            SeragamItem::updateOrCreate(
                ['nama' => $item['nama']],
                [
                    'kategori'       => $item['kategori'],
                    'harga_standar'  => $item['harga_standar'],
                    'harga_jumbo'    => $item['harga_jumbo'],
                    'punya_ukuran'   => $item['punya_ukuran'],
                    'pilihan_ukuran' => $item['punya_ukuran'] ? SeragamItem::DEFAULT_UKURAN : null,
                    'urutan'         => $index + 1,
                    'aktif'          => true,
                ]
            );
        }
    }
}

