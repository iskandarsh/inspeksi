<?php

namespace Database\Seeders;

use App\Models\Daerah;
use Illuminate\Database\Seeder;

class DaerahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Daerah::create([
            'kategori_id' => 1,
            'nama_daerah' => 'Terminal Penumpang',
        ]);
        Daerah::create([
            'kategori_id' => 1,
            'nama_daerah' => 'Terminal Kargo',
        ]);
        Daerah::create([
            'kategori_id' => 1,
            'nama_daerah' => 'Gedung Teknik Operasi',
        ]);
        Daerah::create([
            'kategori_id' => 1,
            'nama_daerah' => 'Gedung power house',
        ]);
        Daerah::create([
            'kategori_id' => 1,
            'nama_daerah' => 'fitness center',
        ]);
        Daerah::create([
            'kategori_id' => 1,
            'nama_daerah' => 'Gedung alat-alat berat',
        ]);
        Daerah::create([
            'kategori_id' => 1,
            'nama_daerah' => 'kantor keamanan penerbangan',
        ]);
        Daerah::create([
            'kategori_id' => 1,
            'nama_daerah' => 'Gedung administrasi',
        ]);
        Daerah::create([
            'kategori_id' => 1,
            'nama_daerah' => 'Gedung PKP-PK',
        ]);
        Daerah::create([
            'kategori_id' => 1,
            'nama_daerah' => 'pagar perimeter',
        ]);
        Daerah::create([
            'kategori_id' => 2,
            'nama_daerah' => 'Runway',
        ]);
        Daerah::create([
            'kategori_id' => 2,
            'nama_daerah' => 'Taxiway A',
        ]);
        Daerah::create([
            'kategori_id' => 2,
            'nama_daerah' => 'Taxiway B',
        ]);
        Daerah::create([
            'kategori_id' => 2,
            'nama_daerah' => 'Taxiway C',
        ]);
        Daerah::create([
            'kategori_id' => 2,
            'nama_daerah' => 'Apron A',
        ]);
        Daerah::create([
            'kategori_id' => 2,
            'nama_daerah' => 'Apron B',
        ]);
        Daerah::create([
            'kategori_id' => 2,
            'nama_daerah' => 'Apron C',
        ]);
        Daerah::create([
            'kategori_id' => 2,
            'nama_daerah' => 'Turning Area',
        ]);
    }
}
