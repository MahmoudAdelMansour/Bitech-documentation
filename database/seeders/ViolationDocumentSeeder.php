<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ViolationDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('documents')->insert([
            [
                'title' => 'Get Violations by Role',
                'description' => 'Retrieve a paginated list of violations accessible to the authenticated user based on their role. Each violation contains details such as number, item description, severity, violation date, total value, issuing party, related teams, files, and metadata.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.violations.index",
                    "result" => [
                        "data" => [
                            [
                                "id" => 36,
                                "number" => "test ",
                                "item" => "Non ut facere dolor sit aliquid veritatis eum",
                                "severity" => "low",
                                "violation_date" => "2025-08-13",
                                "total_value" => 55,
                                "created_at" => "2025-08-12 02:53",
                                "report" => [
                                    "id" => 34970,
                                    "title" => "admin 2"
                                ],
                                "issuing_party" => [
                                    "id" => 3,
                                    "name" => "Internal Audit"
                                ],
                                "teams" => [
                                    [
                                        "id" => 14,
                                        "name" => "فرقة بدوي",
                                        "value" => 55
                                    ]
                                ],
                                "files" => [
                                    [
                                        "id" => 2355,
                                        "file_name" => "01K2F21DXPJNA947A0DWT86ANH.jpg",
                                        "mime_type" => "image/jpg",
                                        "url" => "https://unstage.bitech.com.sa//storage/violations/01K2F21DXPJNA947A0DWT86ANH.jpg",
                                        "size" => 0
                                    ]
                                ],
                                "created_by" => null
                            ]
                        ],
                        "meta_data" => [
                            "total_violations" => 10,
                            "cumulative_value" => 525,
                            "current_page" => 1,
                            "per_page" => 10,
                            "last_page" => 1
                        ],
                        "pagination" => [
                            "total" => 10,
                            "count" => 10,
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/violation/index-by-role',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Violation Issuing Parties',
                'description' => 'Retrieve a list of all issuing parties associated with violations. These parties represent the authorities or organizations responsible for issuing violation records.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.violations.issuing_parties",
                    "result" => [
                        "data" => [
                            [
                                "id" => 3,
                                "name" => "Internal Audit",
                                "created_at" => "2025-07-17T08:44:31.000000Z"
                            ],
                            [
                                "id" => 1,
                                "name" => "Local Government",
                                "created_at" => "2025-07-17T08:43:59.000000Z"
                            ],
                            [
                                "id" => 2,
                                "name" => "Regulatory Authority",
                                "created_at" => "2025-07-17T08:44:22.000000Z"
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/violation/issuing-partys',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Create Violation',
                'description' => 'Create a new violation record by providing details such as number, item description, violation date, total value, report reference, issuing party, and associated teams.',
                'example_request' => json_encode([
                    "number" => 12,
                    "item" => "this is test",
                    "violation_date" => "2025/5/27",
                    "total_value" => 122,
                    "report_id" => 1,
                    "teams[0][id]" => 3,
                    "teams[0][value]" => 20,
                    "issuing_party_id" => 1,
                    "teams[1][id]" => 2,
                    "teams[1][value]" => 20
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 201,
                    "title" => "base.title_success",
                    "message" => "base.violations.store",
                    "result" => [
                        "data" => [
                            "id" => 37,
                            "number" => "12",
                            "item" => "this is test",
                            "severity" => "low",
                            "violation_date" => "2025-05-27",
                            "total_value" => 122,
                            "created_at" => "2025-09-03 02:47",
                            "report" => null,
                            "issuing_party" => [
                                "id" => 1,
                                "name" => "Local Government"
                            ],
                            "teams" => [
                                [
                                    "id" => 3,
                                    "name" => "فريق محمود",
                                    "value" => 20
                                ]
                            ],
                            "files" => [],
                            "created_by" => [
                                "id" => 2,
                                "name" => "Admin2"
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/violation',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Violation Details',
                'description' => 'Retrieve detailed information about a specific violation by its ID, including issuing party, teams, attached files, and creator details.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.violations.show",
                    "result" => [
                        "data" => [
                            "id" => 37,
                            "number" => "12",
                            "item" => "this is test",
                            "severity" => "low",
                            "violation_date" => "2025-05-27",
                            "total_value" => 122,
                            "created_at" => "2025-09-03 02:47",
                            "report" => null,
                            "issuing_party" => [
                                "id" => 1,
                                "name" => "Local Government"
                            ],
                            "teams" => [
                                [
                                    "id" => 3,
                                    "name" => "فريق محمود",
                                    "value" => 20
                                ]
                            ],
                            "files" => [],
                            "created_by" => [
                                "id" => 2,
                                "name" => "Admin2"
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/violation/37',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Violation File',
                'description' => 'Retrieve the file (image, PDF, etc.) associated with a specific violation by its file ID. Returns a direct URL to the stored file.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.violations.file",
                    "result" => [
                        "data" => [
                            "url" => "https://unstage.bitech.com.sa//storage/violations/01K2F21DXPJNA947A0DWT86ANH.jpg"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/violation/files/2355',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Delete Violation',
                'description' => 'Archive (soft delete) a specific violation by its ID. This action marks the violation as archived rather than permanently removing it.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.violations.delete",
                    "result" => [
                        "data" => [
                            "message" => "Violation archived successfully"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'DELETE',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/violation/{id}',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],

        ]);
    }
}
