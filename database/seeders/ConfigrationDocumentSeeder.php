<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfigrationDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('documents')->insert([
            [
                'title' => 'Get Queue Jobs',
                'description' => 'This endpoint retrieves a paginated list of queued jobs with details such as queue name, payload, attempts, and timestamps.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.queues.get_jobs",
                    "result" => [
                        "data" => [
                            [
                                "id" => 1715958,
                                "queue" => "violation-importer",
                                "payload" => [
                                    "uuid" => "20a113f2-fa75-4e7d-ae69-c33af435a120",
                                    "displayName" => "Filament\\Actions\\Imports\\Jobs\\ImportCsv",
                                    "job" => "Illuminate\\Queue\\CallQueuedHandler@call",
                                    "maxTries" => null,
                                    "maxExceptions" => null,
                                    "failOnTimeout" => false,
                                    "backoff" => null,
                                    "timeout" => null,
                                    "retryUntil" => 1752051363,
                                    "data" => [
                                        "commandName" => "Filament\\Actions\\Imports\\Jobs\\ImportCsv",
                                        "command" => "(serialized command data here)"
                                    ],
                                    "telescope_uuid" => null
                                ],
                                "attempts" => 0,
                                "reserved_at" => null,
                                "available_at" => "2025-07-08 11:56:03",
                                "created_at" => "2025-07-08 11:56"
                            ],
                            [
                                "id" => 1715959,
                                "queue" => "default",
                                "payload" => [
                                    "uuid" => "d9b1f7c2-4a87-49d4-8a3e-42a56a10f5b1",
                                    "displayName" => "App\\Jobs\\SendEmailJob",
                                    "job" => "Illuminate\\Queue\\CallQueuedHandler@call",
                                    "maxTries" => 3,
                                    "maxExceptions" => null,
                                    "failOnTimeout" => true,
                                    "backoff" => 10,
                                    "timeout" => 120,
                                    "retryUntil" => null,
                                    "data" => [
                                        "commandName" => "App\\Jobs\\SendEmailJob",
                                        "command" => "(serialized command data here)"
                                    ],
                                    "telescope_uuid" => null
                                ],
                                "attempts" => 1,
                                "reserved_at" => null,
                                "available_at" => "2025-07-09 13:06:27",
                                "created_at" => "2025-07-09 01:06"
                            ]
                        ],
                        "pagination" => [
                            "total" => 4,
                            "count" => 4,
                            "per_page" => 15,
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/queue-jobs/jobs',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Delete Queue Jobs',
                'description' => 'This endpoint deletes queued jobs from the system and returns the number of deleted jobs.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.queues.delete_jobs",
                    "result" => [
                        "data" => [
                            "deleted_count" => 4
                        ],
                        "pagination" => [
                            "total" => null,
                            "count" => null,
                            "per_page" => null,
                            "current_page" => null,
                            "total_pages" => null,
                            "has_more" => false
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'DELETE',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/queue-jobs/jobs',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Failed Queue Jobs',
                'description' => 'This endpoint retrieves the list of failed queue jobs, including details about the job payload, exception, and failure timestamp.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.queues.get_failed_jobs",
                    "result" => [
                        "data" => [
                            [
                                "id" => 5101,
                                "uuid" => "03136c61-7416-4fe2-bc91-db2ad296e610",
                                "connection" => "database",
                                "queue" => "default",
                                "payload" => [
                                    "uuid" => "03136c61-7416-4fe2-bc91-db2ad296e610",
                                    "displayName" => "App\\Notifications\\UnclosedReportAdminNotification",
                                    "job" => "Illuminate\\Queue\\CallQueuedHandler@call",
                                    "maxTries" => null,
                                    "maxExceptions" => null,
                                    "failOnTimeout" => false,
                                    "backoff" => null,
                                    "timeout" => null,
                                    "retryUntil" => null,
                                    "data" => [
                                        "commandName" => "Illuminate\\Notifications\\SendQueuedNotifications",
                                        "command" => "O:48:\"Illuminate\\Notifications\\SendQueuedNotifications\"..."
                                    ],
                                    "telescope_uuid" => "9ea6830d-2257-47d3-bc8e-2e901c680740"
                                ],
                                "exception" => "Symfony\\Component\\Mailer\\Exception\\TransportException: Failed to authenticate...",
                                "failed_at" => "2025-04-11 21:04:36"
                            ]
                        ],
                        "pagination" => [
                            "total" => 290340,
                            "count" => 15,
                            "per_page" => 15,
                            "current_page" => 1,
                            "total_pages" => 19356,
                            "has_more" => true
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/queue-jobs/failed',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Delete Failed Queue Jobs',
                'description' => 'This endpoint deletes all failed queue jobs from the system. It returns the number of failed jobs that were successfully deleted.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.queues.delete_failed_jobs",
                    "result" => [
                        "data" => [
                            "deleted_count" => 4
                        ],
                        "pagination" => [
                            "total" => null,
                            "count" => null,
                            "per_page" => null,
                            "current_page" => null,
                            "total_pages" => null,
                            "has_more" => false
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'DELETE',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/queue-jobs/failed',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Job Batches',
                'description' => 'This endpoint retrieves a paginated list of job batches from the queue system, including details such as total jobs, pending jobs, failed jobs, progress, and status.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.queues.get_job_batches",
                    "result" => [
                        "data" => [
                            [
                                "id" => "9ea85c8a-6117-4f74-8fbc-fc9c7b0bee2a",
                                "name" => "",
                                "total_jobs" => 1,
                                "pending_jobs" => 0,
                                "failed_jobs" => 0,
                                "failed_job_ids" => [],
                                "progress" => 100,
                                "status" => "finished",
                                "options" => null,
                                "cancelled_at" => null,
                                "created_at" => "2025-04-12 02:04",
                                "finished_at" => "2025-04-12 14:04:20"
                            ],
                            // ... more batch records
                        ],
                        "pagination" => [
                            "total" => 116,
                            "count" => 15,
                            "per_page" => 15,
                            "current_page" => 1,
                            "total_pages" => 8,
                            "has_more" => true
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/queue-jobs/batches',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Job Batch by ID',
                'description' => 'This endpoint retrieves detailed information about a specific job batch using its unique batch ID.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.queues.get_job_batch",
                    "result" => [
                        "data" => [
                            "id" => "9eaa66b6-d944-4031-afe9-902774a27456",
                            "name" => "",
                            "total_jobs" => 4,
                            "pending_jobs" => 0,
                            "failed_jobs" => 0,
                            "failed_job_ids" => [],
                            "progress" => 100,
                            "status" => "finished",
                            "options" => null,
                            "cancelled_at" => null,
                            "created_at" => "2025-04-13 02:24",
                            "finished_at" => "2025-04-13 14:24:35"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/queue-jobs/batches/9eaa66b6-d944-4031-afe9-902774a27456',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Delete All Job Batches',
                'description' => 'This endpoint deletes all job batches from the queue jobs system. It returns the number of batches successfully deleted.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.queues.delete_job_batches",
                    "result" => [
                        "data" => [
                            "deleted_count" => 116
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'DELETE',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/queue-jobs/batches',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Failed Import Rows',
                'description' => 'This endpoint retrieves a paginated list of failed import rows along with their validation errors. Useful for debugging import issues and resubmitting corrected data.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.queues.get_failed_import_rows",
                    "result" => [
                        "data" => [
                            [
                                "id" => 1261076,
                                "data" => [
                                    "title" => "CCB-9784746171",
                                    "HCN" => "02508150205",
                                    "description" => "إنكسار خط",
                                    "latitude" => "",
                                    "longitude" => "",
                                    "last_activity" => "",
                                    "client_phone" => "",
                                    "coordinates" => "24.6067839 46.5184955",
                                    "recipient" => "",
                                    "subcategory_previous_activity" => "",
                                    "pipeline_previous_activity" => "",
                                    "closed_valves_previous_activity" => "",
                                    "working_area" => "ظهرة لبن-",
                                    "registration_wfm" => "2025-04-13",
                                    "last_assignment_wfm" => "2025-04-13 08:09:00",
                                    "status" => "open",
                                    "notes" => ""
                                ],
                                "import_id" => 234,
                                "validation_error" => "The latitude field must be a number. The latitude field is required. The longitude field must be a number. The longitude field is required.",
                                "created_at" => "2025-04-14 11:30"
                            ],
                            // ... More rows
                        ],
                        "pagination" => [
                            "total" => 736,
                            "count" => 15,
                            "per_page" => 15,
                            "current_page" => 1,
                            "total_pages" => 50,
                            "has_more" => true
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/queue-jobs/failed-import-rows',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Delete Failed Import Rows',
                'description' => 'This endpoint deletes all failed import rows from the queue jobs. Useful for clearing validation error records once they are no longer needed.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.queues.delete_jobs",
                    "result" => [
                        "data" => [
                            "deleted_count" => 736
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'DELETE',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/queue-jobs/destroy/failed-import-rows',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Optimize Laravel Application',
                'description' => 'This endpoint triggers Laravel optimization commands (e.g., cache, config, routes, views) to improve application performance.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "success" => true,
                    "message" => "Laravel optimized successfully!"
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/optimize',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
        ]);
    }
}
