<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('packages')->updateOrInsert(
            ['slug' => 'free'],
            [
                'name' => 'Free',
                'description' => 'Free plan with limited requests',
                'limited' => 100,
                'is_active' => true,
                'price' => null,
            ]
        );

        DB::table('packages')->updateOrInsert(
            ['slug' => 'pro'],
            [
                'name' => 'Pro',
                'description' => 'Pro plan with higher limits',
                'limited' => 1000,
                'is_active' => true,
                'price' => 100,
            ]
        );

        DB::table('packages')->updateOrInsert(
            ['slug' => 'enterprise'],
            [
                'name' => 'Enterprise',
                'description' => 'Enterprise package for company members',
                'limited' => '5000',
                'is_active' => true,
                'price' => 500,
            ]
        );
    }
}
