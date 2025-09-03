<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PusherNotificationDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('documents')->insert([
            [
                'title' => 'Send Notification to User',
                'description' => 'This endpoint sends a push notification to a specific user. You can specify the user ID, message content, and notification type (e.g., critical, info, alert).',
                'example_request' => json_encode([
                    "user_id" => 2,
                    "message" => "this is test",
                    "type" => "critical"
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.pusher_notification.sent_user",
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/pusher/notification/notify/user',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Send User-to-User Notification',
                'description' => 'This endpoint allows one user (sender) to send a push notification directly to another user (receiver). You must provide the sender ID, receiver ID, message, and type of notification (e.g., normal, critical).',
                'example_request' => json_encode([
                    "sender_id" => 2,
                    "receiver_id" => 4,
                    "message" => "this is test",
                    "type" => "normal"
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.pusher_notification.sent_user_to_user",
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/pusher/notification/notify/user-to-user',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Send Global Notification',
                'description' => 'This endpoint sends a push notification to all users in the system. You must provide the message content and notification type (e.g., normal, critical).',
                'example_request' => json_encode([
                    "message" => "this is test",
                    "type" => "normal"
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.pusher_notification.sent_global",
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/pusher/notification/notify/global',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Send Report Notification',
                'description' => 'This endpoint sends a push notification related to a specific report. You must provide the report ID, message content, and notification type (e.g., normal, critical).',
                'example_request' => json_encode([
                    "report_id" => 34969,
                    "message" => "this is test",
                    "type" => "normal"
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.pusher_notification.sent_report",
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/pusher/notification/notify/report',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Send Team Leader Notification',
                'description' => 'This endpoint sends a push notification to all team leaders. You must provide the message content and notification type (e.g., normal, critical).',
                'example_request' => json_encode([
                    "message" => "this is test",
                    "type" => "normal"
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.pusher_notification.sent_team_leader",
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/pusher/notification/notify/team-leader',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Unread Notifications',
                'description' => 'This endpoint retrieves all unread notifications for a given user. You can pass the `user_id` as a query parameter to filter the notifications.',
                'example_request' => json_encode([
                    "user_id" => 2
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.pusher_notification.unread",
                    "result" => [
                        "data" => [
                            [
                                "id" => 1,
                                "user_id" => 2,
                                "channel" => "user.2",
                                "type" => [
                                    "value" => "critical",
                                    "color" => "darkred"
                                ],
                                "message" => "this is test",
                                "is_read" => false,
                                "created_at" => "2025-03-14 08:24"
                            ],
                            [
                                "id" => 2,
                                "user_id" => 2,
                                "channel" => "user.2",
                                "type" => [
                                    "value" => "critical",
                                    "color" => "darkred"
                                ],
                                "message" => "this is test",
                                "is_read" => false,
                                "created_at" => "2025-03-14 08:30"
                            ],
                            [
                                "id" => 3,
                                "user_id" => 2,
                                "channel" => "user.2",
                                "type" => [
                                    "value" => "critical",
                                    "color" => "darkred"
                                ],
                                "message" => "this is test",
                                "is_read" => false,
                                "created_at" => "2025-09-03 12:43"
                            ],
                            [
                                "id" => 5,
                                "user_id" => 2,
                                "channel" => "global",
                                "type" => [
                                    "value" => "normal",
                                    "color" => "blue"
                                ],
                                "message" => "this is test",
                                "is_read" => false,
                                "created_at" => "2025-09-03 12:50"
                            ],
                            [
                                "id" => 43,
                                "user_id" => 2,
                                "channel" => "report.34969",
                                "type" => [
                                    "value" => "normal",
                                    "color" => "blue"
                                ],
                                "message" => "this is test",
                                "is_read" => false,
                                "created_at" => "2025-09-03 12:53"
                            ]
                        ],
                        "pagination" => [
                            "total" => 5,
                            "count" => 5,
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/pusher/notification/unread?user_id=2',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Mark Notifications as Read',
                'description' => 'This endpoint allows marking one or multiple notifications as read for a specific user. You need to pass the `user_id` and an array of `notification_id` values.',
                'example_request' => json_encode([
                    "user_id" => 2,
                    "notification_id" => [1, 3]
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.pusher_notification.marked_as_read",
                    "result" => [
                        "data" => [
                            [
                                "id" => 1,
                                "user_id" => 2,
                                "channel" => "user.2",
                                "type" => [
                                    "value" => "critical",
                                    "color" => "darkred"
                                ],
                                "message" => "this is test",
                                "is_read" => true,
                                "created_at" => "2025-03-14 08:24"
                            ],
                            [
                                "id" => 3,
                                "user_id" => 2,
                                "channel" => "user.2",
                                "type" => [
                                    "value" => "critical",
                                    "color" => "darkred"
                                ],
                                "message" => "this is test",
                                "is_read" => true,
                                "created_at" => "2025-09-03 12:43"
                            ]
                        ],
                        "pagination" => [
                            "total" => 2,
                            "count" => 2,
                            "per_page" => 10,
                            "current_page" => 1,
                            "total_pages" => 1,
                            "has_more" => false
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/pusher/notification/mark-read',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Send OneSignal Test Notification',
                'description' => 'This endpoint sends a test notification using OneSignal integration to verify notification delivery setup.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.reports.send_notifications_oneSignal_for_test",
                    "result" => [
                        "data" => null
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/onesignal/notification/for-test',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],

        ]);
    }
}
