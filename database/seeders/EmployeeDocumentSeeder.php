<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('documents')->insert([
            [
                'title' => 'Send Attendance Notification',
                'description' => 'Sends an attendance notification for a specific report. The report is identified using the report_id parameter. This endpoint triggers a notification to assigned employees or teams related to the report.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.employees.attendance_notification",
                    "result" => [
                        "data" => []
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/employee/send-attendance-notification?report_id=1234',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Send Attendance Notification',
                'description' => 'Retrieves a list of employee reports that are available for attendance notifications. Each report includes details such as ID, title, HCN, status, location, team assignment, availability, and current status updates.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.employees.reports",
                    "result" => [
                        "data" => [
                            [
                                "id" => 34969,
                                "title" => "admin 1",
                                "HCN" => "123",
                                "status" => "open",
                                "latitude" => "24.070499",
                                "longitude" => "45.600014",
                                "is_assigned_team" => true,
                                "is_available_teams" => false,
                                "team" => [
                                    "id" => 3,
                                    "name" => "فريق محمود"
                                ],
                                "current_status" => []
                            ],
                            [
                                "id" => 34974,
                                "title" => "close report",
                                "HCN" => "789",
                                "status" => "open",
                                "latitude" => "30.253742",
                                "longitude" => "31.354507",
                                "is_assigned_team" => true,
                                "is_available_teams" => false,
                                "team" => [
                                    "id" => 3,
                                    "name" => "فريق محمود"
                                ],
                                "current_status" => [
                                    [
                                        "id" => 1146,
                                        "user_id" => 43,
                                        "status" => "on-site",
                                        "created_at" => [
                                            "format" => "2025-08-13 01:48",
                                            "diff_for_humans" => "2 weeks ago"
                                        ],
                                        "updated_at" => [
                                            "format" => "2025-08-13 01:48",
                                            "diff_for_humans" => "2 weeks ago"
                                        ]
                                    ]
                                ]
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/employee/report',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Employee Current Reports',
                'description' => 'Retrieves the list of current reports assigned to the employee. Each report contains details such as ID, title, status, location (latitude & longitude), team assignment, and current status updates.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.employees.current_reports",
                    "result" => [
                        "data" => [
                            [
                                "id" => 34977,
                                "title" => "test",
                                "HCN" => null,
                                "status" => "open",
                                "latitude" => "-88.556531",
                                "longitude" => "80.215528",
                                "is_assigned_team" => true,
                                "is_available_teams" => false,
                                "team" => [
                                    "id" => null,
                                    "name" => null
                                ],
                                "current_status" => []
                            ],
                            [
                                "id" => 34976,
                                "title" => "geocode",
                                "HCN" => "123",
                                "status" => "open",
                                "latitude" => "30.253732",
                                "longitude" => "31.354458",
                                "is_assigned_team" => true,
                                "is_available_teams" => false,
                                "team" => [
                                    "id" => 3,
                                    "name" => "فريق محمود"
                                ],
                                "current_status" => []
                            ],
                            [
                                "id" => 34969,
                                "title" => "admin 1",
                                "HCN" => "123",
                                "status" => "open",
                                "latitude" => "24.070499",
                                "longitude" => "45.600014",
                                "is_assigned_team" => true,
                                "is_available_teams" => false,
                                "team" => [
                                    "id" => 3,
                                    "name" => "فريق محمود"
                                ],
                                "current_status" => []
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/employee/current-reports',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Store Report Attendance',
                'description' => 'Stores an employee’s attendance status for a specific report. This endpoint records when an employee reaches or updates their on-site or other work status for tracking purposes.',
                'example_request' => json_encode([
                    "report_id" => "34969",
                    "status" => "on-site",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.employees.store_report_attendance",
                    "result" => [
                        "data" => [
                            "id" => 1149,
                            "user_id" => 2,
                            "status" => "on-site",
                            "created_at" => [
                                "format" => "2025-09-02 03:07",
                                "diff_for_humans" => "1 second ago"
                            ],
                            "updated_at" => [
                                "format" => "2025-09-02 03:07",
                                "diff_for_humans" => "1 second ago"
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/employee/report-attendance',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Update Report Attendance',
                'description' => 'Updates the attendance status of an employee for a specific report. This endpoint modifies an existing attendance record, allowing status changes such as on-site, in-progress, or completed.',
                'example_request' => json_encode([
                    "status" => "on-site",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.employees.update_report_attendance",
                    "result" => [
                        "data" => [
                            "id" => 1149,
                            "user_id" => 2,
                            "status" => "on-site",
                            "created_at" => [
                                "format" => "2025-09-02 03:07",
                                "diff_for_humans" => "1 second ago"
                            ],
                            "updated_at" => [
                                "format" => "2025-09-02 03:07",
                                "diff_for_humans" => "1 second ago"
                            ]
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'PUT',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/employee/report-attendance/1?status=on-site',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Report Attendance History',
                'description' => 'Retrieves the full attendance history for a specific report. This includes all recorded attendance statuses (e.g., on-site, completed) along with timestamps of when changes were made.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.employees.get_report_attendance_history",
                    "result" => [
                        "data" => []
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/employee/report-attendance-history/1',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Department Details',
                'description' => 'Fetches detailed information about a specific department, including its ID, name, description, avatar, and associated users. Each user entry contains basic profile info (ID, name, email, phone, position, hire date, status), assigned roles, and full permission mapping.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.employees.department",
                    "result" => [
                        "data" => [
                            "id" => 4,
                            "name" => "الادارة الهندسية",
                            "description" => "قسم الادارة الهندسية وادارة المشاريع",
                            "avatar" => "ENG",
                            "users" => [
                                [
                                    "id" => 2,
                                    "name" => "Admin2",
                                    "email" => "Admin@bitech.com",
                                    "phone" => "0545406582",
                                    "status" => "active",
                                    "dept_id" => 4,
                                    "team_id" => 15,
                                    "roles" => ["Admin"],
                                    "permissions" => [
                                        "VIEW_USER" => true,
                                        "CREATE_USER" => true,
                                        "UPDATE_USER" => true,
                                        "DELETE_USER" => true,
                                        "... other perms ..." => true
                                    ],
                                    "created_at" => "2025-03-12 07:54"
                                ],
                                [
                                    "id" => 3,
                                    "name" => "Mohamed Kamal",
                                    "email" => "mohamedkg184@gmail.com",
                                    "phone" => "0580595081",
                                    "position" => "Engineer",
                                    "date_of_hire" => "2024-07-28",
                                    "status" => "active",
                                    "dept_id" => 4,
                                    "team_id" => 3,
                                    "roles" => ["Admin"],
                                    "permissions" => [
                                        "VIEW_DEPARTMENT" => true,
                                        "CREATE_DEPARTMENT" => true,
                                        "UPDATE_DEPARTMENT" => true,
                                        "DELETE_DEPARTMENT" => true,
                                        "... other perms ..." => true
                                    ],
                                    "created_at" => "2025-03-12 08:27"
                                ]
                            ],
                            "created_at" => "2025-03-13 01:32"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/employee/department',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Update Report',
                'description' => 'Updates the details of a specific report, including title, description, coordinates, client info, status, notes, and custom fields. Returns the updated report with metadata, status history, assigned team, and field visibility settings.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.reports.update",
                    "result" => [
                        "data" => [
                            "title" => "admin 1",
                            "description" => "Natus amet dolor de",
                            "latitude" => "24.070499",
                            "longitude" => "45.600014",
                            "last_activity" => "Amet qui sed aut se",
                            "client_phone" => "+1 (137) 804-4138",
                            "coordinates" => "24.070499, 45.600014",
                            "recipient" => "Omnis nostrud est ut",
                            "subcategory_previous_activity" => "Rerum molestias labo",
                            "pipeline_previous_activity" => "Adipisci neque eos d",
                            "closed_valves_previous_activity" => "Voluptas voluptatem ",
                            "working_area" => "Sunt vel aut vel nis",
                            "registration_wfm" => null,
                            "last_assignment_wfm" => "2018-10-05 22:53:00",
                            "notes" => "Ea recusandae Vel r",
                            "neighbourhood_id" => null,
                            "status" => "open",
                            "team_id" => 3,
                            "HCN" => "123",
                            "after_status" => "escalated",
                            "availability_team" => null,
                            "parent_report_id" => null,
                            "is_locked" => 0,
                            "lock_reason" => null,
                            "locked_at" => null,
                            "id" => 34969,
                            "custom_fields" => [
                                [
                                    "custom_field" => [
                                        "id" => 13,
                                        "field_name" => "حالة التنفيذ",
                                        "field_type" => "select",
                                        "group_name" => "Basic Info",
                                        "validation_rules" => [
                                            "options" => ["منفذ","مكرر","عوائق"],
                                            "required" => true
                                        ],
                                        "is_active" => true
                                    ],
                                    "field_value" => null,
                                    "visible" => true
                                ],
                                [
                                    "custom_field" => [
                                        "id" => 14,
                                        "field_name" => "البنود",
                                        "field_type" => "select",
                                        "group_name" => "Basic Info"
                                    ],
                                    "field_value" => "wertwt",
                                    "visible" => true
                                ],
                                [
                                    "custom_field" => [
                                        "id" => 15,
                                        "field_name" => "طول الاسفلت",
                                        "field_type" => "float"
                                    ],
                                    "field_value" => null,
                                    "visible" => true
                                ],
                                [
                                    "custom_field" => [
                                        "id" => 1,
                                        "field_name" => "Priority",
                                        "field_type" => "select"
                                    ],
                                    "field_value" => "test",
                                    "visible" => true
                                ]
                            ],
                            "media" => [],
                            "status_history" => [
                                [
                                    "status" => "open",
                                    "date" => "2025-08-12T06:43:57.000000Z",
                                    "user" => "Admin2"
                                ]
                            ],
                            "team" => [
                                "id" => 3,
                                "name" => "فريق محمود"
                            ],
                            "is_available_to_team" => true,
                            "availability_teams" => [],
                            "created_at" => "2025-08-12 09:43",
                            "field_visibility" => [
                                "has_attended" => true,
                                "restricted_fields" => []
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/report/34969',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
        ]);
    }
}
