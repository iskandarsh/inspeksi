<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Kategori::create([
            'slug' => 'wilayah-darat',
            'nama_kategori' => 'Wilayah Darat',
        ]);

        Kategori::create([
            'slug' => 'wilayah-udara',
            'nama_kategori' => 'Wilayah Udara',
        ]);
    }
}
