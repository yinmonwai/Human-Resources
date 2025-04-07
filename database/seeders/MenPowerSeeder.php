<?php

namespace Database\Seeders;

use App\Models\MenPower;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class MenPowerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // public function run(): void
    // {
    //     //
    // }

    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        MenPower::truncate();
        Schema::enableForeignKeyConstraints();

        $columns = ['id', 'name'];
        $items = [
            [1, 'အမြဲတမ်းဝန်ထမ်းအင်အားစာရင်း'],
            [2, 'နေ့စားဝန်ထမ်းအင်အား'],  
        ];

        foreach ($items as $item) {
            MenPower::create(array_combine($columns, $item));
        }
    }
}
