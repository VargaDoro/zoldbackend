<?php

namespace Database\Seeders;

use App\Models\Tevekenyseg;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TevekenysegSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tevekenyseg::create(['tevekenyseg_nev' => 'kerékpárral jöttem iskolába', 'pontszam' => 10]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'rollerrel jöttem iskolába', 'pontszam' => 5]); 
        Tevekenyseg::create(['tevekenyseg_nev' => '10 km-t gyalogoltam buszozás helyett', 'pontszam' => 10]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'ültettem fát', 'pontszam' => 5]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'ültettem virágot', 'pontszam' => 10]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'ültettem egyéb növényt', 'pontszam' => 5]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'kevesebb vizet használtam a fürdéshez', 'pontszam' => 10]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'összeszedtem a szemetet közterületen vagy erdőben', 'pontszam' => 5]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'tartós szatyorba vásároltam nem nylonba', 'pontszam' => 10]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'nem használtam egyszer használatos műanyagot', 'pontszam' => 5]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'tartós csomagolású terméket vásároltam', 'pontszam' => 10]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'környezetbarát csomagolású terméket vásároltam', 'pontszam' => 5]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'kevesebb húst ettem a héten', 'pontszam' => 10]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'ökológiai gazdaságból származó élelmiszert vettem', 'pontszam' => 5]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'kirándultam vagy szabadban töltöttem időt', 'pontszam' => 10]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'kevesebb ruhát vagy terméket vásároltam', 'pontszam' => 5]); 
        Tevekenyseg::create(['tevekenyseg_nev' => 'önkénteskedtem zöld szervezetnél', 'pontszam' => 10]); 
    }
}
