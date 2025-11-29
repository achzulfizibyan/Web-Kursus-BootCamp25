<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Keahlian;

class KeahlianSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_keahlian' => 'Web Developer'],
            ['nama_keahlian' => 'Mobile Developer'],
            ['nama_keahlian' => 'UI/UX Designer'],
            ['nama_keahlian' => 'Graphic Designer'],
            ['nama_keahlian' => 'Data Analyst'],
        ];

        Keahlian::insert($data);
    }
}
