<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReportMediaDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('documents')->delete([
            [
                'title' => 'Get Report Media',
                'description' => 'Retrieve all media files attached to a specific report by report ID.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.reports.get_medias",
                    "result" => [
                        "data" => [
                            [
                                "id" => 26,
                                "mediable_type" => "report",
                                "mediable_id" => 1,
                                "type" => "default",
                                "file_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                "mime_type" => "image/png",
                                "path" => "media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png",
                                "size" => 580279,
                                "meta_data" => [
                                    "original_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                    "extension" => "png",
                                    "full_path" => "/media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png",
                                    "public_path" => "/home/obeyda/Documents/BI-Tech/WFS/public/media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png"
                                ],
                                "created_at" => "2025-02-18 10:50"
                            ],
                            // ... other items
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/1/media',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Find Report Media',
                'description' => 'Retrieve details of a specific media file attached to a report using its media ID.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.reports.find_media",
                    "result" => [
                        "data" => [
                            "id" => 40,
                            "mediable_type" => "report",
                            "mediable_id" => 1,
                            "type" => "default",
                            "file_name" => "Screenshot from 2025-02-17 14-54-05.png",
                            "mime_type" => "image/png",
                            "path" => "media/report/1/7c2a3eea-7609-4f0f-995a-18959265758a.png",
                            "size" => 580279,
                            "meta_data" => [
                                "original_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                "extension" => "png",
                                "full_path" => "/media/report/1/7c2a3eea-7609-4f0f-995a-18959265758a.png",
                                "public_path" => "/home/obeyda/Documents/BI-Tech/WFS/public/media/report/1/7c2a3eea-7609-4f0f-995a-18959265758a.png"
                            ],
                            "created_at" => "2025-02-18 10:55"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/1/media/find-media/40',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Add Media to Report',
                'description' => 'This endpoint allows attaching a media file (such as an image) to a specific report by providing the media path and type.',
                'example_request' => json_encode([
                    "media" => "media/report/1/7c2a3eea-7609-4f0f-995a-18959265758a.png",
                    "type" => "default",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.reports.add_media",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "title" => "porro",
                            "description" => "Tempore quibusdam molestias est assumenda provident. Voluptate quidem sit atque. Quod pariatur ut eum qui illum quasi aut. Eos voluptatibus et ex aut autem voluptas.",
                            "status" => "others",
                            "latitude" => "70.556674",
                            "longitude" => "9.54656",
                            "last_activity" => "sit",
                            "client_phone" => "229-243-3725",
                            "coordinates" => "necessitatibus",
                            "recipient" => "inventore",
                            "subcategory_previous_activity" => "non",
                            "pipeline_previous_activity" => "animi",
                            "closed_valves_previous_activity" => "in",
                            "working_area" => "reiciendis",
                            "registration_wfm" => "omnis",
                            "last_assignment_wfm" => "voluptatem",
                            "notes" => "architecto",
                            "features" => [
                                [
                                    "id" => 1,
                                    "key" => "status",
                                    "data_type" => "string",
                                    "is_readable" => true,
                                    "is_editable" => true,
                                    "label" => "status",
                                    "value" => null,
                                    "created_at" => null
                                ],
                                [
                                    "id" => 2,
                                    "key" => "priority",
                                    "data_type" => "integer",
                                    "is_readable" => true,
                                    "is_editable" => true,
                                    "label" => "priority",
                                    "value" => null,
                                    "created_at" => null
                                ],
                            ],
                            "neighbourhood" => [
                                "id" => 1,
                                "name" => "Mr. Felton Borer DDS",
                                "description" => "Soluta aut eos magni id. Earum autem tempore ut voluptas laboriosam ratione. Totam ea sunt voluptas et.",
                                "avatar" => "cum",
                                "latitude" => "-57.915955",
                                "longitude" => "-113.969381",
                                "zip" => "91394-6845",
                                "created_at" => "2025-02-03 11:34"
                            ],
                            "media" => [
                                [
                                    "id" => 26,
                                    "mediable_type" => "report",
                                    "mediable_id" => 1,
                                    "type" => "default",
                                    "file_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                    "mime_type" => "image/png",
                                    "path" => "media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png",
                                    "size" => 580279,
                                    "meta_data" => [
                                        "original_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                        "extension" => "png",
                                        "full_path" => "/media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png",
                                        "public_path" => "/home/obeyda/Documents/BI-Tech/WFS/public/media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png"
                                    ],
                                    "created_at" => "2025-02-18 10:50"
                                ],
                            ],
                            "created_at" => "2023-02-01 12:00"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/1/media/add',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Add Multiple Media to Report',
                'description' => 'This endpoint allows attaching multiple media files (such as images) to a specific report. Each file path is provided in the request array.',
                'example_request' => json_encode([
                    "media" => [
                        "media/report/1/7c2a3eea-7609-4f0f-995a-18959265758a.png",
                        "media/report/1/209591a8-fe6f-4214-95ba-64cb34a38119.png",
                    ]
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.reports.add_multiple_media",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "title" => "porro",
                            "description" => "Tempore quibusdam molestias est assumenda provident. Voluptate quidem sit atque. Quod pariatur ut eum qui illum quasi aut. Eos voluptatibus et ex aut autem voluptas.",
                            "status" => "others",
                            "latitude" => "70.556674",
                            "longitude" => "9.54656",
                            "last_activity" => "sit",
                            "client_phone" => "229-243-3725",
                            "coordinates" => "necessitatibus",
                            "recipient" => "inventore",
                            "subcategory_previous_activity" => "non",
                            "pipeline_previous_activity" => "animi",
                            "closed_valves_previous_activity" => "in",
                            "working_area" => "reiciendis",
                            "registration_wfm" => "omnis",
                            "last_assignment_wfm" => "voluptatem",
                            "notes" => "architecto",
                            "features" => [
                                [
                                    "id" => 1,
                                    "key" => "status",
                                    "data_type" => "string",
                                    "is_readable" => true,
                                    "is_editable" => true,
                                    "label" => "status",
                                    "value" => null,
                                    "created_at" => null
                                ],
                                [
                                    "id" => 2,
                                    "key" => "priority",
                                    "data_type" => "integer",
                                    "is_readable" => true,
                                    "is_editable" => true,
                                    "label" => "priority",
                                    "value" => null,
                                    "created_at" => null
                                ],
                                [
                                    "id" => 3,
                                    "key" => "due_date",
                                    "data_type" => "date",
                                    "is_readable" => true,
                                    "is_editable" => true,
                                    "label" => "due_date",
                                    "value" => null,
                                    "created_at" => null
                                ],
                                [
                                    "id" => 4,
                                    "key" => "comments",
                                    "data_type" => "text",
                                    "is_readable" => true,
                                    "is_editable" => false,
                                    "label" => "comments",
                                    "value" => null,
                                    "created_at" => null
                                ],
                                [
                                    "id" => 5,
                                    "key" => "settings",
                                    "data_type" => "json",
                                    "is_readable" => true,
                                    "is_editable" => true,
                                    "label" => "settings",
                                    "value" => null,
                                    "created_at" => null
                                ]
                            ],
                            "neighbourhood" => [
                                "id" => 1,
                                "name" => "Mr. Felton Borer DDS",
                                "description" => "Soluta aut eos magni id. Earum autem tempore ut voluptas laboriosam ratione. Totam ea sunt voluptas et.",
                                "avatar" => "cum",
                                "latitude" => "-57.915955",
                                "longitude" => "-113.969381",
                                "zip" => "91394-6845",
                                "created_at" => "2025-02-03 11:34"
                            ],
                            "media" => [
                                [
                                    "id" => 26,
                                    "mediable_type" => "report",
                                    "mediable_id" => 1,
                                    "type" => "default",
                                    "file_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                    "mime_type" => "image/png",
                                    "path" => "media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png",
                                    "size" => 580279,
                                    "meta_data" => [
                                        "original_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                        "extension" => "png",
                                        "full_path" => "/media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png",
                                        "public_path" => "/home/obeyda/Documents/BI-Tech/WFS/public/media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png"
                                    ],
                                    "created_at" => "2025-02-18 10:50"
                                ],
                                // ... additional media files here ...
                            ],
                            "created_at" => "2023-02-01 12:00"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/1/media/add-multiple',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Remove Media from Report',
                'description' => 'This endpoint allows deleting a specific media file from a report by providing the report ID and media ID in the request URL.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.reports.remove_media",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "title" => "porro",
                            "description" => "Tempore quibusdam molestias est assumenda provident. Voluptate quidem sit atque. Quod pariatur ut eum qui illum quasi aut. Eos voluptatibus et ex aut autem voluptas.",
                            "status" => "others",
                            "latitude" => "70.556674",
                            "longitude" => "9.54656",
                            "last_activity" => "sit",
                            "client_phone" => "229-243-3725",
                            "coordinates" => "necessitatibus",
                            "recipient" => "inventore",
                            "subcategory_previous_activity" => "non",
                            "pipeline_previous_activity" => "animi",
                            "closed_valves_previous_activity" => "in",
                            "working_area" => "reiciendis",
                            "registration_wfm" => "omnis",
                            "last_assignment_wfm" => "voluptatem",
                            "notes" => "architecto",
                            "features" => [
                                [
                                    "id" => 1,
                                    "key" => "status",
                                    "data_type" => "string",
                                    "is_readable" => true,
                                    "is_editable" => true,
                                    "label" => "status",
                                    "value" => null,
                                    "created_at" => null
                                ],
                                [
                                    "id" => 2,
                                    "key" => "priority",
                                    "data_type" => "integer",
                                    "is_readable" => true,
                                    "is_editable" => true,
                                    "label" => "priority",
                                    "value" => null,
                                    "created_at" => null
                                ]
                            ],
                            "neighbourhood" => [
                                "id" => 1,
                                "name" => "Mr. Felton Borer DDS",
                                "description" => "Soluta aut eos magni id. Earum autem tempore ut voluptas laboriosam ratione. Totam ea sunt voluptas et.",
                                "avatar" => "cum",
                                "latitude" => "-57.915955",
                                "longitude" => "-113.969381",
                                "zip" => "91394-6845",
                                "created_at" => "2025-02-03 11:34"
                            ],
                            "media" => [
                                [
                                    "id" => 26,
                                    "mediable_type" => "report",
                                    "mediable_id" => 1,
                                    "type" => "default",
                                    "file_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                    "mime_type" => "image/png",
                                    "path" => "media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png",
                                    "size" => 580279,
                                    "meta_data" => [
                                        "original_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                        "extension" => "png",
                                        "full_path" => "/media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png",
                                        "public_path" => "/home/obeyda/Documents/BI-Tech/WFS/public/media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png"
                                    ],
                                    "created_at" => "2025-02-18 10:50"
                                ],
                                [
                                    "id" => 27,
                                    "mediable_type" => "report",
                                    "mediable_id" => 1,
                                    "type" => "default",
                                    "file_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                    "mime_type" => "image/png",
                                    "path" => "media/report/1/209591a8-fe6f-4214-95ba-64cb34a38119.png",
                                    "size" => 580279,
                                    "meta_data" => [
                                        "original_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                        "extension" => "png",
                                        "full_path" => "/media/report/1/209591a8-fe6f-4214-95ba-64cb34a38119.png",
                                        "public_path" => "/home/obeyda/Documents/BI-Tech/WFS/public/media/report/1/209591a8-fe6f-4214-95ba-64cb34a38119.png"
                                    ],
                                    "created_at" => "2025-02-18 10:51"
                                ]
                            ],
                            "created_at" => "2023-02-01 12:00"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'DELETE',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/1/media/destroy/42',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Bulk Remove Media from Report',
                'description' => 'This endpoint removes multiple media files from a report in a single request. The request body must include an array of `media_ids` to be deleted.',
                'example_request' => json_encode([
                    "media_ids" => [24, 25],
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.reports.remove_media",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "title" => "porro",
                            "description" => "Tempore quibusdam molestias est assumenda provident. Voluptate quidem sit atque. Quod pariatur ut eum qui illum quasi aut. Eos voluptatibus et ex aut autem voluptas.",
                            "status" => "others",
                            "latitude" => "70.556674",
                            "longitude" => "9.54656",
                            "last_activity" => "sit",
                            "client_phone" => "229-243-3725",
                            "coordinates" => "necessitatibus",
                            "recipient" => "inventore",
                            "subcategory_previous_activity" => "non",
                            "pipeline_previous_activity" => "animi",
                            "closed_valves_previous_activity" => "in",
                            "working_area" => "reiciendis",
                            "registration_wfm" => "omnis",
                            "last_assignment_wfm" => "voluptatem",
                            "notes" => "architecto",
                            "features" => [
                                [
                                    "id" => 1,
                                    "key" => "status",
                                    "data_type" => "string",
                                    "is_readable" => true,
                                    "is_editable" => true,
                                    "label" => "status",
                                    "value" => null,
                                    "created_at" => null
                                ],
                                [
                                    "id" => 2,
                                    "key" => "priority",
                                    "data_type" => "integer",
                                    "is_readable" => true,
                                    "is_editable" => true,
                                    "label" => "priority",
                                    "value" => null,
                                    "created_at" => null
                                ]
                            ],
                            "neighbourhood" => [
                                "id" => 1,
                                "name" => "Mr. Felton Borer DDS",
                                "description" => "Soluta aut eos magni id. Earum autem tempore ut voluptas laboriosam ratione. Totam ea sunt voluptas et.",
                                "avatar" => "cum",
                                "latitude" => "-57.915955",
                                "longitude" => "-113.969381",
                                "zip" => "91394-6845",
                                "created_at" => "2025-02-03 11:34"
                            ],
                            "media" => [
                                [
                                    "id" => 26,
                                    "mediable_type" => "report",
                                    "mediable_id" => 1,
                                    "type" => "default",
                                    "file_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                    "mime_type" => "image/png",
                                    "path" => "media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png",
                                    "size" => 580279,
                                    "meta_data" => [
                                        "original_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                        "extension" => "png",
                                        "full_path" => "/media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png",
                                        "public_path" => "/home/obeyda/Documents/BI-Tech/WFS/public/media/report/1/ff833774-5d05-4d44-b623-43e02116e341.png"
                                    ],
                                    "created_at" => "2025-02-18 10:50"
                                ],
                                [
                                    "id" => 27,
                                    "mediable_type" => "report",
                                    "mediable_id" => 1,
                                    "type" => "default",
                                    "file_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                    "mime_type" => "image/png",
                                    "path" => "media/report/1/209591a8-fe6f-4214-95ba-64cb34a38119.png",
                                    "size" => 580279,
                                    "meta_data" => [
                                        "original_name" => "Screenshot from 2025-02-17 14-54-05.png",
                                        "extension" => "png",
                                        "full_path" => "/media/report/1/209591a8-fe6f-4214-95ba-64cb34a38119.png",
                                        "public_path" => "/home/obeyda/Documents/BI-Tech/WFS/public/media/report/1/209591a8-fe6f-4214-95ba-64cb34a38119.png"
                                    ],
                                    "created_at" => "2025-02-18 10:51"
                                ]
                            ],
                            "created_at" => "2023-02-01 12:00"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'DELETE',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/1/media/destroy-multiple',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
        ]);
    }
}
