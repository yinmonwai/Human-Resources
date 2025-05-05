<?php

namespace Database\Seeders;

use App\Models\DivisionRank;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DivisionRankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DivisionRank::truncate();
        Schema::enableForeignKeyConstraints();

        $columns = ['rank_id', 'division_id', 'allowed_qty'];
        $items = [];
            //

            $all = [
       //siman 
                [
                    '1', '4', '1', '3', '6', '10', '1', '2', '9', '3', '2', '3',
                    '6', '3', '6', '0', '1', '10', '2', '4', '6', '1'
                ] ,
                //yinn1
                [
                    '0' , '0' ,'1' ,'2','3','5','0','0','5','0','1','0','3','0','4','0','0','0','0','1','0','0'
                ],
                //yinn2
                [
                    '0' , '0' ,'1' ,'2','3','5','0','0','5','0','1','0','3','0','4','0','0','0','0','1','0','0'
                ],
                //yinn3
                [
                    '0' , '0' ,'1' ,'2','3','5','0','0','5','0','1','0','3','0','4','0','0','0','0','1','0','0'
                ],
                //yinn4

              [
                '0','0','1','2','3','5','0','0','5','0','1','0','3','0','4','0','0','0','0','1','0','0'
              ],
              //muwarda
              ['0','0','1','5','7','11','0','0','11','0','0','0','9','0','6','0','0','0','0','3','0','0'],
              //yinnmyintin
               [
                '0',
                '0',
                '1',
                '3',
                '6',
                '9',
                '0',
                '0',
                '9',
                '0',
                '0',
                '0',
                '3',
                '0',
                '2',
                '0',
                '0',
                '0',
                '0',
                '1',
                '0',
                '0',
               ],
               //yinkyeekyat
                [
                '0',
                '0',
                '1',
                '5',
                '7',
                '25',
                '1',
                '0',
                '24',
                '0',
                '1',
                '0',
                '3',
                '0',
                '3',
                '0',
                '0',
                '0',
                '0',
                '1',
                '0',
                '0',
            ] ,
            //simankaine
            [
                '0',
                '0',
                '1',
                '3',
                '5',
                '10',
                '0',
                '0',
                '13',
                '0',
                '0',
                '0',
                '8',
                '0',
                '7',
                '0',
                '0',
                '0',
                '0',
                '1',
                '0',
                '0',
            ] ,
            //company
            [
                '0',
                '0',
                '1',
                '9',
                '13',
                '20',
                '0',
                '0',
                '18',
                '0',
                '0',
                '0',
                '8',
                '0',
                '0',
                '0',
                '0',
                '0',
                '0',
                '6',
                '0',
                '0',
            ] ,
            //hr
             [
                '0',
                '0',
                '1',
                '5',
                '5',
                '5',
                '0',
                '0',
                '5',
                '0',
                '0',
                '0',
                '3',
                '0',
                '2',
                '0',
                '0',
                '0',
                '0',
                '1',
                '0',
                '0',
            ] ,


            //state and region

//yangon
            [
                '0', '0', '1', '2', '2', '10', '1', '0', '12', '0', '0', '0', '6', '0', '2', '0', '0', '2', '0', '1', '1', '0'
            ],
            //naypyidaw
            [
                '0', '0', '1', '3', '3', '3', '0', '1', '6', '1', '0', '0', '2', '0', '3', '1', '0', '2', '0', '2', '1', '1'
            ],
//mandalay

            [
                '0', '0', '1', '2', '3', '4', '0', '0', '4', '1', '0', '1', '2', '0', '3', '0', '0', '2', '0', '1', '1', '0'
            ],
            //shan
            [
                '0', '0', '1', '2', '3', '4', '0', '0', '4', '1', '0', '1', '2', '0', '3', '0', '0', '2', '0', '1', '1', '0'
            ],
            //mon
            [
                '0', '0', '1', '2', '3', '4', '0', '0', '4', '1', '0', '1', '2', '0', '3', '0', '0', '2', '0', '1', '1', '0'
            ],
            //aya
            [
                '0', '0', '1', '2', '3', '4', '0', '0', '4', '1', '0', '1', '2', '0', '3', '0', '0', '2', '0', '1', '1', '0'
            ],

            //sagaing
            [
                '0', '0', '1', '2', '3', '4', '0', '0', '4', '0', '0', '1', '2', '1', '3', '0', '0', '2', '0', '1', '1', '0'
            ],
            //tnty
            [
                '0', '0', '1', '2', '3', '4', '0', '0', '4', '0', '0', '1', '2', '1', '3', '0', '0', '2', '0', '1', '1', '0'
            ],
            //kayin
            [
                '0', '0', '1', '2', '3', '4', '0', '0', '4', '0', '0', '1', '2', '1', '3', '0', '0', '2', '0', '1', '1', '0'
            ],
            //pagu
            [
                '0', '0', '1', '2', '3', '4', '0', '0', '4', '0', '0', '1', '2', '1', '3', '0', '0', '2', '0', '1', '1', '0'
            ],
            //magway
            [
                '0', '0', '1', '2', '3', '4', '0', '0', '4', '0', '0', '1', '2', '1', '3', '0', '0', '2', '0', '1', '1', '0'
            ],
//kayar

            [
                '0', '0', '1', '1', '2', '4', '0', '0', '4', '0', '0', '0', '2', '1', '1', '0', '0', '1', '0', '1', '0', '0'
            ],
            //kachin
            [
                '0', '0', '1', '1', '2', '4', '0', '0', '4', '0', '0', '0', '2', '1', '1', '0', '0', '1', '0', '1', '0', '0'
            ],
            //rakhine
            [
                '0', '0', '1', '1', '2', '4', '0', '0', '4', '0', '0', '0', '2', '1', '1', '0', '0', '1', '0', '1', '0', '0'
            ],
            //chin
            [
                '0', '0', '1', '1', '2', '4', '0', '0', '4', '0', '0', '0', '2', '1', '1', '0', '0', '1', '0', '1', '0', '0'
            ],





           


            ];



            for ($i = 1; $i <= 26 ; $i++) {

                for( $j = 1; $j <= 22 ; $j++) {

                    $items[] = [
                        'rank_id' => $j,
                        'division_id' => $i,
                        'allowed_qty' => $all[$i-1][$j-1],
                    ];
                }

            };





foreach ($items as $item) {
            DivisionRank::create([
                'rank_id' => $item['rank_id'],
                'division_id' => $item['division_id'],
                'allowed_qty' => $item['allowed_qty'],
            ]);

}

    }
}


// <?php

// namespace Database\Seeders;

// use App\Models\Division;
// use App\Models\DivisionRank;
// use App\Models\Rank;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// use Illuminate\Database\Seeder;
// use Illuminate\Support\Facades\Schema;

// class DivisionRankSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//         Schema::disableForeignKeyConstraints();
//         DivisionRank::truncate();
//         Schema::enableForeignKeyConstraints();

//         $columns = ['rank_id', 'division_id', 'allowed_qty'];
//         $divisions  = Division::all();
//         $ranks = Rank::where('id', '<'  , 23 )->get();




//         foreach ($divisions as $division) {
//             foreach ($ranks as $rank) {
//                 DivisionRank::create([
//                     'rank_id' => $rank->id,
//                     'division_id' => $division->id,
//                     'allowed_qty' => 1,
//                 ]);
//             }
//         }

//         // foreach ($items as $item) {
//             // DivisionRank::create(array_combine($columns, $item));
//         // }
//     }
// }

