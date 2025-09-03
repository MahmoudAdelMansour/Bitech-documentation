<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NeighbourhoodDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('documents')->insert([
            [
                'title' => 'Neighbourhood',
                'description' => 'This endpoint retrieves a paginated list of all neighbourhoods.
Each neighbourhood includes its id, name, description, coordinates, and creation date.
A valid Bearer token is required in the Authorization header.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.neighbourhoods.index",
                    "result" => [
                        "data"=> [
                            [
                                "id"=> 1,
                                "name"=> "ظهرة نمار-عتيقة",
                                "description"=> "ظهرة نمار-عتيقة",
                                "avatar"=> null,
                                "latitude"=> "46.63527459",
                                "longitude"=> "24.55398591",
                                "zip"=> null,
                                "created_at" => "2025-03-12 11:03"
                            ],
                            [
                                "id"=> 2,
                                "name"=> "السويدي-العريجاء",
                                "description"=> "السويدي-العريجاء",
                                "avatar"=> null,
                                "latitude"=> "46.6570050000000",
                                "longitude"=> "24.5853120000000",
                                "zip"=> null,
                                "created_at" => "2025-03-13 01:37",
                            ],
                        ],
                        "pagination"=> [
                            "total"=> 2,
                            "count"=> 2,
                            "per_page"=> 10,
                            "current_page"=> 1,
                            "total_pages"=> 1,
                            "has_more"=> false
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https=>//unstage.bitech.com.sa/api/v1/neighbourhood',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Neighbourhood Show by ID',
                'description' => 'This endpoint retrieves the details of a specific neighbourhood by its ID.
The response includes the neighbourhood information such as id, name, description, avatar, coordinates, and creation date.
A valid Bearer token is required in the Authorization header.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.neighbourhoods.show",
                    "result" => [
                        "data"=> [
                            [
                                "id"=> 1,
                                "name"=> "ظهرة نمار-عتيقة",
                                "description"=> "ظهرة نمار-عتيقة",
                                "avatar"=> null,
                                "latitude"=> "46.63527459",
                                "longitude"=> "24.55398591",
                                "zip"=> null,
                                "created_at" => "2025-03-12 11:03"
                            ],
                        ],
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https=>//unstage.bitech.com.sa/api/v1/neighbourhood/1',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Neighbourhood Create',
                'description' => 'This endpoint creates a new neighbourhood.
You must provide attributes such as name, description, latitude, longitude, and optionally avatar or zip.
A valid Bearer token is required in the Authorization header.',
                'example_request' => json_encode([
                    "name"=> "ظهرة نمار-عتيقة",
                    "description"=> "ظهرة نمار-عتيقة",
                    "avatar"=> null,
                    "latitude"=> "46.63527459",
                    "longitude"=> "24.55398591",
                    "zip"=> null,
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.neighbourhoods.store",
                    "result" => [
                        "data"=> [
                            [
                                "id"=> 6,
                                "name"=> "ظهرة نمار-عتيقة",
                                "description"=> "ظهرة نمار-عتيقة",
                                "avatar"=> null,
                                "latitude"=> "46.63527459",
                                "longitude"=> "24.55398591",
                                "zip"=> null,
                                "created_at" => "2025-03-12 11:03"
                            ],
                        ],
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https=>//unstage.bitech.com.sa/api/v1/neighbourhood',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Neighbourhood Update',
                'description' => 'This endpoint updates an existing neighbourhood by its ID.
You can modify details such as name, description, latitude, longitude, avatar, and zip.
A valid Bearer token is required in the Authorization header.',
                'example_request' => json_encode([
                    "name"=> "ظهرة نمار-عتيقة",
                    "description"=> "ظهرة نمار-عتيقة",
                    "avatar"=> null,
                    "latitude"=> "46.63527459",
                    "longitude"=> "24.55398591",
                    "zip"=> null,
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.neighbourhoods.update",
                    "result" => [
                        "data"=> [
                            [
                                "id"=> 6,
                                "name"=> "ظهرة نمار-عتيقة",
                                "description"=> "ظهرة نمار-عتيقة",
                                "avatar"=> null,
                                "latitude"=> "46.63527459",
                                "longitude"=> "24.55398591",
                                "zip"=> null,
                                "created_at" => "2025-03-12 11:03"
                            ],
                        ],
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'PUT',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https=>//unstage.bitech.com.sa/api/v1/neighbourhood/6',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Neighbourhood Delete',
                'description' => 'This endpoint deletes a specific neighbourhood by its ID.
Once deleted, the neighbourhood will be permanently removed from the system.
A valid Bearer token is required in the Authorization header.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.neighbourhoods.destroy",
                    "result" => [
                        "data"=> [
                            [

                            ],
                        ],
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'DELETE',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https=>//unstage.bitech.com.sa/api/v1/neighbourhood/6',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Update Neighbourhood Team',
                'description' => 'This endpoint assigns or removes a department (team) from a neighbourhood.
You must provide neighbourhood_id, department_id, status, and the action (add or remove).
A valid Bearer token is required in the Authorization header.',
                'example_request' => json_encode([
                    "neighbourhood_id" => "1",
                    "department_id" => "1",
                    "status" => "1",
                    "action" => "add",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.neighbourhoods.update_neighbourhood_team",
                    "result"=> [
                        "data" => []
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https=>//unstage.bitech.com.sa/api/v1/neighbourhood/update-neighbourhood-team',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
        ]);
    }
}
