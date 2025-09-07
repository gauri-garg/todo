<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('students')->insert([
        [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
              'password' => Hash::make('secret123'),
           
        ],
        [
            'name' => 'Jane Smith',
            'email' => 'janesmith@example.com',
            'password' => Hash::make('secret1234'),
           
        ],
    ]);
    }
}

