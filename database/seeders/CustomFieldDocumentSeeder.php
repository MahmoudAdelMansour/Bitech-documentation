<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomFieldDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('documents')->insert([
            [
                'title' => 'Get Custom Fields',
                'description' => 'Retrieves a list of all custom fields, including field types, validation rules, and configurations for reports.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.custom_fields.index",
                    "result" => [
                        "data" => [
                            [
                                "id" => 1,
                                "field_name" => "Priority",
                                "field_type" => "select",
                                "group_name" => "Basic Info",
                                "validation_rules" => [
                                    "options" => ["Low", "Medium", "High"],
                                    "required" => true
                                ],
                                "is_active" => true,
                                "apply_to_all_reports" => false,
                                "show_in_main_menu" => false,
                                "is_readable" => true,
                                "is_editable" => false,
                                "sort_order" => 0,
                                "is_filtered" => 1,
                                "after_status" => "open",
                                "available_to" => null,
                                "created_at" => "2025-03-12 07:53"
                            ],
                            [
                                "id" => 13,
                                "field_name" => "حالة التنفيذ",
                                "field_type" => "select",
                                "group_name" => "Basic Info",
                                "validation_rules" => [
                                    "options" => [
                                        "منفذ",
                                        "مفذ ويحول تسربات",
                                        "منفذ مسبقا",
                                        "مكرر",
                                        "يحتاج تحديد تسربات",
                                        "يحتاج عزل",
                                        "عوائق"
                                    ],
                                    "required" => true
                                ],
                                "is_active" => true,
                                "apply_to_all_reports" => true,
                                "show_in_main_menu" => true,
                                "is_readable" => true,
                                "is_editable" => true,
                                "sort_order" => 1,
                                "is_filtered" => 1,
                                "after_status" => "open",
                                "available_to" => null,
                                "created_at" => "2025-04-11 02:41"
                            ],
                            // ... continue other fields here with []
                        ],
                        "pagination" => [
                            "total" => 9,
                            "count" => 9,
                            "per_page" => 10,
                            "current_page" => 1,
                            "total_pages" => 1,
                            "has_more" => false
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/custom-field',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => '',
                'description' => '',
                'example_request' => json_encode([
                    "field_name" => "Priority 1",
                    "field_type" => "file",
                    "group_name" => "Basic Info 1",
                    "validation_rules[required]" => true,
                    "is_active" => "1",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.custom_fields.create",
                    "result" => [
                        "data" => [
                            "id" => 40,
                            "field_name" => "Priority 1",
                            "field_type" => "file",
                            "group_name" => "Basic Info 1",
                            "validation_rules" => [
                                "required" => "true"
                            ],
                            "is_active" => true,
                            "apply_to_all_reports" => false,
                            "show_in_main_menu" => false,
                            "is_readable" => true,
                            "is_editable" => false,
                            "sort_order" => 0,
                            "is_filtered" => 0,
                            "after_status" => "open",
                            "available_to" => null,
                            "created_at" => "2025-09-02 03:50"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Custom Field by ID',
                'description' => 'Retrieve the details of a specific custom field by its ID.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.custom_fields.show",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "field_name" => "Priority",
                            "field_type" => "select",
                            "group_name" => "Basic Info",
                            "validation_rules" => [
                                "options" => [
                                    "Low",
                                    "Medium",
                                    "High"
                                ],
                                "required" => true
                            ],
                            "is_active" => true,
                            "apply_to_all_reports" => false,
                            "show_in_main_menu" => false,
                            "is_readable" => true,
                            "is_editable" => false,
                            "sort_order" => 0,
                            "is_filtered" => 1,
                            "after_status" => "open",
                            "available_to" => null,
                            "created_at" => "2025-03-12 07:53"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/custom-field/1',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Update Custom Field',
                'description' => 'Update the details of an existing custom field by its ID.',
                'example_request' => json_encode([
                    "field_name" => "Priority 1234",
                    "field_type" => "select",
                    "group_name" => "Basic Info 23",
                    "validation_rules" => [
                        "required" => true,
                        "options" => ["Low", "Medium", "High"]
                    ],
                    "is_active" => true
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.custom_fields.update",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "field_name" => "Priority 1234",
                            "field_type" => "select",
                            "group_name" => "Basic Info 23",
                            "validation_rules" => [
                                "required" => true,
                                "options" => [
                                    "Low",
                                    "Medium",
                                    "High"
                                ]
                            ],
                            "is_active" => true,
                            "created_at" => "2025-02-17 06:35"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'PUT',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/custom-field/1',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Delete Custom Field',
                'description' => 'Remove an existing custom field by its ID.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.custom_fields.delete",
                    "result" => [
                        "data" => []
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'DELETE',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/custom-field/3',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
        ]);
    }
}
