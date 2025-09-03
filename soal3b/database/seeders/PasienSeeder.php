<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
    \DB::table('pasien')->insert([
        [
            'nama' => 'Budi',
            'usia' => 30,
            'alamat' => 'Jl. Melati No.3',
            'rumah_sakit_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'nama' => 'Siti',
            'usia' => 25,
            'alamat' => 'Jl. Kenanga No.4',
            'rumah_sakit_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
}

}
