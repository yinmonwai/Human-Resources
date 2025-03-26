<?php

namespace Database\Seeders;

use App\Models\Office;
use App\Models\Section;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class OfficeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Office::truncate();
        Schema::enableForeignKeyConstraints();

        $columns = ['id', 'name'];
        $items = [
            [1, 'ရန်ကုန်'],
            [2, 'ရန်ကုန်တိုင်း'],
            [3, 'နေပြည်တော်'],
            [4, 'မန္တလေး'],
            [5, 'ရှမ်း'],
            [6, 'မွန်'],
            [7, 'ဧရာဝတီ'],
            [8, 'စစ်ကိုင်း'],
            [9, 'တနင်္သာရီ'],
            [10, 'ကရင်'],
            [11, 'ပဲခူး'],
            [12, 'မကွေး'],
            [13, 'ကယား'],
            [14, 'ကချင်'],
            [15, 'ရခိုင်'],
            [16, 'ချင်း'],
            
        ];

        foreach ($items as $item) {
            Office::create(array_combine($columns, $item));
        }
    }

    
}
