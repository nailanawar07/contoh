<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 300; $i++) {
            Pegawai::create([
                'nama_pegawai' => $faker->name(),
                'alamat' => $faker->address(),
                'umur' => $faker->numberBetween(18,30),
                'tgl_lahir' => $faker->date(),
                'gender' => $faker->randomElement(['cwo', 'cwe']),
            ]);
        }
    }
}
