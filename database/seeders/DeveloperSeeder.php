<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeveloperSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('developers')->insert([
           [
               'name' => 'developer',
                'email' => 'developer@test.com',
                'password' => bcrypt('password'),
                'package_id' => null,
           ],
            [
                'name' => 'developer2',
                'email' => 'derveloper1@test.com',
                'password' => bcrypt('password'),
                'package_id' => '1',
            ],
            [
                'name' => 'developer2',
                'email' => 'developer2@test.com',
                'password' => bcrypt('password'),
                'package_id' => '2',
            ],
            [
                'name' => 'developer3',
                'email' => 'developer3@test.com',
                'password' => bcrypt('password'),
                'package_id' => '3',
            ],
        ]);
    }
}
