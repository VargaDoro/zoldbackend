<?php

namespace Database\Seeders;

use App\Models\Bejegyzes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BejegyzesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Bejegyzes::create(['tevekenyseg_id' => 1, 'osztaly_nev' => '1A', 'allapot' => 'elfogadva']);
    }
}
