<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('documents')->insert([
            [
                'title' => 'Get Location Settings',
                'description' => 'Retrieves the system location settings, including latitude and longitude values used for Google Maps integration or user attendance tracking.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.settings.enum_keys",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "key" => "location_settings",
                            "display_name" => "Location Settings",
                            "type" => "json",
                            "value" => [
                                "latitude" => "24.697037",
                                "longitude" => "46.818265"
                            ],
                            "description" => "Stores Google Map location or longitude/latitude data for user attendance tracking.",
                            "is_required" => true,
                            "extra_attributes" => null,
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/setting/location_settings',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Report Permissions',
                'description' => 'Fetches role-based report permissions, including access to multiple reports, single reports, and past reports.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.settings.enum_keys",
                    "result" => [
                        "data" => [
                            "id" => 2,
                            "key" => "report_permissions",
                            "display_name" => "Report Permissions",
                            "type" => "json",
                            "value" => [
                                "view_multiple_reports" => true,
                                "view_single_report" => true,
                                "view_past_reports" => true
                            ],
                            "description" => "Defines role-based permissions for viewing multiple reports, single reports, or past reports.",
                            "is_required" => true,
                            "extra_attributes" => null,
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/setting/report_permissions',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Task Module Status',
                'description' => 'Checks whether the task module is enabled or disabled in the system.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.settings.enum_keys",
                    "result" => [
                        "data" => [
                            "id" => 3,
                            "key" => "task_module_enabled",
                            "display_name" => "Task Module Enabled",
                            "type" => "boolean",
                            "value" => false,
                            "description" => "Toggle for task module activation.",
                            "is_required" => false,
                            "extra_attributes" => null,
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/setting/task_module_enabled',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Custom Report Fields',
                'description' => 'Retrieves the configuration of custom report fields, including required flags and field names.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.settings.enum_keys",
                    "result" => [
                        "data" => [
                            "id" => 4,
                            "key" => "custom_report_fields",
                            "display_name" => "Custom Report Fields",
                            "type" => "json",
                            "value" => [
                                [
                                    "required" => true,
                                    "name" => 0
                                ],
                                [
                                    "required" => true,
                                    "name" => 1
                                ],
                                [
                                    "required" => true,
                                    "name" => 2
                                ],
                            ],
                            "description" => "Stores custom fields configuration for reports with key-value pairs and required flags.",
                            "is_required" => true,
                            "extra_attributes" => null,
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/setting/custom_report_fields',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Max Geofence Distance',
                'description' => 'Retrieves the maximum geofence distance allowed for user sign-in, defined in kilometers.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.settings.enum_keys",
                    "result" => [
                        "data" => [
                            "id" => 5,
                            "key" => "max_geofence_distance",
                            "display_name" => "Max Geofence Distance",
                            "type" => "float",
                            "value" => "100",
                            "description" => "Maximum kilometers allowed for user sign-in based on geofencing.",
                            "is_required" => true,
                            "extra_attributes" => null,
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/setting/max_geofence_distance',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Report Submission Hours',
                'description' => 'Retrieves the maximum number of hours allowed for submitting and closing report data.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.settings.enum_keys",
                    "result" => [
                        "data" => [
                            "id" => 6,
                            "key" => "report_submission_hours",
                            "display_name" => "Report Submission Hours",
                            "type" => "float",
                            "value" => "24",
                            "description" => "Maximum hours allowed to submit and close report data.",
                            "is_required" => true,
                            "extra_attributes" => null,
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/setting/report_submission_hours',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
        ]);
    }
}
