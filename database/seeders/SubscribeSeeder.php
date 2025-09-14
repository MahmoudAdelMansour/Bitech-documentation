<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubscribeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('subscribes')->insert([
            [
                'developer_id' => 2,
                'package_id' => 1,
                'start' => now(),
                'end' => now()->addMonth(),
                'remaining' => '100',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'developer_id' => 3,
                'package_id' => 2,
                'start' => now(),
                'end' => now()->addMonth(),
                'remaining' => '1000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'developer_id' => 4,
                'package_id' => 3,
                'start' => now(),
                'end' => now()->addMonth(),
                'remaining' => '5000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
