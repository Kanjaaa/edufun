<?php

namespace Database\Seeders;

use App\Models\Writer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WriterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Writer::create([
            'name' => 'Raka Putra Wicaksono',
            'specialist' => 'Spesialis Interactive Multimedia'
        ]);

        Writer::create([
            'name' => 'Bia Mecca Annisa',
            'specialist' => 'Spesialis Data Science'
        ]);

        Writer::create([
            'name' => 'Abi Firmansyah',
            'specialist' => 'Spesialis Network Security'
        ]);
    }
}
