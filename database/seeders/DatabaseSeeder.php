<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\SpecialtiesSeeder;
use Database\Seeders\PlansSeeder;
use Database\Seeders\AreasSeeder;



class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
        AreasSeeder::class,
        SpecialtiesSeeder::class,
        PlansSeeder::class,


    ]);
    }
}

