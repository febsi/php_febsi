<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RumahSakitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
    \DB::table('rumah_sakit')->insert([
        [
            'nama_rumah_sakit' => 'RS Harapan Sehat',
            'alamat' => 'Jl. Merdeka No.1',
            'email' => 'rs1@test.com',
            'telepon' => '021111111',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'nama_rumah_sakit' => 'RS Kasih Ibu',
            'alamat' => 'Jl. Mawar No.2',
            'email' => 'rs2@test.com',
            'telepon' => '021222222',
            'created_at' => now(),
            'updated_at' => now(),
        ]
    ]);
}

}
