<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('packages')->insert([
            [
                'name' => 'Free',
                'slug' => 'free',
                'description' => 'Free plan with limited requests',
                'limited' => 100,
                'is_active' => true,
                'price' => null,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'description' => 'Pro plan with higher limits',
                'limited' => 1000,
                'is_active' => true,
                'price' => 100,
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'Enterprise package for company members',
                'limited' => 'unlimited',
                'is_active' => true,
                'price' => 500,
            ],
        ]);
    }
}
