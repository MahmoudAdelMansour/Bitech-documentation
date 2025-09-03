<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReportCustomFieldDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('documents')->insert([
            [
                'title' => 'List Report Custom Fields',
                'description' => 'Retrieve all custom field values associated with a specific report by its ID.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.report_custom_fields.index",
                    "result" => [
                        "data" => [
                            [
                                "custom_field_id" => 1,
                                "field_value" => "this is test",
                                "created_at" => "2025-02-18 11:44"
                            ],
                            [
                                "custom_field_id" => 4,
                                "field_value" => "this is test",
                                "created_at" => "2025-02-18 11:44"
                            ]
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/1/custom-fields',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Sync Report Custom Fields',
                'description' => 'Create or update custom field values for a specific report. This will overwrite existing values if they already exist.',
                'example_request' => json_encode([
                    "fields" => [
                        [
                            "custom_field_id" => 1,
                            "field_value" => "this is test"
                        ],
                        [
                            "custom_field_id" => 4,
                            "field_value" => "this is test"
                        ]
                    ]
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.report_custom_fields.sync",
                    "result" => [
                        "data" => [
                            [
                                "custom_field_id" => 1,
                                "field_value" => "this is test",
                                "created_at" => "2025-02-18 11:44"
                            ],
                            [
                                "custom_field_id" => 4,
                                "field_value" => "this is test",
                                "created_at" => "2025-02-18 11:44"
                            ]
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/1/custom-fields/sync',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Detach Report Custom Fields',
                'description' => 'Remove one or more custom fields from a specific report. This will only detach the provided field IDs, keeping others intact.',
                'example_request' => json_encode([
                    "custom_field_ids" => [1]
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.report_custom_fields.detach",
                    "result" => [
                        "data" => [
                            [
                                "custom_field_id" => 4,
                                "field_value" => "this is test",
                                "created_at" => "2025-02-18 11:44"
                            ]
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/1/custom-fields/detach',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],

        ]);
    }
}
