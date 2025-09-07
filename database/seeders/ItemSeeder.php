<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('items')->insert([
        [
            'owner_id' => 1,
            'name' => 'pick the cards',
            'done' => false
           
        ],
        [
            'owner_id' => 1,
            'name' => ' walk the dogs',
            'done' => true
           
        ],
        [
            'owner_id' => 1,
            'name' => ' cook dinner',
            'done' => false
           
        ],
    ]);
    }
}

