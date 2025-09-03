<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttendanceDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('documents')->insert([
            [
                'title' => 'Get Attendance Records',
                'description' => 'This endpoint retrieves a list of attendance records for the authenticated user, including check-in and check-out times, device information, location, and total hours worked.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.attendances.index",
                    "result" => [
                        "data" => [
                            [
                                "id" => 5,
                                "status" => "check_in",
                                "latitude" => "70.55667400",
                                "longitude" => "9.54656000",
                                "location_name" => "eg",
                                "device_info" => "iPhone 11 Pro",
                                "ip_address" => "127.0.0.1",
                                "note" => "this is test",
                                "created_at" => "2025-02-24 12:01 PM",
                                "date" => "2025-02-24",
                                "first_check_in" => "09:50:56",
                                "last_check_out" => "11:59:24",
                                "total_hours" => 2,
                                "total_records" => 5
                            ],
                            [
                                "id" => 4,
                                "status" => "check_out",
                                "latitude" => "70.55667400",
                                "longitude" => "9.54656000",
                                "location_name" => "eg",
                                "device_info" => "iPhone 11 Pro",
                                "ip_address" => "127.0.0.1",
                                "note" => "this is test",
                                "created_at" => "2025-02-24 11:59 AM",
                                "date" => "2025-02-24",
                                "first_check_in" => "09:50:56",
                                "last_check_out" => "11:59:24",
                                "total_hours" => 2,
                                "total_records" => 5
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/attendance',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Today\'s Attendance Statuses',
                'description' => 'This endpoint retrieves all attendance statuses for the authenticated user for the current day, including check-in and check-out records, location, device info, and total hours worked.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.attendances.today_statuses",
                    "result" => [
                        "data" => [
                            [
                                "id" => 1,
                                "status" => "check_in",
                                "latitude" => "70.55667400",
                                "longitude" => "9.54656000",
                                "location_name" => "eg",
                                "device_info" => "ios",
                                "ip_address" => "127.0.0.1",
                                "note" => "this is test",
                                "created_at" => "2025-02-24 09:50",
                                "total_hours" => 0
                            ],
                            [
                                "id" => 2,
                                "status" => "check_out",
                                "latitude" => "70.55667400",
                                "longitude" => "9.54656000",
                                "location_name" => "eg",
                                "device_info" => "iPhone 11 Pro",
                                "ip_address" => "127.0.0.1",
                                "note" => "this is test",
                                "created_at" => "2025-02-24 10:04",
                                "total_hours" => 0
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/attendance/today-statuses',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Check Today\'s Attendance Status',
                'description' => 'This endpoint checks whether the authenticated user has already checked in or checked out today and returns the last attendance status with its timestamp.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.attendances.check_today_status",
                    "result" => [
                        "data" => [
                            "has_checked_in" => true,
                            "has_checked_out" => true,
                            "last_status" => "check_out",
                            "last_time" => "2025-02-24 12:12"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/attendance/check-today-status',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Update Attendance Status',
                'description' => 'This endpoint allows the authenticated user to update their attendance status (check-in or check-out) along with location, device information, and an optional note.',
                'example_request' => json_encode([
                    "status" => "check_out",
                    "latitude" => "70.556674",
                    "longitude" => "9.54656",
                    "location_name" => "eg",
                    "device_info" => "iPhone 11 Pro",
                    "note" => "this is test"
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.attendances.update_status",
                    "result" => [
                        "data" => [
                            "id" => 6,
                            "user_id" => 1,
                            "status" => "check_out",
                            "latitude" => "70.556674",
                            "longitude" => "9.54656",
                            "location_name" => "eg",
                            "device_info" => "iPhone 11 Pro",
                            "ip_address" => "127.0.0.1",
                            "note" => "this is test",
                            "created_at" => "2025-02-24 12:12"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/attendance/update-status',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
        ]);
    }
}
