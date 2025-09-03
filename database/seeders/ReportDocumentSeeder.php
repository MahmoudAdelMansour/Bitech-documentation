<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReportDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('documents')->insert([
            [
                'title' => 'Report Qr-bdf Generate',
                'description' => 'This endpoint generates a QR-based PDF for a specific report. You must provide the report ID along with the current location details (latitude, longitude, and address). A valid Bearer token is required.',
                'example_request' => json_encode([
                    "report_id" => "1000",
                    "current_location[latitude]" => "-88.556531",
                    "current_location[longitude]" => "80.215528",
                    "current_location[address]" => "this is test",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.qr-pdf.generate",
                    "result"=> [
                        "data"=> [
                            "public_url" => "https://unstage.bitech.com.sa/api/v1/qr-pdf/public/pdf/1b6bff93fcda6900d344c31d47ecacf5ae237619fffbc85bf3e1e331893df2e6?lang=ar",
                            "alternate_url"=> "https://unstage.bitech.com.sa/api/v1/qr-pdf/public/pdf/1b6bff93fcda6900d344c31d47ecacf5ae237619fffbc85bf3e1e331893df2e6?lang=en",
                            "qr_code_base64" => "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAUAAAAFAAQMAAAD3XjfpAAAABlBMVEX///8AAABVwtN+AAAACXBIWXMAAA7EAAAOxAGVKw4bAAACp0lEQVRoge2awZWjQAxExfOBIyE4FIcGoRGKQ+Dog19rparqxp7dAHae6IMZ8Pcc6knqkmiza13rv1qOtU1v3t78uLvHH8vz4XGXqxUG8fnY8nLfV/Krv/MufvYaSFUwtHo+Nkq2NSrnHsTD2+215MMLpJwZUcszlZv5swuUjsi71BFZGJf88gJHFs4HszB5RNrPLCwJqoZnREHH78vfxb4YqDX5SwIyzF52/0HUBFOo2Oyjai+UbIn4mt5zpmZcMvYqg7BEY+vvZSkrl60o5btVBrWbTcxGZ5GKoKNdmo8RbTXB/IrlOrd++KR9bR/2erfKYK7UCiC2uFAVtWqPfzIfGXuFwbiRcjACo3hTR/y6MihfzSzcVLxxsw+NK4PwiFmu01C799Y+HyaOUl4XNFPVxk7XuqEOOdGZHPaxCoLoT8MSQTLTAMRup5vcT8FLgs68gzOCy4bZjvTDMC0uVhg0ecSMqOzw0y5xrGirNG6VQfanxvhyGMcedHCTdnYfFUGOPNy52cMBbHaOz552Cl4TRO+KhHM4AEPvCgeQ3cdWHJSFhnLY1DCz11D6S/B6YG79WZ3Q0/vUS7mycD4dQFWwN635rKmGy1RiKlIa1GsL46aWs46ILzojfD/Mdk3QlHdOHW/dMS6aNZ7dR0mQk7KPLl6TD70lQwgWBlW101AbJRub2qqpSG2QjQZcJLsPzUHSV8/03IVBvsRQFjonH5oWYd8bvWtNkF28jrhMOsNB44hktNKgFqJs7+94NKKmxqsVBp3pp2m0apVa2NMdlAWZcJsGIN0/8mHTAKQyqLkZ2zHOOmx69xG1nzpWBtvZu97HIYWv6lQa1LFD/zwItHLq6qXB/ODRH0QUD2/INTHaWmFQmeYs3iJoHN3+UeyLgde61u9bfwCtBsaHXiynTQAAAABJRU5ErkJggg==",
                            "qr_code_url" => "https://unstage.bitech.com.sa//storage/qr-codes/qr_1b6bff93fcda6900d344c31d47ecacf5ae237619fffbc85bf3e1e331893df2e6.png",
                            "pdf_url" => "https://unstage.bitech.com.sa//storage/qr-pdfs/report_HCN-405110810_CCB-4769039546_T-67db71fc696e0_14217_ar_20250709_170808_1b6bff93fcda6900d344c31d47ecacf5ae237619fffbc85bf3e1e331893df2e6.pdf",
                            "expires_at" => "2025-07-11T14:08:08.370509Z",
                            "unique_hash" => "1b6bff93fcda6900d344c31d47ecacf5ae237619fffbc85bf3e1e331893df2e6",
                            "link_id" => 89,
                            "filename" => "report_HCN-405110810_CCB-4769039546_T-67db71fc696e0_14217_ar_20250709_170808_1b6bff93fcda6900d344c31d47ecacf5ae237619fffbc85bf3e1e331893df2e6.pdf",
                            "language" => "ar",
                            "alternate_language" => "en"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/neighbourhood/qr-pdf/generate',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Qr-bdf Links',
                'description' => '',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.qr-pdf.list_links",
                    "result"=> [
                        "data"=> [
                            [
                                "id"=> 113,
                                "unique_hash"=> "b7102b97fc60795154d9488f3516d1261c334861de472ad8cd1d9fafebb702ad",
                                "pdf_path"=> "qr-pdfs/report_HCN-12345_admin 3_T-6821fc7c567a6_34971_ar_20250812_144042_b7102b97fc60795154d9488f3516d1261c334861de472ad8cd1d9fafebb702ad.pdf",
                                "qr_code_path"=> "qr-codes/qr_b7102b97fc60795154d9488f3516d1261c334861de472ad8cd1d9fafebb702ad.png",
                                "location_data"=> [
                                    "latitude"=> 0,
                                    "longitude"=> 0
                                ],
                                "expires_at"=> "2025-08-14 14:40:41",
                                "accessed_times"=> 0,
                                "last_accessed_at"=> null,
                                "status"=> "active",
                                "metadata"=> [
                                    "report_title"=> "admin 3",
                                    "generated_at"=> "2025-08-12T11:40:42.455859Z",
                                    "user_agent"=> "Dart/3.5 (dart:io)",
                                    "ip_address"=> "197.46.9.123",
                                    "filename"=> "report_HCN-12345_admin 3_T-6821fc7c567a6_34971_ar_20250812_144042_b7102b97fc60795154d9488f3516d1261c334861de472ad8cd1d9fafebb702ad.pdf",
                                    "has_media"=> false,
                                    "media_count"=> 0
                                ],
                                "is_expired"=> true,
                                "is_active"=> false,
                                "public_url"=> "https://unstage.bitech.com.sa/api/v1/qr-pdf/public/pdf/b7102b97fc60795154d9488f3516d1261c334861de472ad8cd1d9fafebb702ad",
                                "report"=> [
                                    "title"=> "admin 3",
                                    "description"=> null,
                                    "latitude"=> "24.034131",
                                    "longitude"=> "45.571175",
                                    "last_activity"=> null,
                                    "client_phone"=> null,
                                    "coordinates"=> "24.034131, 45.571175",
                                    "recipient"=> null,
                                    "subcategory_previous_activity"=> null,
                                    "pipeline_previous_activity"=> null,
                                    "closed_valves_previous_activity"=> null,
                                    "working_area"=> null,
                                    "registration_wfm"=> null,
                                    "last_assignment_wfm"=> null,
                                    "notes"=> null,
                                    "neighbourhood_id"=> null,
                                    "status"=> "in_progress",
                                    "team_id"=> null,
                                    "HCN"=> null,
                                    "after_status"=> null,
                                    "availability_team"=> null,
                                    "parent_report_id"=> null,
                                    "is_locked"=> 0,
                                    "lock_reason"=> null,
                                    "locked_at"=> null,
                                    "id"=> 34971,
                                    "custom_fields"=> [
                                        [
                                            "custom_field"=> [
                                                "id"=> 13,
                                                "field_name"=> "حالة التنفيذ",
                                                "field_type"=> "select",
                                                "group_name"=> "Basic Info",
                                                "validation_rules"=> [
                                                    "options"=> [
                                                        "منفذ",
                                                        "مفذ ويحول تسربات",
                                                        "منفذ مسبقا",
                                                        "مكرر",
                                                        "يحتاج تحديد تسربات",
                                                        "يحتاج عزل",
                                                        "عوائق"
                                                    ],
                                                    "required"=> true
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> true,
                                                "show_in_main_menu"=> true,
                                                "is_readable"=> true,
                                                "is_editable"=> true,
                                                "sort_order"=> 1,
                                                "is_filtered"=> 1,
                                                "after_status"=> "open",
                                                "available_to"=> null,
                                                "created_at"=> "2025-04-11 02:41"
                                            ],
                                            "field_value"=> null,
                                            "created_at"=> "2025-08-12 09:46",
                                            "visible"=> true
                                        ],
                                        [
                                            "custom_field"=> [
                                                "id"=> 14,
                                                "field_name"=> "البنود",
                                                "field_type"=> "select",
                                                "group_name"=> "Basic Info",
                                                "validation_rules"=> [
                                                    "options"=> [
                                                        "اصلاح تهريب عداد",
                                                        "اصلاح تهريب توصيلة منزلية من جهة العداد",
                                                        "اصلاح تهريب توصيلة منزلية من أنبوب التوصيلة",
                                                        "اصلاح تهريب توصيلة منزلية من جهة الكلبس",
                                                        "استبدال توصيلة منزلية من الكلبس وحتي العداد",
                                                        "اصلاح تهريب انبوب مياه 100 ملم الي 150 ملم",
                                                        "اصلاح او استبدال صمام مياه حتي 160 ملم",
                                                        "إلغاء طفاية الحريق من القسام او ترحيلها او زرعها",
                                                        "حفر بدون إصلاح (خط)",
                                                        "حفر بدون إصلاح(توصيلة)",
                                                        "اخري"
                                                    ],
                                                    "required"=> true
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> true,
                                                "show_in_main_menu"=> true,
                                                "is_readable"=> true,
                                                "is_editable"=> true,
                                                "sort_order"=> 2,
                                                "is_filtered"=> 1,
                                                "after_status"=> "open",
                                                "available_to"=> null,
                                                "created_at"=> "2025-04-11 03:00"
                                            ],
                                            "field_value"=> null,
                                            "created_at"=> "2025-08-12 09:46",
                                            "visible"=> true
                                        ],
                                        [
                                            "custom_field"=> [
                                                "id"=> 15,
                                                "field_name"=> "طول الاسفلت",
                                                "field_type"=> "float",
                                                "group_name"=> "Basic Info",
                                                "validation_rules"=> [
                                                    "min"=> "0",
                                                    "max"=> "20",
                                                    "required"=> true
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> true,
                                                "show_in_main_menu"=> true,
                                                "is_readable"=> true,
                                                "is_editable"=> true,
                                                "sort_order"=> 3,
                                                "is_filtered"=> 1,
                                                "after_status"=> "open",
                                                "available_to"=> null,
                                                "created_at"=> "2025-04-11 03:21"
                                            ],
                                            "field_value"=> null,
                                            "created_at"=> "2025-08-12 09:46",
                                            "visible"=> true
                                        ],
                                        [
                                            "custom_field"=> [
                                                "id"=> 16,
                                                "field_name"=> "عرض الاسفلت",
                                                "field_type"=> "float",
                                                "group_name"=> "Basic Info",
                                                "validation_rules"=> [
                                                    "min"=> "0",
                                                    "max"=> "20",
                                                    "required"=> true
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> true,
                                                "show_in_main_menu"=> true,
                                                "is_readable"=> true,
                                                "is_editable"=> true,
                                                "sort_order"=> 4,
                                                "is_filtered"=> 1,
                                                "after_status"=> "open",
                                                "available_to"=> null,
                                                "created_at"=> "2025-04-11 03:21"
                                            ],
                                            "field_value"=> null,
                                            "created_at"=> "2025-08-12 09:46",
                                            "visible"=> true
                                        ],
                                        [
                                            "custom_field"=>  [
                                                "id"=> 17,
                                                "field_name"=> "طول اسفلت اضافي",
                                                "field_type"=> "float",
                                                "group_name"=> "Basic Info",
                                                "validation_rules"=> [
                                                    "min"=> "0",
                                                    "max"=> "20",
                                                    "required"=> false
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> true,
                                                "show_in_main_menu"=> true,
                                                "is_readable"=> true,
                                                "is_editable"=> true,
                                                "sort_order"=> 5,
                                                "is_filtered"=> 1,
                                                "after_status"=> "resolved",
                                                "available_to"=> null,
                                                "created_at"=> "2025-04-11 03:22"
                                            ],
                                            "field_value"=> null,
                                            "created_at"=> "2025-08-12 09:46",
                                            "visible"=> true
                                        ],
                                        [
                                            "custom_field"=> [
                                                "id"=> 18,
                                                "field_name"=> "عرض اسفلت اضافي",
                                                "field_type"=> "float",
                                                "group_name"=> "Basic Info",
                                                "validation_rules"=> [
                                                    "min"=> "0",
                                                    "max"=> "20",
                                                    "required"=> false
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> true,
                                                "show_in_main_menu"=> true,
                                                "is_readable"=> true,
                                                "is_editable"=> true,
                                                "sort_order"=> 0,
                                                "is_filtered"=> 1,
                                                "after_status"=> "resolved",
                                                "available_to"=> null,
                                                "created_at"=> "2025-04-11 03:23"
                                            ],
                                            "field_value"=> null,
                                            "created_at"=> "2025-08-12 09:46",
                                            "visible"=> true
                                        ]
                                    ],
                                    "media"=> [],
                                    "status_history"=> [
                                        [
                                            "status"=> "open",
                                            "date"=> "2025-08-12T06:46:31.000000Z",
                                            "user"=> "Admin2"
                                        ],
                                        [
                                            "status"=> "in_progress",
                                            "date"=> "2025-08-13T14:46:45.000000Z",
                                            "user"=> "Admin2"
                                        ],
                                    ],
                                    "team"=> [
                                        "id"=> 19,
                                        "name"=> "test 2"
                                    ],
                                    "is_available_to_team"=> true,
                                    "availability_teams"=> [],
                                    "created_at"=> "2025-08-12 09:46",
                                    "field_visibility"=> [
                                        "has_attended"=> false,
                                        "restricted_fields"=> [
                                            "Priority",
                                            "HCN",
                                            "description",
                                            "working_area",
                                            "team_id"
                                        ],
                                    ],
                                ],
                                "user"=> [
                                    "id"=> 43,
                                    "name"=> "Team Leader",
                                    "email"=> "admin@team.com",
                                    "employment_number"=> null,
                                    "phone"=> "012345678",
                                    "position"=> null,
                                    "date_of_hire"=> null,
                                    "status"=> "active",
                                    "department_id"=> 2,
                                    "theme"=> "default",
                                    "theme_color"=> null,
                                    "team_id"=> 3,
                                    "team_leader_tag"=> "T-67cf36addcc03",
                                    "team_member_tag"=> "T-680bf86500ca9",
                                    "roles"=> [
                                        "Team Leader"
                                    ],
                                    "permissions"=> [
                                        "CONFIGURE_WIDGET"=> true,
                                        "CREATE_ACTIVITYLOG"=> false,
                                        "CREATE_CHART"=> false,
                                        "CREATE_CUSTOMFIELD"=> false,
                                        "CREATE_DASHBOARD"=> false,
                                        "CREATE_DASHBOARDCARD"=> true,
                                        "CREATE_DEPARTMENT"=> false,
                                        "CREATE_DRILLINGPERMITREQUEST"=> true,
                                        "CREATE_FIELDVISIBILITYRULE"=> false,
                                        "CREATE_FILE"=> false,
                                        "CREATE_NEIGHBOURHOOD"=> false,
                                        "CREATE_PERMISSION"=> false,
                                        "CREATE_QRPDFLINK"=> false,
                                        "CREATE_REPORT"=> true,
                                        "CREATE_REPORTIMAGE"=> true,
                                        "CREATE_ROLE"=> false,
                                        "CREATE_SETTING"=> false,
                                        "CREATE_STATICFIELD"=> false,
                                        "CREATE_TEAM"=> false,
                                        "CREATE_USER"=> true,
                                        "CREATE_VIOLATION"=> true,
                                        "CREATE_VIOLATIONISSUINGPARTY"=> true,
                                        "CREATE_WAREHOUSE_AUDIT_LOG"=> false,
                                        "CREATE_WAREHOUSE_FULFILLMENT"=> false,
                                        "CREATE_WAREHOUSE_INVENTORY"=> false,
                                        "CREATE_WAREHOUSE_ITEM"=> false,
                                        "CREATE_WAREHOUSE_REQUEST"=> true,
                                        "CREATE_WIDGET"=> false,
                                        "CUSTOMIZE_DASHBOARD"=> false,
                                        "DELETE_ACTIVITYLOG"=> false,
                                        "DELETE_CHART"=> false,
                                        "DELETE_CUSTOMFIELD"=> false,
                                        "DELETE_DASHBOARD"=> false,
                                        "DELETE_DASHBOARDCARD"=> false,
                                        "DELETE_DEPARTMENT"=> false,
                                        "DELETE_DRILLINGPERMITREQUEST"=> false,
                                        "DELETE_FIELDVISIBILITYRULE"=> false,
                                        "DELETE_FILE"=> false,
                                        "DELETE_NEIGHBOURHOOD"=> false,
                                        "DELETE_PERMISSION"=> false,
                                        "DELETE_QRPDFLINK"=> false,
                                        "DELETE_REPORT"=> false,
                                        "DELETE_REPORTIMAGE"=> false,
                                        "DELETE_ROLE"=> false,
                                        "DELETE_SETTING"=> false,
                                        "DELETE_STATICFIELD"=> false,
                                        "DELETE_TEAM"=> false,
                                        "DELETE_USER"=> false,
                                        "DELETE_VIOLATION"=> false,
                                        "DELETE_VIOLATIONISSUINGPARTY"=> false,
                                        "DELETE_WAREHOUSE_AUDIT_LOG"=> false,
                                        "DELETE_WAREHOUSE_FULFILLMENT"=> false,
                                        "DELETE_WAREHOUSE_INVENTORY"=> false,
                                        "DELETE_WAREHOUSE_ITEM"=> false,
                                        "DELETE_WAREHOUSE_REQUEST"=> false,
                                        "DELETE_WIDGET"=> false,
                                        "EXPORT_CHART"=> true,
                                        "PERMA_DELETE_DEPARTMENT"=> false,
                                        "PERMA_DELETE_FILE"=> false,
                                        "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                        "PERMA_DELETE_REPORT"=> false,
                                        "PERMA_DELETE_REPORTIMAGE"=> false,
                                        "PERMA_DELETE_TEAM"=> false,
                                        "PERMA_DELETE_VIOLATION"=> false,
                                        "PERMA_DELETE_WAREHOUSE_ITEM"=> false,
                                        "RESTORE_DEPARTMENT"=> false,
                                        "RESTORE_FILE"=> false,
                                        "RESTORE_NEIGHBOURHOOD"=> false,
                                        "RESTORE_REPORT"=> false,
                                        "RESTORE_REPORTIMAGE"=> false,
                                        "RESTORE_TEAM"=> false,
                                        "RESTORE_VIOLATION"=> false,
                                        "RESTORE_WAREHOUSE_ITEM"=> false,
                                        "UPDATE_ACTIVITYLOG"=> false,
                                        "UPDATE_CHART"=> false,
                                        "UPDATE_CUSTOMFIELD"=> false,
                                        "UPDATE_DASHBOARD"=> false,
                                        "UPDATE_DASHBOARDCARD"=> true,
                                        "UPDATE_DEPARTMENT"=> false,
                                        "UPDATE_DRILLINGPERMITREQUEST"=> true,
                                        "UPDATE_FIELDVISIBILITYRULE"=> false,
                                        "UPDATE_FILE"=> false,
                                        "UPDATE_NEIGHBOURHOOD"=> false,
                                        "UPDATE_PERMISSION"=> false,
                                        "UPDATE_QRPDFLINK"=> false,
                                        "UPDATE_REPORT"=> true,
                                        "UPDATE_REPORTIMAGE"=> true,
                                        "UPDATE_ROLE"=> false,
                                        "UPDATE_SETTING"=> false,
                                        "UPDATE_STATICFIELD"=> false,
                                        "UPDATE_TEAM"=> true,
                                        "UPDATE_USER"=> true,
                                        "UPDATE_VIOLATION"=> true,
                                        "UPDATE_VIOLATIONISSUINGPARTY"=> true,
                                        "UPDATE_WAREHOUSE_AUDIT_LOG"=> false,
                                        "UPDATE_WAREHOUSE_FULFILLMENT"=> false,
                                        "UPDATE_WAREHOUSE_INVENTORY"=> false,
                                        "UPDATE_WAREHOUSE_ITEM"=> false,
                                        "UPDATE_WAREHOUSE_REQUEST"=> true,
                                        "UPDATE_WIDGET"=> false,
                                        "VIEW_ACTIVITYLOG"=> false,
                                        "VIEW_ATTENDANCE"=> true,
                                        "VIEW_ATTENDANCE_HISTORY"=> true,
                                        "VIEW_CHART"=> true,
                                        "VIEW_CUSTOMFIELD"=> false,
                                        "VIEW_DASHBOARD"=> true,
                                        "VIEW_DASHBOARDCARD"=> true,
                                        "VIEW_DEPARTMENT"=> false,
                                        "VIEW_DRILLINGPERMITREQUEST"=> true,
                                        "VIEW_FIELDVISIBILITYRULE"=> false,
                                        "VIEW_FILE"=> false,
                                        "VIEW_NEIGHBOURHOOD"=> false,
                                        "VIEW_PERMISSION"=> false,
                                        "VIEW_QRPDFLINK"=> false,
                                        "VIEW_REPORT"=> true,
                                        "VIEW_REPORTANALYTICS"=> true,
                                        "VIEW_REPORTASSIGNMENTMAP"=> true,
                                        "VIEW_REPORTIMAGE"=> true,
                                        "VIEW_ROLE"=> false,
                                        "VIEW_SETTING"=> false,
                                        "VIEW_STATICFIELD"=> false,
                                        "VIEW_TEAM"=> true,
                                        "VIEW_USER"=> true,
                                        "VIEW_VIOLATION"=> true,
                                        "VIEW_VIOLATIONISSUINGPARTY"=> true,
                                        "VIEW_WAREHOUSE_ANALYTICS"=> true,
                                        "VIEW_WAREHOUSE_AUDIT_LOG"=> false,
                                        "VIEW_WAREHOUSE_FULFILLMENT"=> false,
                                        "VIEW_WAREHOUSE_INVENTORY"=> true,
                                        "VIEW_WAREHOUSE_ITEM"=> true,
                                        "VIEW_WAREHOUSE_REQUEST"=> true,
                                        "VIEW_WIDGET"=> true
                                    ],
                                    "created_at"=> "2025-06-30 05:39"
                                ],
                                "generated_by_user"=> null
                            ],
                            "pagination"=> [
                                "total"=> 32,
                                "count"=> 10,
                                "per_page"=> 10,
                                "current_page"=> 1,
                                "total_pages"=> 4,
                                "has_more"=> true
                            ]

                        ],
                        "errors"=> null
                    ],
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https=>//unstage.bitech.com.sa/api/v1/neighbourhood/qr-pdf/links',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Qr-bdf Links By ID',
                'description' => '',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.qr-pdf.get_link_details",
                    "result"=> [
                        "data"=> [
                            [
                                "id"=> 113,
                                "unique_hash"=> "b7102b97fc60795154d9488f3516d1261c334861de472ad8cd1d9fafebb702ad",
                                "pdf_path"=> "qr-pdfs/report_HCN-12345_admin 3_T-6821fc7c567a6_34971_ar_20250812_144042_b7102b97fc60795154d9488f3516d1261c334861de472ad8cd1d9fafebb702ad.pdf",
                                "qr_code_path"=> "qr-codes/qr_b7102b97fc60795154d9488f3516d1261c334861de472ad8cd1d9fafebb702ad.png",
                                "location_data"=> [
                                    "latitude"=> 0,
                                    "longitude"=> 0
                                ],
                                "expires_at"=> "2025-08-14 14:40:41",
                                "accessed_times"=> 0,
                                "last_accessed_at"=> null,
                                "status"=> "active",
                                "metadata"=> [
                                    "report_title"=> "admin 3",
                                    "generated_at"=> "2025-08-12T11:40:42.455859Z",
                                    "user_agent"=> "Dart/3.5 (dart:io)",
                                    "ip_address"=> "197.46.9.123",
                                    "filename"=> "report_HCN-12345_admin 3_T-6821fc7c567a6_34971_ar_20250812_144042_b7102b97fc60795154d9488f3516d1261c334861de472ad8cd1d9fafebb702ad.pdf",
                                    "has_media"=> false,
                                    "media_count"=> 0
                                ],
                                "is_expired"=> true,
                                "is_active"=> false,
                                "public_url"=> "https://unstage.bitech.com.sa/api/v1/qr-pdf/public/pdf/b7102b97fc60795154d9488f3516d1261c334861de472ad8cd1d9fafebb702ad",
                                "report"=> [
                                    "title"=> "admin 3",
                                    "description"=> null,
                                    "latitude"=> "24.034131",
                                    "longitude"=> "45.571175",
                                    "last_activity"=> null,
                                    "client_phone"=> null,
                                    "coordinates"=> "24.034131, 45.571175",
                                    "recipient"=> null,
                                    "subcategory_previous_activity"=> null,
                                    "pipeline_previous_activity"=> null,
                                    "closed_valves_previous_activity"=> null,
                                    "working_area"=> null,
                                    "registration_wfm"=> null,
                                    "last_assignment_wfm"=> null,
                                    "notes"=> null,
                                    "neighbourhood_id"=> null,
                                    "status"=> "in_progress",
                                    "team_id"=> null,
                                    "HCN"=> null,
                                    "after_status"=> null,
                                    "availability_team"=> null,
                                    "parent_report_id"=> null,
                                    "is_locked"=> 0,
                                    "lock_reason"=> null,
                                    "locked_at"=> null,
                                    "id"=> 34971,
                                    "custom_fields"=> [
                                        [
                                            "custom_field"=> [
                                                "id"=> 13,
                                                "field_name"=> "حالة التنفيذ",
                                                "field_type"=> "select",
                                                "group_name"=> "Basic Info",
                                                "validation_rules"=> [
                                                    "options"=> [
                                                        "منفذ",
                                                        "مفذ ويحول تسربات",
                                                        "منفذ مسبقا",
                                                        "مكرر",
                                                        "يحتاج تحديد تسربات",
                                                        "يحتاج عزل",
                                                        "عوائق"
                                                    ],
                                                    "required"=> true
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> true,
                                                "show_in_main_menu"=> true,
                                                "is_readable"=> true,
                                                "is_editable"=> true,
                                                "sort_order"=> 1,
                                                "is_filtered"=> 1,
                                                "after_status"=> "open",
                                                "available_to"=> null,
                                                "created_at"=> "2025-04-11 02:41"
                                            ],
                                            "field_value"=> null,
                                            "created_at"=> "2025-08-12 09:46",
                                            "visible"=> true
                                        ],
                                        [
                                            "custom_field"=> [
                                                "id"=> 14,
                                                "field_name"=> "البنود",
                                                "field_type"=> "select",
                                                "group_name"=> "Basic Info",
                                                "validation_rules"=> [
                                                    "options"=> [
                                                        "اصلاح تهريب عداد",
                                                        "اصلاح تهريب توصيلة منزلية من جهة العداد",
                                                        "اصلاح تهريب توصيلة منزلية من أنبوب التوصيلة",
                                                        "اصلاح تهريب توصيلة منزلية من جهة الكلبس",
                                                        "استبدال توصيلة منزلية من الكلبس وحتي العداد",
                                                        "اصلاح تهريب انبوب مياه 100 ملم الي 150 ملم",
                                                        "اصلاح او استبدال صمام مياه حتي 160 ملم",
                                                        "إلغاء طفاية الحريق من القسام او ترحيلها او زرعها",
                                                        "حفر بدون إصلاح (خط)",
                                                        "حفر بدون إصلاح(توصيلة)",
                                                        "اخري"
                                                    ],
                                                    "required"=> true
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> true,
                                                "show_in_main_menu"=> true,
                                                "is_readable"=> true,
                                                "is_editable"=> true,
                                                "sort_order"=> 2,
                                                "is_filtered"=> 1,
                                                "after_status"=> "open",
                                                "available_to"=> null,
                                                "created_at"=> "2025-04-11 03:00"
                                            ],
                                            "field_value"=> null,
                                            "created_at"=> "2025-08-12 09:46",
                                            "visible"=> true
                                        ],
                                        [
                                            "custom_field"=> [
                                                "id"=> 15,
                                                "field_name"=> "طول الاسفلت",
                                                "field_type"=> "float",
                                                "group_name"=> "Basic Info",
                                                "validation_rules"=> [
                                                    "min"=> "0",
                                                    "max"=> "20",
                                                    "required"=> true
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> true,
                                                "show_in_main_menu"=> true,
                                                "is_readable"=> true,
                                                "is_editable"=> true,
                                                "sort_order"=> 3,
                                                "is_filtered"=> 1,
                                                "after_status"=> "open",
                                                "available_to"=> null,
                                                "created_at"=> "2025-04-11 03:21"
                                            ],
                                            "field_value"=> null,
                                            "created_at"=> "2025-08-12 09:46",
                                            "visible"=> true
                                        ],
                                        [
                                            "custom_field"=> [
                                                "id"=> 16,
                                                "field_name"=> "عرض الاسفلت",
                                                "field_type"=> "float",
                                                "group_name"=> "Basic Info",
                                                "validation_rules"=> [
                                                    "min"=> "0",
                                                    "max"=> "20",
                                                    "required"=> true
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> true,
                                                "show_in_main_menu"=> true,
                                                "is_readable"=> true,
                                                "is_editable"=> true,
                                                "sort_order"=> 4,
                                                "is_filtered"=> 1,
                                                "after_status"=> "open",
                                                "available_to"=> null,
                                                "created_at"=> "2025-04-11 03:21"
                                            ],
                                            "field_value"=> null,
                                            "created_at"=> "2025-08-12 09:46",
                                            "visible"=> true
                                        ],
                                        [
                                            "custom_field"=>  [
                                                "id"=> 17,
                                                "field_name"=> "طول اسفلت اضافي",
                                                "field_type"=> "float",
                                                "group_name"=> "Basic Info",
                                                "validation_rules"=> [
                                                    "min"=> "0",
                                                    "max"=> "20",
                                                    "required"=> false
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> true,
                                                "show_in_main_menu"=> true,
                                                "is_readable"=> true,
                                                "is_editable"=> true,
                                                "sort_order"=> 5,
                                                "is_filtered"=> 1,
                                                "after_status"=> "resolved",
                                                "available_to"=> null,
                                                "created_at"=> "2025-04-11 03:22"
                                            ],
                                            "field_value"=> null,
                                            "created_at"=> "2025-08-12 09:46",
                                            "visible"=> true
                                        ],
                                        [
                                            "custom_field"=> [
                                                "id"=> 18,
                                                "field_name"=> "عرض اسفلت اضافي",
                                                "field_type"=> "float",
                                                "group_name"=> "Basic Info",
                                                "validation_rules"=> [
                                                    "min"=> "0",
                                                    "max"=> "20",
                                                    "required"=> false
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> true,
                                                "show_in_main_menu"=> true,
                                                "is_readable"=> true,
                                                "is_editable"=> true,
                                                "sort_order"=> 0,
                                                "is_filtered"=> 1,
                                                "after_status"=> "resolved",
                                                "available_to"=> null,
                                                "created_at"=> "2025-04-11 03:23"
                                            ],
                                            "field_value"=> null,
                                            "created_at"=> "2025-08-12 09:46",
                                            "visible"=> true
                                        ]
                                    ],
                                    "media"=> [],
                                    "status_history"=> [
                                        [
                                            "status"=> "open",
                                            "date"=> "2025-08-12T06:46:31.000000Z",
                                            "user"=> "Admin2"
                                        ],
                                        [
                                            "status"=> "in_progress",
                                            "date"=> "2025-08-13T14:46:45.000000Z",
                                            "user"=> "Admin2"
                                        ],
                                    ],
                                    "team"=> [
                                        "id"=> 19,
                                        "name"=> "test 2"
                                    ],
                                    "is_available_to_team"=> true,
                                    "availability_teams"=> [],
                                    "created_at"=> "2025-08-12 09:46",
                                    "field_visibility"=> [
                                        "has_attended"=> false,
                                        "restricted_fields"=> [
                                            "Priority",
                                            "HCN",
                                            "description",
                                            "working_area",
                                            "team_id"
                                        ],
                                    ],
                                ],
                                "user"=> [
                                    "id"=> 43,
                                    "name"=> "Team Leader",
                                    "email"=> "admin@team.com",
                                    "employment_number"=> null,
                                    "phone"=> "012345678",
                                    "position"=> null,
                                    "date_of_hire"=> null,
                                    "status"=> "active",
                                    "department_id"=> 2,
                                    "theme"=> "default",
                                    "theme_color"=> null,
                                    "team_id"=> 3,
                                    "team_leader_tag"=> "T-67cf36addcc03",
                                    "team_member_tag"=> "T-680bf86500ca9",
                                    "roles"=> [
                                        "Team Leader"
                                    ],
                                    "permissions"=> [
                                        "CONFIGURE_WIDGET"=> true,
                                        "CREATE_ACTIVITYLOG"=> false,
                                        "CREATE_CHART"=> false,
                                        "CREATE_CUSTOMFIELD"=> false,
                                        "CREATE_DASHBOARD"=> false,
                                        "CREATE_DASHBOARDCARD"=> true,
                                        "CREATE_DEPARTMENT"=> false,
                                        "CREATE_DRILLINGPERMITREQUEST"=> true,
                                        "CREATE_FIELDVISIBILITYRULE"=> false,
                                        "CREATE_FILE"=> false,
                                        "CREATE_NEIGHBOURHOOD"=> false,
                                        "CREATE_PERMISSION"=> false,
                                        "CREATE_QRPDFLINK"=> false,
                                        "CREATE_REPORT"=> true,
                                        "CREATE_REPORTIMAGE"=> true,
                                        "CREATE_ROLE"=> false,
                                        "CREATE_SETTING"=> false,
                                        "CREATE_STATICFIELD"=> false,
                                        "CREATE_TEAM"=> false,
                                        "CREATE_USER"=> true,
                                        "CREATE_VIOLATION"=> true,
                                        "CREATE_VIOLATIONISSUINGPARTY"=> true,
                                        "CREATE_WAREHOUSE_AUDIT_LOG"=> false,
                                        "CREATE_WAREHOUSE_FULFILLMENT"=> false,
                                        "CREATE_WAREHOUSE_INVENTORY"=> false,
                                        "CREATE_WAREHOUSE_ITEM"=> false,
                                        "CREATE_WAREHOUSE_REQUEST"=> true,
                                        "CREATE_WIDGET"=> false,
                                        "CUSTOMIZE_DASHBOARD"=> false,
                                        "DELETE_ACTIVITYLOG"=> false,
                                        "DELETE_CHART"=> false,
                                        "DELETE_CUSTOMFIELD"=> false,
                                        "DELETE_DASHBOARD"=> false,
                                        "DELETE_DASHBOARDCARD"=> false,
                                        "DELETE_DEPARTMENT"=> false,
                                        "DELETE_DRILLINGPERMITREQUEST"=> false,
                                        "DELETE_FIELDVISIBILITYRULE"=> false,
                                        "DELETE_FILE"=> false,
                                        "DELETE_NEIGHBOURHOOD"=> false,
                                        "DELETE_PERMISSION"=> false,
                                        "DELETE_QRPDFLINK"=> false,
                                        "DELETE_REPORT"=> false,
                                        "DELETE_REPORTIMAGE"=> false,
                                        "DELETE_ROLE"=> false,
                                        "DELETE_SETTING"=> false,
                                        "DELETE_STATICFIELD"=> false,
                                        "DELETE_TEAM"=> false,
                                        "DELETE_USER"=> false,
                                        "DELETE_VIOLATION"=> false,
                                        "DELETE_VIOLATIONISSUINGPARTY"=> false,
                                        "DELETE_WAREHOUSE_AUDIT_LOG"=> false,
                                        "DELETE_WAREHOUSE_FULFILLMENT"=> false,
                                        "DELETE_WAREHOUSE_INVENTORY"=> false,
                                        "DELETE_WAREHOUSE_ITEM"=> false,
                                        "DELETE_WAREHOUSE_REQUEST"=> false,
                                        "DELETE_WIDGET"=> false,
                                        "EXPORT_CHART"=> true,
                                        "PERMA_DELETE_DEPARTMENT"=> false,
                                        "PERMA_DELETE_FILE"=> false,
                                        "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                        "PERMA_DELETE_REPORT"=> false,
                                        "PERMA_DELETE_REPORTIMAGE"=> false,
                                        "PERMA_DELETE_TEAM"=> false,
                                        "PERMA_DELETE_VIOLATION"=> false,
                                        "PERMA_DELETE_WAREHOUSE_ITEM"=> false,
                                        "RESTORE_DEPARTMENT"=> false,
                                        "RESTORE_FILE"=> false,
                                        "RESTORE_NEIGHBOURHOOD"=> false,
                                        "RESTORE_REPORT"=> false,
                                        "RESTORE_REPORTIMAGE"=> false,
                                        "RESTORE_TEAM"=> false,
                                        "RESTORE_VIOLATION"=> false,
                                        "RESTORE_WAREHOUSE_ITEM"=> false,
                                        "UPDATE_ACTIVITYLOG"=> false,
                                        "UPDATE_CHART"=> false,
                                        "UPDATE_CUSTOMFIELD"=> false,
                                        "UPDATE_DASHBOARD"=> false,
                                        "UPDATE_DASHBOARDCARD"=> true,
                                        "UPDATE_DEPARTMENT"=> false,
                                        "UPDATE_DRILLINGPERMITREQUEST"=> true,
                                        "UPDATE_FIELDVISIBILITYRULE"=> false,
                                        "UPDATE_FILE"=> false,
                                        "UPDATE_NEIGHBOURHOOD"=> false,
                                        "UPDATE_PERMISSION"=> false,
                                        "UPDATE_QRPDFLINK"=> false,
                                        "UPDATE_REPORT"=> true,
                                        "UPDATE_REPORTIMAGE"=> true,
                                        "UPDATE_ROLE"=> false,
                                        "UPDATE_SETTING"=> false,
                                        "UPDATE_STATICFIELD"=> false,
                                        "UPDATE_TEAM"=> true,
                                        "UPDATE_USER"=> true,
                                        "UPDATE_VIOLATION"=> true,
                                        "UPDATE_VIOLATIONISSUINGPARTY"=> true,
                                        "UPDATE_WAREHOUSE_AUDIT_LOG"=> false,
                                        "UPDATE_WAREHOUSE_FULFILLMENT"=> false,
                                        "UPDATE_WAREHOUSE_INVENTORY"=> false,
                                        "UPDATE_WAREHOUSE_ITEM"=> false,
                                        "UPDATE_WAREHOUSE_REQUEST"=> true,
                                        "UPDATE_WIDGET"=> false,
                                        "VIEW_ACTIVITYLOG"=> false,
                                        "VIEW_ATTENDANCE"=> true,
                                        "VIEW_ATTENDANCE_HISTORY"=> true,
                                        "VIEW_CHART"=> true,
                                        "VIEW_CUSTOMFIELD"=> false,
                                        "VIEW_DASHBOARD"=> true,
                                        "VIEW_DASHBOARDCARD"=> true,
                                        "VIEW_DEPARTMENT"=> false,
                                        "VIEW_DRILLINGPERMITREQUEST"=> true,
                                        "VIEW_FIELDVISIBILITYRULE"=> false,
                                        "VIEW_FILE"=> false,
                                        "VIEW_NEIGHBOURHOOD"=> false,
                                        "VIEW_PERMISSION"=> false,
                                        "VIEW_QRPDFLINK"=> false,
                                        "VIEW_REPORT"=> true,
                                        "VIEW_REPORTANALYTICS"=> true,
                                        "VIEW_REPORTASSIGNMENTMAP"=> true,
                                        "VIEW_REPORTIMAGE"=> true,
                                        "VIEW_ROLE"=> false,
                                        "VIEW_SETTING"=> false,
                                        "VIEW_STATICFIELD"=> false,
                                        "VIEW_TEAM"=> true,
                                        "VIEW_USER"=> true,
                                        "VIEW_VIOLATION"=> true,
                                        "VIEW_VIOLATIONISSUINGPARTY"=> true,
                                        "VIEW_WAREHOUSE_ANALYTICS"=> true,
                                        "VIEW_WAREHOUSE_AUDIT_LOG"=> false,
                                        "VIEW_WAREHOUSE_FULFILLMENT"=> false,
                                        "VIEW_WAREHOUSE_INVENTORY"=> true,
                                        "VIEW_WAREHOUSE_ITEM"=> true,
                                        "VIEW_WAREHOUSE_REQUEST"=> true,
                                        "VIEW_WIDGET"=> true
                                    ],
                                    "created_at"=> "2025-06-30 05:39"
                                ],
                                "generated_by_user"=> null
                            ],
                            "pagination"=> [
                                "total"=> 32,
                                "count"=> 10,
                                "per_page"=> 10,
                                "current_page"=> 1,
                                "total_pages"=> 4,
                                "has_more"=> true
                            ]

                        ],
                        "errors"=> null
                    ],
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https=>//unstage.bitech.com.sa/api/v1/neighbourhood/qr-pdf/links/1',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Image Update',
                'description' => 'Uploads or updates images for a specific report, with optional comments for each image',
                'example_request' => json_encode([
                    "image[]" => "image/1c3e2e6a7a0972875c9934cd7fcfe571.png",
                    "comments[]" => "this is test",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 201,
                    "title"=> "base.title_success",
                    "message"=> "base.report_images.upload_success",
                    "result"=> [
                        "data"=> [
                            "uploaded_count"=> 1,
                            "images"=> [
                                [
                                    "report_id"=> 13643,
                                    "user_id"=> 20,
                                    "original_filename"=> "Screenshot from 2025-06-18 16-03-05.png",
                                    "encrypted_filename"=> "1c3e2e6a7a0972875c9934cd7fcfe571.png",
                                    "comment"=> "this is test",
                                    "mime_type"=> "image/png",
                                    "file_size"=> 1059400,
                                    "metadata"=> [
                                    "upload_ip"=> "127.0.0.1",
                                        "user_agent"=> "PostmanRuntime/7.37.3",
                                        "upload_timestamp"=> "2025-06-19T11:42:34.783204Z"
                                    ],
                                    "updated_at"=> "2025-06-19T11:42:34.000000Z",
                                    "created_at"=> "2025-06-19T11:42:34.000000Z",
                                    "id"=> 10
                                ],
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/13643/images/upload',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Image List',
                'description' => 'Retrieves a list of all images associated with a given report, including metadata, uploader details, and comments.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.report_images.list",
                    "result"=> [
                        "data"=> [
                            "report_id"=> 13643,
                            "image_count"=> 6,
                            "images"=> [
                                [
                                    "id"=> 10,
                                    "url"=> "http://127.0.0.1=>8000/api/v1/report/13643/images/10/view?token=eyJpdiI6IkxRNStDUm1sVWZERTB3OFZsRENXSmc9PSIsInZhbHVlIjoiV2svSk0yMlVMcm1rc2dIN1JucTk5dlZkVTN1N1N6UXFub2FmVG40dkRlbmdxSFJNcEwwNVpPcXN6ZzhaYkx2d3J0SHVCTTdQRm9IclAvOXZUVVFUQmFJZk91NGJWaFhCaU04dXg1RzJsc289IiwibWFjIjoiNjMwZDY1YmVjOTY1MjcxNWU3NDg2NTU1YWM1OTZmYjc0Njk4NDQ4OGY3NWJlMmQ4YzU0ZjI4N2VjMzQ5ZTk1OCIsInRhZyI6IiJ9",
                                    "comment"=> "this is test",
                                    "uploaded_by"=> "Admin",
                                    "uploaded_at"=> "2025-06-19 11:42:34",
                                    "original_filename"=> "Screenshot from 2025-06-18 16-03-05.png",
                                    "file_size"=> 1059400,
                                    "mime_type"=> "image/png"
                                ],
                                [
                                    "id"=> 8,
                                    "url"=> "http://127.0.0.1:8000/api/v1/report/13643/images/8/view?token=eyJpdiI6IjNBUnppUThEb0ZaRmltZEpMWXNlNmc9PSIsInZhbHVlIjoiN1M2bmR0eTV2MkpSZjIvVEE2L2hEYTY1enB2MXpPMnVRd0NZVlVGVXhqdHYvaHp3cGN5VGhwTm9GWitJVTd2V0JWYk5kNXBwVDlRbE4vVDh0V3M0d2ozc1NUc3JtMmVoVk1lbk5qdHhEME09IiwibWFjIjoiOTI4YzczMTYwMzk3NjFmYWMxMDMxZGU0NmZjYTEyZDUwZjVhZTgzNWY4MjI2YzM5NDNjZjNjNTRjYTQxOWQ3MSIsInRhZyI6IiJ9",
                                    "comment"=> "this is test",
                                    "uploaded_by"=> "Admin",
                                    "uploaded_at"=> "2025-06-19 11:41:48",
                                    "original_filename"=> "Screenshot from 2025-06-18 16-03-05.png",
                                    "file_size"=> 1059400,
                                    "mime_type"=> "image/png"
                                ],
                                [
                                    "id"=> 9,
                                    "url"=> "http://127.0.0.1:8000/api/v1/report/13643/images/9/view?token=eyJpdiI6IndsQldEZy91bExyMVVrU1AvOGovOGc9PSIsInZhbHVlIjoiS3pmTENSTzFoVVFBV05nSzVPZkd2OFJDVnhCODNnWnpUMXgzaVRYY2FrWHZBU0gvUU1IYjBUQlMxcndhb1hROEZIM0ZYM0lHeE1PQWtpelFJblZocEl3YzZKY3F1UFJDaXBEbWRYelcycVE9IiwibWFjIjoiZjY5NDM5NmE1YjNhNDliYWViNTM2NmFiMDBlNjVkZGRkNjViZjZjZGY0YjNjOTYyOWY3MTRhYzczMmY2MjhlOCIsInRhZyI6IiJ9",
                                    "comment"=> "this is test 1",
                                    "uploaded_by"=> "Admin",
                                    "uploaded_at"=> "2025-06-19 11:41:48",
                                    "original_filename"=> "Screenshot from 2025-06-18 13-49-34.png",
                                    "file_size"=> 118806,
                                    "mime_type"=> "image/png"
                                ],
                            ]
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/13643/images/list',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Image Download',
                'description' => 'Downloads a specific image file related to a report using its image ID.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([

                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/13643/images/1/download',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Image Delete',
                'description' => 'Deletes a specific image from a report by its image ID.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([

                ], JSON_PRETTY_PRINT),
                'type' => 'DELETE',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/13643/images/10',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Drilling Permit Requests',
                'description' => 'Creates a new drilling permit request for a specific report. This includes assigning the request to a user and team leader, setting its initial status, and linking it to the given report ID.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.drilling_permit.create_request",
                    "result"=> [
                        "data"=> [
                            "id"=> 1,
                            "report_id"=> 13643,
                            "user"=> [
                                "id"=> 20,
                                "name"=> "Admin",
                                "email"=> "Admin@test.com",
                                "employment_number"=> null,
                                "phone"=> "1-956-358-7818",
                                "position"=> null,
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 4,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> null,
                                "team_leader_tag"=> null,
                                "team_member_tag"=> null,
                                "roles"=> [],
                                "permissions" => [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> false,
                                    "CREATE_REPORT"=> false,
                                    "UPDATE_REPORT"=> false,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> false,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> false,
                                    "CREATE_TEAM"=> false,
                                    "UPDATE_TEAM"=> false,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> false,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> false,
                                    "CREATE_NEIGHBOURHOOD"=> false,
                                    "UPDATE_NEIGHBOURHOOD"=> false,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> false,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> false,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> false,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> false,
                                    "CREATE_FILE"=> false,
                                    "UPDATE_FILE"=> false,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> false,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> false,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> false,
                                    "CREATE_CUSTOMFIELD"=> false,
                                    "UPDATE_CUSTOMFIELD"=> false,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> false,
                                    "CREATE_STATICFIELD"=> false,
                                    "UPDATE_STATICFIELD"=> false,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> false,
                                    "VIEW_ATTENDANCE"=> false,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-06-18 09:04"
                            ],
                            "team_leader"=> [
                                "id"=> 19,
                                "name"=> "Mahmoud Elsayed",
                                "email"=> "hhhder.99@gmail.com",
                                "employment_number"=> null,
                                "phone"=> "0542293138",
                                "position"=> "مراقب ميداني",
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 5,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> 3,
                                "team_leader_tag"=> "T-67db71fc696e0",
                                "team_member_tag"=> "T-67db71fc696e0",
                                "roles"=> [
                                    "Team Leader"
                                ],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> true,
                                    "CREATE_REPORT"=> false,
                                    "UPDATE_REPORT"=> true,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> false,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> false,
                                    "CREATE_TEAM"=> false,
                                    "UPDATE_TEAM"=> false,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> false,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> true,
                                    "CREATE_NEIGHBOURHOOD"=> false,
                                    "UPDATE_NEIGHBOURHOOD"=> false,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> false,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> true,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> false,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> true,
                                    "CREATE_FILE"=> false,
                                    "UPDATE_FILE"=> true,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> false,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> false,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> true,
                                    "CREATE_CUSTOMFIELD"=> false,
                                    "UPDATE_CUSTOMFIELD"=> true,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> true,
                                    "CREATE_STATICFIELD"=> false,
                                    "UPDATE_STATICFIELD"=> true,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> true,
                                    "VIEW_ATTENDANCE"=> true,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-04-11 02:52"
                            ],
                            "type"=> "drilling_permit",
                            "status"=> "pending",
                            "comment"=> null,
                            "decision_comment"=> null,
                            "file_path"=> null,
                            "metadata"=> [],
                            "created_at"=> "2025-06-21T11:01:48.000000Z"
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/drilling-permit-requests/13643',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Drilling Permit Requests Accept',
                'description' => 'Accepts an existing drilling permit request and updates its status to processing. This endpoint is typically used by authorized users (e.g., team leaders or supervisors) to approve and move the request forward.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.drilling_permit.accept_request",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "report_id" => 13643,
                            "type" => "drilling_permit",
                            "status" => "processing",
                            "comment" => null,
                            "decision_comment" => null,
                            "file_path" => null,
                            "metadata" => [],
                            "created_at" => "2025-06-21T11:01:48.000000Z"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/drilling-permit-requests/13643/accept',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Drilling Permit Requests Upload File',
                'description' => 'Uploads a file (e.g., drilling-related documents, reports, or permits) to an existing drilling permit request. The uploaded file will be stored and associated with the specific request ID.',
                'example_request' => json_encode([
                    "file" => "files/report.bdf",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.drilling_permit.file_upload",
                    "result" => [
                        "data" => [

                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/drilling-permit-requests/1/upload-file',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Drilling Permit Requests complete',
                'description' => 'Marks a drilling permit request as completed. This indicates that all required steps, approvals, and file uploads for the drilling permit have been finalized.',
                'example_request' => json_encode([
                    "file" => "files/report.bdf",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.drilling_permit.complete",
                    "result" => [
                        "data" => [

                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/drilling-permit-requests/5/complete',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Drilling Permit Requests',
                'description' => 'Retrieves detailed information about a specific drilling permit request by ID. The response includes request details, assigned user, team leader, status, and related metadata',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.drilling_permit.get_request",
                    "result"=> [
                        "data"=> [
                            "id"=> 1,
                            "report_id"=> 13643,
                            "user"=> [
                                "id"=> 20,
                                "name"=> "Admin",
                                "email"=> "Admin@test.com",
                                "employment_number"=> null,
                                "phone"=> "1-956-358-7818",
                                "position"=> null,
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 4,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> null,
                                "team_leader_tag"=> null,
                                "team_member_tag"=> null,
                                "roles"=> [],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> false,
                                    "CREATE_REPORT"=> false,
                                    "UPDATE_REPORT"=> false,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> false,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> false,
                                    "CREATE_TEAM"=> false,
                                    "UPDATE_TEAM"=> false,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> false,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> false,
                                    "CREATE_NEIGHBOURHOOD"=> false,
                                    "UPDATE_NEIGHBOURHOOD"=> false,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> false,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> false,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> false,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> false,
                                    "CREATE_FILE"=> false,
                                    "UPDATE_FILE"=> false,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> false,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> false,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> false,
                                    "CREATE_CUSTOMFIELD"=> false,
                                    "UPDATE_CUSTOMFIELD"=> false,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> false,
                                    "CREATE_STATICFIELD"=> false,
                                    "UPDATE_STATICFIELD"=> false,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> false,
                                    "VIEW_ATTENDANCE"=> false,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-06-18 09:04"
                            ],
                            "team_leader"=> [
                                "id"=> 19,
                                "name"=> "Mahmoud Elsayed",
                                "email"=> "hhhder.99@gmail.com",
                                "employment_number"=> null,
                                "phone"=> "0542293138",
                                "position"=> "مراقب ميداني",
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 5,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> 3,
                                "team_leader_tag"=> "T-67db71fc696e0",
                                "team_member_tag"=> "T-67db71fc696e0",
                                "roles"=> [
                                    "Team Leader"
                                ],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> true,
                                    "CREATE_REPORT"=> false,
                                    "UPDATE_REPORT"=> true,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> false,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> false,
                                    "CREATE_TEAM"=> false,
                                    "UPDATE_TEAM"=> false,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> false,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> true,
                                    "CREATE_NEIGHBOURHOOD"=> false,
                                    "UPDATE_NEIGHBOURHOOD"=> false,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> false,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> true,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> false,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> true,
                                    "CREATE_FILE"=> false,
                                    "UPDATE_FILE"=> true,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> false,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> false,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> true,
                                    "CREATE_CUSTOMFIELD"=> false,
                                    "UPDATE_CUSTOMFIELD"=> true,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> true,
                                    "CREATE_STATICFIELD"=> false,
                                    "UPDATE_STATICFIELD"=> true,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> true,
                                    "VIEW_ATTENDANCE"=> true,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-04-11 02:52"
                            ],
                            "type"=> "drilling_permit",
                            "status"=> "done",
                            "comment"=> null,
                            "decision_comment"=> null,
                            "file_path"=> null,
                            "metadata"=> [],
                            "created_at"=> "2025-06-21T11:01:48.000000Z"
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/drilling-permit-requests/1',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Drilling Permit Requests Supervisor Count',
                'description' => 'Returns the total number of drilling permit requests assigned to the supervisor. Useful for tracking workload and pending approvals.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.drilling_permit.get_supervisor_requests_count",
                    "result" => [
                        "data" => [
                            "count" => 10,
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/drilling-permit-requests/supervisor/count',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Drilling Permit Requests Supervisor summary',
                'description' => 'Provides a summarized list of drilling permit requests under the supervisor, including their statuses (e.g., processing, accepted, done), decision comments, file paths, and pagination details.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.drilling_permit.get_requests_summary",
                    "result"=> [
                        "data"=> [
                            [
                                "id"=> 38,
                                "report_id"=> 1,
                                "type"=> "drilling_permit",
                                "status"=> "done",
                                "comment"=> null,
                                "decision_comment"=> "test",
                                "file_path"=> "drilling-permits/01JZ3MP70FN09YANKBDYMM2FKC.pdf",
                                "metadata"=> [],
                                "created_at"=> "2025-06-23 08:26"
                            ],
                            [
                                "id"=> 23,
                                "report_id"=> 898,
                                "type"=> "drilling_permit",
                                "status"=> "processing",
                                "comment"=> null,
                                "decision_comment"=> null,
                                "file_path"=> null,
                                "metadata"=> null,
                                "created_at"=> "2025-06-22 12:36"
                            ],
                            [
                                "id"=> 21,
                                "report_id"=> 824,
                                "type"=> "drilling_permit",
                                "status"=> "done",
                                "comment"=> null,
                                "decision_comment"=> "jjj",
                                "file_path"=> "drilling-permits/01JYBT5E572Y7J3GKB8TTB3BA9.png",
                                "metadata"=> null,
                                "created_at"=> "2025-06-22 12:34"
                            ],
                            [
                                "id"=> 14,
                                "report_id"=> 483,
                                "type"=> "drilling_permit",
                                "status"=> "accepted",
                                "comment"=> "Vitae quia in sint ",
                                "decision_comment"=> null,
                                "file_path"=> null,
                                "metadata"=> null,
                                "created_at"=> "2025-06-22 11:35"
                            ],
                            [
                                "id"=> 8,
                                "report_id"=> 793,
                                "type"=> "drilling_permit",
                                "status"=> "done",
                                "comment"=> "test",
                                "decision_comment"=> "done",
                                "file_path"=> "drilling-permits/01JYBKY5C6RX0RGFPJ9H6CA7PY.png",
                                "metadata"=> null,
                                "created_at"=> "2025-06-22 10:45"
                            ],
                            [
                                "id"=> 5,
                                "report_id"=> 464,
                                "type"=> "drilling_permit",
                                "status"=> "done",
                                "comment"=> "rr",
                                "decision_comment"=> "gjhk",
                                "file_path"=> "drilling-permits/01JYBK45VVH9H33BZMG6ZA4PZH.png",
                                "metadata"=> null,
                                "created_at"=> "2025-06-22 10:29"
                            ]
                        ],
                        "pagination"=> [
                            "total"=> 6,
                            "count"=> 6,
                            "per_page"=> 15,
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/drilling-permit-requests/supervisor/summary',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report No Permit Requests',
                'description' => 'Creates a new "No Permit" request for a given report. The request can include a comment and will be stored with the user details and report reference.',
                'example_request' => json_encode([
                    "comment" => "This is Test",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.no_permit.create_request",
                    "result"=> [
                        "data"=> [
                            "id"=> 3,
                            "report_id"=> 13644,
                            "user"=> [
                                "id"=> 20,
                                "name"=> "Admin",
                                "email"=> "Admin@test.com",
                                "employment_number"=> null,
                                "phone"=> "1-956-358-7818",
                                "position"=> null,
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 4,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> null,
                                "team_leader_tag"=> null,
                                "team_member_tag"=> null,
                                "roles"=> [],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> false,
                                    "CREATE_REPORT"=> false,
                                    "UPDATE_REPORT"=> false,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> false,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> false,
                                    "CREATE_TEAM"=> false,
                                    "UPDATE_TEAM"=> false,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> false,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> false,
                                    "CREATE_NEIGHBOURHOOD"=> false,
                                    "UPDATE_NEIGHBOURHOOD"=> false,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> false,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> false,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> false,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> false,
                                    "CREATE_FILE"=> false,
                                    "UPDATE_FILE"=> false,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> false,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> false,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> false,
                                    "CREATE_CUSTOMFIELD"=> false,
                                    "UPDATE_CUSTOMFIELD"=> false,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> false,
                                    "CREATE_STATICFIELD"=> false,
                                    "UPDATE_STATICFIELD"=> false,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> false,
                                    "VIEW_ATTENDANCE"=> false,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-06-18 09:04"
                            ],
                            "team_leader"=> [
                                "id"=> 13,
                                "name"=> "Moahmed Makram Ali",
                                "email"=> "makrammohamed@gamil.com",
                                "employment_number"=> null,
                                "phone"=> "0530727531",
                                "position"=> null,
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 4,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> 4,
                                "team_leader_tag"=> "T-67eea7a3a4403",
                                "team_member_tag"=> "T-67eea7a3a4403",
                                "roles"=> [
                                    "Engineer"
                                ],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> true,
                                    "CREATE_REPORT"=> true,
                                    "UPDATE_REPORT"=> true,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> true,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> true,
                                    "CREATE_TEAM"=> true,
                                    "UPDATE_TEAM"=> true,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> true,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> true,
                                    "CREATE_NEIGHBOURHOOD"=> true,
                                    "UPDATE_NEIGHBOURHOOD"=> true,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> true,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> true,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> true,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> true,
                                    "CREATE_FILE"=> true,
                                    "UPDATE_FILE"=> true,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> true,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> true,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> true,
                                    "CREATE_CUSTOMFIELD"=> true,
                                    "UPDATE_CUSTOMFIELD"=> true,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> true,
                                    "CREATE_STATICFIELD"=> true,
                                    "UPDATE_STATICFIELD"=> true,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> true,
                                    "VIEW_ATTENDANCE"=> true,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-04-03 08:46"
                            ],
                            "type"=> "no_permit",
                            "status"=> "pending",
                            "comment"=> "this is test",
                            "decision_comment"=> null,
                            "file_path"=> null,
                            "metadata"=> null,
                            "created_at"=> "2025-06-21T11:14:10.000000Z"
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/no-permit-requests/13646',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report No Permit Requests Status',
                'description' => 'Fetches the current status of a specific "No Permit" request by ID. The response includes type, status, user details, comments, decision comments, and metadata.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.no_permit.get_status",
                    "result"=> [
                        "data"=> [
                            "id"=> 3,
                            "report_id"=> 13644,
                            "user"=> [
                                "id"=> 20,
                                "name"=> "Admin",
                                "email"=> "Admin@test.com",
                                "employment_number"=> null,
                                "phone"=> "1-956-358-7818",
                                "position"=> null,
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 4,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> null,
                                "team_leader_tag"=> null,
                                "team_member_tag"=> null,
                                "roles"=> [],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> false,
                                    "CREATE_REPORT"=> false,
                                    "UPDATE_REPORT"=> false,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> false,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> false,
                                    "CREATE_TEAM"=> false,
                                    "UPDATE_TEAM"=> false,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> false,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> false,
                                    "CREATE_NEIGHBOURHOOD"=> false,
                                    "UPDATE_NEIGHBOURHOOD"=> false,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> false,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> false,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> false,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> false,
                                    "CREATE_FILE"=> false,
                                    "UPDATE_FILE"=> false,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> false,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> false,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> false,
                                    "CREATE_CUSTOMFIELD"=> false,
                                    "UPDATE_CUSTOMFIELD"=> false,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> false,
                                    "CREATE_STATICFIELD"=> false,
                                    "UPDATE_STATICFIELD"=> false,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> false,
                                    "VIEW_ATTENDANCE"=> false,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-06-18 09:04"
                            ],
                            "team_leader"=> [
                                "id"=> 13,
                                "name"=> "Moahmed Makram Ali",
                                "email"=> "makrammohamed@gamil.com",
                                "employment_number"=> null,
                                "phone"=> "0530727531",
                                "position"=> null,
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 4,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> 4,
                                "team_leader_tag"=> "T-67eea7a3a4403",
                                "team_member_tag"=> "T-67eea7a3a4403",
                                "roles"=> [
                                    "Engineer"
                                ],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> true,
                                    "CREATE_REPORT"=> true,
                                    "UPDATE_REPORT"=> true,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> true,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> true,
                                    "CREATE_TEAM"=> true,
                                    "UPDATE_TEAM"=> true,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> true,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> true,
                                    "CREATE_NEIGHBOURHOOD"=> true,
                                    "UPDATE_NEIGHBOURHOOD"=> true,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> true,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> true,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> true,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> true,
                                    "CREATE_FILE"=> true,
                                    "UPDATE_FILE"=> true,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> true,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> true,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> true,
                                    "CREATE_CUSTOMFIELD"=> true,
                                    "UPDATE_CUSTOMFIELD"=> true,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> true,
                                    "CREATE_STATICFIELD"=> true,
                                    "UPDATE_STATICFIELD"=> true,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> true,
                                    "VIEW_ATTENDANCE"=> true,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-04-03 08:46"
                            ],
                            "type"=> "no_permit",
                            "status"=> "pending",
                            "comment"=> "this is test",
                            "decision_comment"=> null,
                            "file_path"=> null,
                            "metadata"=> null,
                            "created_at"=> "2025-06-21T11:14:10.000000Z"
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/no-permit-requests/13644/status',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report No Permit Requests Approve',
                'description' => 'Approves a specific "No Permit" request. The response returns updated request information including status, user, comments, and timestamps.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.no_permit.approve",
                    "result"=> [
                        "data"=> [
                            "id"=> 3,
                            "report_id"=> 13644,
                            "user"=> [
                                "id"=> 20,
                                "name"=> "Admin",
                                "email"=> "Admin@test.com",
                                "employment_number"=> null,
                                "phone"=> "1-956-358-7818",
                                "position"=> null,
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 4,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> null,
                                "team_leader_tag"=> null,
                                "team_member_tag"=> null,
                                "roles"=> [],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> false,
                                    "CREATE_REPORT"=> false,
                                    "UPDATE_REPORT"=> false,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> false,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> false,
                                    "CREATE_TEAM"=> false,
                                    "UPDATE_TEAM"=> false,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> false,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> false,
                                    "CREATE_NEIGHBOURHOOD"=> false,
                                    "UPDATE_NEIGHBOURHOOD"=> false,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> false,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> false,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> false,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> false,
                                    "CREATE_FILE"=> false,
                                    "UPDATE_FILE"=> false,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> false,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> false,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> false,
                                    "CREATE_CUSTOMFIELD"=> false,
                                    "UPDATE_CUSTOMFIELD"=> false,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> false,
                                    "CREATE_STATICFIELD"=> false,
                                    "UPDATE_STATICFIELD"=> false,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> false,
                                    "VIEW_ATTENDANCE"=> false,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-06-18 09:04"
                            ],
                            "type"=> "no_permit",
                            "status"=> "pending",
                            "comment"=> "this is test",
                            "decision_comment"=> null,
                            "file_path"=> null,
                            "metadata"=> null,
                            "created_at"=> "2025-06-21T11:14:10.000000Z"
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/no-permit-requests/7/approve',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report No Permit Requests Reject',
                'description' => 'Rejects a specific "No Permit" request. The response confirms the rejection and may include additional metadata if provided.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.no_permit.reject",
                    "result"=> [
                        "data"=> [

                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/no-permit-requests/7/reject',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report No Permit Requests Get Requests',
                'description' => 'Retrieves detailed information about a specific "No Permit" request, including user details, status, comments, decision comments, file path, and metadata.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.no_permit.get_status",
                    "result"=> [
                        "data"=> [
                            "id"=> 3,
                            "report_id"=> 13644,
                            "user"=> [
                                "id"=> 20,
                                "name"=> "Admin",
                                "email"=> "Admin@test.com",
                                "employment_number"=> null,
                                "phone"=> "1-956-358-7818",
                                "position"=> null,
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 4,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> null,
                                "team_leader_tag"=> null,
                                "team_member_tag"=> null,
                                "roles"=> [],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> false,
                                    "CREATE_REPORT"=> false,
                                    "UPDATE_REPORT"=> false,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> false,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> false,
                                    "CREATE_TEAM"=> false,
                                    "UPDATE_TEAM"=> false,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> false,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> false,
                                    "CREATE_NEIGHBOURHOOD"=> false,
                                    "UPDATE_NEIGHBOURHOOD"=> false,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> false,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> false,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> false,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> false,
                                    "CREATE_FILE"=> false,
                                    "UPDATE_FILE"=> false,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> false,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> false,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> false,
                                    "CREATE_CUSTOMFIELD"=> false,
                                    "UPDATE_CUSTOMFIELD"=> false,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> false,
                                    "CREATE_STATICFIELD"=> false,
                                    "UPDATE_STATICFIELD"=> false,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> false,
                                    "VIEW_ATTENDANCE"=> false,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-06-18 09:04"
                            ],
                            "team_leader"=> [
                                "id"=> 13,
                                "name"=> "Moahmed Makram Ali",
                                "email"=> "makrammohamed@gamil.com",
                                "employment_number"=> null,
                                "phone"=> "0530727531",
                                "position"=> null,
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 4,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> 4,
                                "team_leader_tag"=> "T-67eea7a3a4403",
                                "team_member_tag"=> "T-67eea7a3a4403",
                                "roles"=> [
                                    "Engineer"
                                ],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> true,
                                    "CREATE_REPORT"=> true,
                                    "UPDATE_REPORT"=> true,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> true,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> true,
                                    "CREATE_TEAM"=> true,
                                    "UPDATE_TEAM"=> true,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> true,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> true,
                                    "CREATE_NEIGHBOURHOOD"=> true,
                                    "UPDATE_NEIGHBOURHOOD"=> true,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> true,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> true,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> true,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> true,
                                    "CREATE_FILE"=> true,
                                    "UPDATE_FILE"=> true,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> true,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> true,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> true,
                                    "CREATE_CUSTOMFIELD"=> true,
                                    "UPDATE_CUSTOMFIELD"=> true,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> true,
                                    "CREATE_STATICFIELD"=> true,
                                    "UPDATE_STATICFIELD"=> true,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> true,
                                    "VIEW_ATTENDANCE"=> true,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-04-03 08:46"
                            ],
                            "type"=> "no_permit",
                            "status"=> "pending",
                            "comment"=> "this is test",
                            "decision_comment"=> null,
                            "file_path"=> null,
                            "metadata"=> null,
                            "created_at"=> "2025-06-21T11:14:10.000000Z"
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/no-permit-requests/7',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Other Blockage Requests',
                'description' => 'Retrieve the list of available blockage reasons that can be selected when creating a blockage request. Each reason includes an ID, name, description, and active status',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.blockage.get_reasons",
                    "result"=> [
                        "data"=> [
                            [
                                "id"=> 1,
                                "name"=> "Safety Concern",
                                "description"=> "Work is blocked due to unresolved safety issues.",
                                "is_active"=> true
                            ],
                            [
                                "id"=> 2,
                                "name"=> "Permit Pending",
                                "description"=> "Drilling permit is not yet approved.",
                                "is_active"=> true
                            ],
                            [
                                "id"=> 4,
                                "name"=> "Weather Conditions",
                                "description"=> "Work halted due to severe weather.",
                                "is_active"=> true
                            ]
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/other-blockage-requests/blockage-reasons',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Other Blockage Requests Create',
                'description' => 'Submit a new blockage request for a report. Requires a blockage reason ID, optional comment, and supporting file attachments. The request will be marked as pending until reviewed.',
                'example_request' => json_encode([
                    "blockage_reason_id" => "1",
                    "comment" => "this is teste",
                    "File[]" => "file",

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.blockage.create_request",
                    "result"=> [
                        "data"=> [
                            "id"=> 5,
                            "report_id"=> 13644,
                            "user"=> [
                                "id"=> 20,
                                "name"=> "Admin",
                                "email"=> "Admin@test.com",
                                "employment_number"=> null,
                                "phone"=> "1-956-358-7818",
                                "position"=> null,
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 4,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> null,
                                "team_leader_tag"=> null,
                                "team_member_tag"=> null,
                                "roles"=> [],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> false,
                                    "CREATE_REPORT"=> false,
                                    "UPDATE_REPORT"=> false,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> false,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> false,
                                    "CREATE_TEAM"=> false,
                                    "UPDATE_TEAM"=> false,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> false,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> false,
                                    "CREATE_NEIGHBOURHOOD"=> false,
                                    "UPDATE_NEIGHBOURHOOD"=> false,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> false,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> false,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> false,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> false,
                                    "CREATE_FILE"=> false,
                                    "UPDATE_FILE"=> false,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> false,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> false,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> false,
                                    "CREATE_CUSTOMFIELD"=> false,
                                    "UPDATE_CUSTOMFIELD"=> false,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> false,
                                    "CREATE_STATICFIELD"=> false,
                                    "UPDATE_STATICFIELD"=> false,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> false,
                                    "VIEW_ATTENDANCE"=> false,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-06-18 09:04"
                            ],
                            "team_leader"=> [
                                "id"=> 13,
                                "name"=> "Moahmed Makram Ali",
                                "email"=> "makrammohamed@gamil.com",
                                "employment_number"=> null,
                                "phone"=> "0530727531",
                                "position"=> null,
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 4,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> 4,
                                "team_leader_tag"=> "T-67eea7a3a4403",
                                "team_member_tag"=> "T-67eea7a3a4403",
                                "roles"=> [
                                    "Engineer"
                                ],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> true,
                                    "CREATE_REPORT"=> true,
                                    "UPDATE_REPORT"=> true,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> true,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> true,
                                    "CREATE_TEAM"=> true,
                                    "UPDATE_TEAM"=> true,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> true,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> true,
                                    "CREATE_NEIGHBOURHOOD"=> true,
                                    "UPDATE_NEIGHBOURHOOD"=> true,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> true,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> true,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> true,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> true,
                                    "CREATE_FILE"=> true,
                                    "UPDATE_FILE"=> true,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> true,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> true,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> true,
                                    "CREATE_CUSTOMFIELD"=> true,
                                    "UPDATE_CUSTOMFIELD"=> true,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> true,
                                    "CREATE_STATICFIELD"=> true,
                                    "UPDATE_STATICFIELD"=> true,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> true,
                                    "VIEW_ATTENDANCE"=> true,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-04-03 08:46"
                            ],
                            "type" => "other_blockage",
                            "status" => "pending",
                            "comment" => "this is test",
                            "decision_comment" => null,
                            "file_path" => null,
                            "metadata" => [
                            "blockage_reason_id" => 1,
                                "blockage_reason_name"=> "Safety Concern",
                                "files" => []
                            ],
                            "created_at" => "2025-06-21T11:14:10.000000Z"
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/other-blockage-requests/13646',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Other Blockage Requests Approve',
                'description' => 'Approve a submitted blockage request for a given report. Optionally, a comment can be provided. The request status will be updated to approved.',
                'example_request' => json_encode([
                    "comment" => "this is teste",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.blockage.create_request",
                    "result"=> [
                        "data"=> [
                            "id"=> 5,
                            "report_id"=> 13644,
                            "user"=> [
                                "id"=> 20,
                                "name"=> "Admin",
                                "email"=> "Admin@test.com",
                                "employment_number"=> null,
                                "phone"=> "1-956-358-7818",
                                "position"=> null,
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 4,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> null,
                                "team_leader_tag"=> null,
                                "team_member_tag"=> null,
                                "roles"=> [],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> false,
                                    "CREATE_REPORT"=> false,
                                    "UPDATE_REPORT"=> false,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> false,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> false,
                                    "CREATE_TEAM"=> false,
                                    "UPDATE_TEAM"=> false,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> false,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> false,
                                    "CREATE_NEIGHBOURHOOD"=> false,
                                    "UPDATE_NEIGHBOURHOOD"=> false,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> false,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> false,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> false,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> false,
                                    "CREATE_FILE"=> false,
                                    "UPDATE_FILE"=> false,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> false,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> false,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> false,
                                    "CREATE_CUSTOMFIELD"=> false,
                                    "UPDATE_CUSTOMFIELD"=> false,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> false,
                                    "CREATE_STATICFIELD"=> false,
                                    "UPDATE_STATICFIELD"=> false,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> false,
                                    "VIEW_ATTENDANCE"=> false,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-06-18 09:04"
                            ],
                            "type" => "other_blockage",
                            "status" => "pending",
                            "comment" => "this is test",
                            "decision_comment" => null,
                            "file_path" => null,
                            "metadata" => [
                                "blockage_reason_id" => 1,
                                "blockage_reason_name"=> "Safety Concern",
                                "files" => [],
                                "response_files" => []
                            ],
                            "created_at" => "2025-06-21T11:14:10.000000Z"
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/other-blockage-requests/5/approve',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Other Blockage Get Requests',
                'description' => 'Fetch the details of a specific blockage request by its ID. Includes information about the user, team leader, reason, comments, status, and metadata such as attached files.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.blockage.create_request",
                    "result"=> [
                        "data"=> [
                            "id"=> 5,
                            "report_id"=> 13644,
                            "user"=> [
                                "id"=> 20,
                                "name"=> "Admin",
                                "email"=> "Admin@test.com",
                                "employment_number"=> null,
                                "phone"=> "1-956-358-7818",
                                "position"=> null,
                                "date_of_hire"=> null,
                                "status"=> "active",
                                "department_id"=> 4,
                                "theme"=> "default",
                                "theme_color"=> null,
                                "team_id"=> null,
                                "team_leader_tag"=> null,
                                "team_member_tag"=> null,
                                "roles"=> [],
                                "permissions"=> [
                                    "VIEW_USER"=> false,
                                    "CREATE_USER"=> false,
                                    "UPDATE_USER"=> false,
                                    "DELETE_USER"=> false,
                                    "VIEW_REPORT"=> false,
                                    "CREATE_REPORT"=> false,
                                    "UPDATE_REPORT"=> false,
                                    "DELETE_REPORT"=> false,
                                    "RESTORE_REPORT"=> false,
                                    "PERMA_DELETE_REPORT"=> false,
                                    "VIEW_TEAM"=> false,
                                    "CREATE_TEAM"=> false,
                                    "UPDATE_TEAM"=> false,
                                    "DELETE_TEAM"=> false,
                                    "RESTORE_TEAM"=> false,
                                    "PERMA_DELETE_TEAM"=> false,
                                    "VIEW_NEIGHBOURHOOD"=> false,
                                    "CREATE_NEIGHBOURHOOD"=> false,
                                    "UPDATE_NEIGHBOURHOOD"=> false,
                                    "DELETE_NEIGHBOURHOOD"=> false,
                                    "RESTORE_NEIGHBOURHOOD"=> false,
                                    "PERMA_DELETE_NEIGHBOURHOOD"=> false,
                                    "VIEW_DEPARTMENT"=> false,
                                    "CREATE_DEPARTMENT"=> false,
                                    "UPDATE_DEPARTMENT"=> false,
                                    "DELETE_DEPARTMENT"=> false,
                                    "RESTORE_DEPARTMENT"=> false,
                                    "PERMA_DELETE_DEPARTMENT"=> false,
                                    "VIEW_FILE"=> false,
                                    "CREATE_FILE"=> false,
                                    "UPDATE_FILE"=> false,
                                    "DELETE_FILE"=> false,
                                    "RESTORE_FILE"=> false,
                                    "PERMA_DELETE_FILE"=> false,
                                    "VIEW_ROLE"=> false,
                                    "CREATE_ROLE"=> false,
                                    "UPDATE_ROLE"=> false,
                                    "DELETE_ROLE"=> false,
                                    "VIEW_CUSTOMFIELD"=> false,
                                    "CREATE_CUSTOMFIELD"=> false,
                                    "UPDATE_CUSTOMFIELD"=> false,
                                    "DELETE_CUSTOMFIELD"=> false,
                                    "VIEW_STATICFIELD"=> false,
                                    "CREATE_STATICFIELD"=> false,
                                    "UPDATE_STATICFIELD"=> false,
                                    "DELETE_STATICFIELD"=> false,
                                    "VIEW_ATTENDANCE_HISTORY"=> false,
                                    "VIEW_ATTENDANCE"=> false,
                                    "VIEW_DASHBOARDCARD"=> false,
                                    "CREATE_DASHBOARDCARD"=> false,
                                    "UPDATE_DASHBOARDCARD"=> false,
                                    "DELETE_DASHBOARDCARD"=> false
                                ],
                                "created_at"=> "2025-06-18 09:04"
                            ],
                            "type" => "other_blockage",
                            "status" => "pending",
                            "comment" => "this is test",
                            "decision_comment" => null,
                            "file_path" => null,
                            "metadata" => [
                                "blockage_reason_id" => 1,
                                "blockage_reason_name"=> "Safety Concern",
                                "files" => [],
                                "response_files" => []
                            ],
                            "created_at" => "2025-06-21T11:14:10.000000Z"
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/other-blockage-requests/5',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Closure Close',
                'description' => 'Close a specific report by its ID. Once closed, no further actions can be performed on the report unless reopened by an administrator',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.reports.close",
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/1426/close',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Closure Audit Trail',
                'description' => 'Log or trigger the generation of an audit trail for a specific report. This records key actions taken on the report for accountability and traceability.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.reports.audit_trail",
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/1426/audit-trail',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Neighbourhoods',
                'description' => 'Fetches a list of available neighbourhoods with their IDs and names. Useful for filtering or assigning reports based on location.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.reports.neighbourhoods",
                    "result"=> [
                        "data"=> [
                            [
                                "id"=> 1,
                                "name"=> "ظهرة نمار-عتيقة"
                            ],
                            [
                                "id"=> 2,
                                "name"=> "السويدي-العريجاء"
                            ],
                            [
                                "id"=> 3,
                                "name"=> "العريجاء الغربية-العريجاء"
                            ],
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/neighbourhoods',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Statuses',
                'description' => 'Retrieves a list of all possible report statuses such as open, in progress, resolved, closed, or escalated.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.reports.statuses",
                    "result"=> [
                        "data"=> [
                            "open",
                            "in_progress",
                            "resolved",
                            "closed",
                            "escalated"
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/statuses',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Statuses Color',
                'description' => 'Provides a mapping between report statuses and their corresponding colors, useful for visual dashboards and status indicators.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.reports.report_status_color",
                    "result"=> [
                        "data"=> [
                            "Open" => "Red",
                            "Closed" => "Gray",
                            "IN_Progress" => "Yellow",
                            "Escalated" => "Orange",
                            "Resolved" => "Green"
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/report-status-color',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Summary',
                'description' => 'Returns a summary count of reports grouped by status (open, closed, in progress, resolved, escalated). Useful for quick overviews.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.reports.summary",
                    "result"=> [
                        "data"=> [
                            "closed" => 8,
                            "open" => 1,
                            "in_progress" => 0,
                            "resolved" => 0,
                            "escalated" => 0
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/summary',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Reports',
                'description' => 'Fetches a paginated list of all reports with their details, including location, status, activity history, and related metadata.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.reports.index",
                    "result"=> [
                        "data"=> [
                            [
                                "title"=> "admin 1",
                                "description"=> null,
                                "latitude"=> "24.070499",
                                "longitude"=> "45.600014",
                                "last_activity"=> "Amet qui sed aut se",
                                "client_phone"=> "+1 (137) 804-4138",
                                "coordinates"=> "24.070499, 45.600014",
                                "recipient"=> "Omnis nostrud est ut",
                                "subcategory_previous_activity"=> "Rerum molestias labo",
                                "pipeline_previous_activity"=> "Adipisci neque eos d",
                                "closed_valves_previous_activity"=> "Voluptas voluptatem ",
                                "working_area"=> null,
                                "registration_wfm"=> null,
                                "last_assignment_wfm"=> "2018-10-05 22:53:00",
                                "notes"=> "Ea recusandae Vel r",
                                "neighbourhood_id"=> null,
                                "status"=> "open",
                                "team_id"=> null,
                                "HCN"=> null,
                                "after_status"=> "escalated",
                                "availability_team"=> null,
                                "parent_report_id"=> null,
                                "is_locked"=> 0,
                                "lock_reason"=> null,
                                "locked_at"=> null,
                                "id"=> 34969,
                                "custom_fields"=> [
                                    [
                                        "custom_field"=> [
                                        "id"=> 13,
                                            "field_name"=> "حالة التنفيذ",
                                            "field_type"=> "select",
                                            "group_name"=> "Basic Info",
                                            "validation_rules"=> [
                                            "options"=> [
                                                "منفذ",
                                                "مفذ ويحول تسربات",
                                                "منفذ مسبقا",
                                                "مكرر",
                                                "يحتاج تحديد تسربات",
                                                "يحتاج عزل",
                                                "عوائق"
                                            ],
                                                "required"=> true
                                            ],
                                            "is_active"=> true,
                                            "apply_to_all_reports"=> true,
                                            "show_in_main_menu"=> true,
                                            "is_readable"=> true,
                                            "is_editable"=> true,
                                            "sort_order"=> 1,
                                            "is_filtered"=> 1,
                                            "after_status"=> "open",
                                            "available_to"=> null,
                                            "created_at"=> "2025-04-11 02:41"
                                        ],
                                        "field_value"=> null,
                                        "created_at"=> "2025-08-12 09:43",
                                        "visible"=> true
                                    ],
                                    [
                                        "custom_field"=> [
                                        "id"=> 14,
                                            "field_name"=> "البنود",
                                            "field_type"=> "select",
                                            "group_name"=> "Basic Info",
                                            "validation_rules"=> [
                                            "options"=> [
                                                "اصلاح تهريب عداد",
                                                "اصلاح تهريب توصيلة منزلية من جهة العداد",
                                                "اصلاح تهريب توصيلة منزلية من أنبوب التوصيلة",
                                                "اصلاح تهريب توصيلة منزلية من جهة الكلبس",
                                                "استبدال توصيلة منزلية من الكلبس وحتي العداد",
                                                "اصلاح تهريب انبوب مياه 100 ملم الي 150 ملم",
                                                "اصلاح او استبدال صمام مياه حتي 160 ملم",
                                                "إلغاء طفاية الحريق من القسام او ترحيلها او زرعها",
                                                "حفر بدون إصلاح (خط)",
                                                "حفر بدون إصلاح(توصيلة)",
                                                "اخري"
                                            ],
                                                "required"=> true
                                            ],
                                            "is_active"=> true,
                                            "apply_to_all_reports"=> true,
                                            "show_in_main_menu"=> true,
                                            "is_readable"=> true,
                                            "is_editable"=> true,
                                            "sort_order"=> 2,
                                            "is_filtered"=> 1,
                                            "after_status"=> "open",
                                            "available_to"=> null,
                                            "created_at"=> "2025-04-11 03:00"
                                        ],
                                        "field_value"=> null,
                                        "created_at"=> "2025-08-12 09:43",
                                        "visible"=> true
                                    ],
                                    [
                                        "custom_field"=> [
                                        "id"=> 15,
                                            "field_name"=> "طول الاسفلت",
                                            "field_type"=> "float",
                                            "group_name"=> "Basic Info",
                                            "validation_rules"=> [
                                            "min"=> "0",
                                                "max"=> "20",
                                                "required"=> true
                                            ],
                                            "is_active"=> true,
                                            "apply_to_all_reports"=> true,
                                            "show_in_main_menu"=> true,
                                            "is_readable"=> true,
                                            "is_editable"=> true,
                                            "sort_order"=> 3,
                                            "is_filtered"=> 1,
                                            "after_status"=> "open",
                                            "available_to"=> null,
                                            "created_at"=> "2025-04-11 03:21"
                                        ],
                                        "field_value"=> null,
                                        "created_at"=> "2025-08-12 09:43",
                                        "visible"=> true
                                    ],
                                    [
                                        "custom_field"=> [
                                        "id"=> 16,
                                            "field_name"=> "عرض الاسفلت",
                                            "field_type"=> "float",
                                            "group_name"=> "Basic Info",
                                            "validation_rules"=> [
                                            "min"=> "0",
                                                "max"=> "20",
                                                "required"=> true
                                            ],
                                            "is_active"=> true,
                                            "apply_to_all_reports"=> true,
                                            "show_in_main_menu"=> true,
                                            "is_readable"=> true,
                                            "is_editable"=> true,
                                            "sort_order"=> 4,
                                            "is_filtered"=> 1,
                                            "after_status"=> "open",
                                            "available_to"=> null,
                                            "created_at"=> "2025-04-11 03:21"
                                        ],
                                        "field_value"=> null,
                                        "created_at"=> "2025-08-12 09:43",
                                        "visible"=> true
                                    ],
                                    [
                                        "custom_field"=> [
                                        "id"=> 17,
                                            "field_name"=> "طول اسفلت اضافي",
                                            "field_type"=> "float",
                                            "group_name"=> "Basic Info",
                                            "validation_rules"=> [
                                            "min"=> "0",
                                                "max"=> "20",
                                                "required"=> false
                                            ],
                                            "is_active"=> true,
                                            "apply_to_all_reports"=> true,
                                            "show_in_main_menu"=> true,
                                            "is_readable"=> true,
                                            "is_editable"=> true,
                                            "sort_order"=> 5,
                                            "is_filtered"=> 1,
                                            "after_status"=> "resolved",
                                            "available_to"=> null,
                                            "created_at"=> "2025-04-11 03:22"
                                        ],
                                        "field_value"=> null,
                                        "created_at"=> "2025-08-12 09:43",
                                        "visible"=> true
                                    ],
                                    [
                                        "custom_field"=> [
                                        "id"=> 18,
                                            "field_name"=> "عرض اسفلت اضافي",
                                            "field_type"=> "float",
                                            "group_name"=> "Basic Info",
                                            "validation_rules"=> [
                                            "min"=> "0",
                                                "max"=> "20",
                                                "required"=> false
                                            ],
                                            "is_active"=> true,
                                            "apply_to_all_reports"=> true,
                                            "show_in_main_menu"=> true,
                                            "is_readable"=> true,
                                            "is_editable"=> true,
                                            "sort_order"=> 0,
                                            "is_filtered"=> 1,
                                            "after_status"=> "resolved",
                                            "available_to"=> null,
                                            "created_at"=> "2025-04-11 03:23"
                                        ],
                                        "field_value"=> null,
                                        "created_at"=> "2025-08-12 09:43",
                                        "visible"=> true
                                    ]
                                ],
                                "neighbourhood"=> null,
                                "media"=> [],
                                "status_history"=> [
                                    [
                                        "status"=> "open",
                                        "date"=> "2025-08-12T06:43:57.000000Z",
                                        "user"=> "Admin2"
                                    ]
                                ],
                                "team"=> [
                                "id"=> 3,
                                    "name"=> "فريق محمود"
                                ],
                                "is_available_to_team"=> true,
                                "availability_teams"=> [],
                                "created_at"=> "2025-08-12 09:43",
                                "field_visibility"=> [
                                "has_attended"=> false,
                                    "restricted_fields"=> [
                                    "Priority",
                                    "HCN",
                                    "description",
                                    "working_area",
                                    "team_id"
                                ]
                                ],
                                "current_status"=> []
                            ],
                        ],
                        "pagination"=> [
                            "total"=> 6,
                            "count"=> 6,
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report',
                'description' => 'Creates a new report with details such as location, contact information, activity history, neighbourhood, and custom fields. Returns the created report along with its metadata, custom fields, and status history.',
                'example_request' => json_encode([
                    "title" => "test",
                    "description" => "A doloremque aut iure incidunt. Inventore quia harum in ad alias. Totam sed consequuntur eum ipsa laboriosam soluta. Numquam inventore blanditiis eaque adipisci id sit veritatis.",
                    "latitude" => "-88.556531",
                    "longitude" => "80.215528",
                    "last_activity" => "aliquam",
                    "client_phone" => "+13076061176",
                    "coordinates" => "amet",
                    "recipient" => "odit",
                    "subcategory_previous_activity" => "est",
                    "pipeline_previous_activity" => "placeat",
                    "closed_valves_previous_activity" => "qui",
                    "working_area" => "voluptates",
                    "notes" => "odit",
                    "neighbourhood_id" => "2",
                    "custom_fields[0][id]" => "1",
                    "custom_fields[0][value]" => "asd",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.reports.",
                    "result"=> [
                        "data"=> [
                            "title"=> "test",
                            "description"=> null,
                            "latitude"=> "-88.556531",
                            "longitude"=> "80.215528",
                            "last_activity"=> "aliquam",
                            "client_phone"=> "+13076061176",
                            "coordinates"=> "amet",
                            "recipient"=> "odit",
                            "subcategory_previous_activity"=> "est",
                            "pipeline_previous_activity"=> "placeat",
                            "closed_valves_previous_activity"=> "qui",
                            "working_area"=> null,
                            "registration_wfm"=> null,
                            "last_assignment_wfm"=> null,
                            "notes"=> "odit",
                            "neighbourhood_id"=> 2,
                            "status"=> "open",
                            "team_id"=> null,
                            "HCN"=> null,
                            "after_status"=> null,
                            "availability_team"=> null,
                            "parent_report_id"=> null,
                            "is_locked"=> 0,
                            "lock_reason"=> null,
                            "locked_at"=> null,
                            "id"=> 34977,
                            "custom_fields"=> [
                                [
                                    "custom_field"=> [
                                    "id"=> 16,
                                        "field_name"=> "عرض الاسفلت",
                                        "field_type"=> "float",
                                        "group_name"=> "Basic Info",
                                        "validation_rules"=> [
                                        "min"=> "0",
                                            "max"=> "20",
                                            "required"=> true
                                        ],
                                        "is_active"=> true,
                                        "apply_to_all_reports"=> true,
                                        "show_in_main_menu"=> true,
                                        "is_readable"=> true,
                                        "is_editable"=> true,
                                        "sort_order"=> 4,
                                        "is_filtered"=> 1,
                                        "after_status"=> "open",
                                        "available_to"=> null,
                                        "created_at"=> "2025-04-11 03:21"
                                    ],
                                    "field_value"=> null,
                                    "created_at"=> "2025-09-02 12:26",
                                    "visible"=> true
                                ],
                                [
                                    "custom_field"=> [
                                    "id"=> 17,
                                        "field_name"=> "طول اسفلت اضافي",
                                        "field_type"=> "float",
                                        "group_name"=> "Basic Info",
                                        "validation_rules"=> [
                                        "min"=> "0",
                                            "max"=> "20",
                                            "required"=> false
                                        ],
                                        "is_active"=> true,
                                        "apply_to_all_reports"=> true,
                                        "show_in_main_menu"=> true,
                                        "is_readable"=> true,
                                        "is_editable"=> true,
                                        "sort_order"=> 5,
                                        "is_filtered"=> 1,
                                        "after_status"=> "resolved",
                                        "available_to"=> null,
                                        "created_at"=> "2025-04-11 03:22"
                                    ],
                                    "field_value"=> null,
                                    "created_at"=> "2025-09-02 12:26",
                                    "visible"=> true
                                ],
                                [
                                    "custom_field"=> [
                                    "id"=> 18,
                                        "field_name"=> "عرض اسفلت اضافي",
                                        "field_type"=> "float",
                                        "group_name"=> "Basic Info",
                                        "validation_rules"=> [
                                        "min"=> "0",
                                            "max"=> "20",
                                            "required"=> false
                                        ],
                                        "is_active"=> true,
                                        "apply_to_all_reports"=> true,
                                        "show_in_main_menu"=> true,
                                        "is_readable"=> true,
                                        "is_editable"=> true,
                                        "sort_order"=> 0,
                                        "is_filtered"=> 1,
                                        "after_status"=> "resolved",
                                        "available_to"=> null,
                                        "created_at"=> "2025-04-11 03:23"
                                    ],
                                    "field_value"=> null,
                                    "created_at"=> "2025-09-02 12:26",
                                    "visible"=> true
                                ],
                                [
                                    "custom_field"=> [
                                    "id"=> 1,
                                        "field_name"=> "Priority",
                                        "field_type"=> "select",
                                        "group_name"=> "Basic Info",
                                        "validation_rules"=> [
                                        "options"=> [
                                            "Low",
                                            "Medium",
                                            "High"
                                        ],
                                            "required"=> true
                                        ],
                                        "is_active"=> true,
                                        "apply_to_all_reports"=> false,
                                        "show_in_main_menu"=> false,
                                        "is_readable"=> true,
                                        "is_editable"=> false,
                                        "sort_order"=> 0,
                                        "is_filtered"=> 1,
                                        "after_status"=> "open",
                                        "available_to"=> null,
                                        "created_at"=> "2025-03-12 07:53"
                                    ],
                                    "field_value"=> "asd",
                                    "created_at"=> "2025-09-02 12:26",
                                    "visible"=> true
                                ]
                            ],
                            "media"=> [],
                            "status_history"=> [
                                [
                                    "status"=> "open",
                                    "date"=> "2025-09-02T09:26:47.000000Z",
                                    "user"=> "Admin2"
                                ]
                            ],
                                "team"=> null,
                                "is_available_to_team"=> true,
                                "availability_teams"=> [],
                                "created_at"=> "2025-09-02 12:26",
                                "field_visibility"=> [
                                "has_attended"=> false,
                                    "restricted_fields"=> [
                                    "Priority",
                                    "HCN",
                                    "description",
                                    "working_area",
                                    "team_id"
                                ]
                            ]
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Update Report Neighbourhood',
                'description' => 'Updates the neighbourhood associated with a specific report. Allows adding or changing the neighbourhood assignment along with status and action.',
                'example_request' => json_encode([
                    "report_id" => "14217",
                    "neighbourhood_id" => "1",
                    "status" => "active",
                    "action" => "add",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.reports.update_report_neighbourhood",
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/update-report-neighbourhood',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Show',
                'description' => 'Retrieves detailed information about a specific report, including its metadata, features, neighbourhood details, and creation history.',
                'example_request' => json_encode([
                    "report_id" => "14217",
                    "neighbourhood_id" => "1",
                    "status" => "active",
                    "action" => "add",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.reports.show",
                    "result"=> [
                        "data"=> [
                            "id"=> 60,
                            "title"=> "test",
                            "description"=> "Nesciunt corporis dolor maxime voluptates expedita consequatur. Laborum suscipit eum soluta aut qui sed. Repudiandae eligendi eveniet ea rem ipsa at. Ullam at repellendus et ut voluptates.",
                            "status"=> "implemented",
                            "latitude"=> "-88.556531",
                            "longitude"=> "80.215528",
                            "last_activity"=> "aliquam",
                            "client_phone"=> "+13076061176",
                            "coordinates"=> "amet",
                            "recipient"=> "odit",
                            "subcategory_previous_activity"=> "est",
                            "pipeline_previous_activity"=> "placeat",
                            "closed_valves_previous_activity"=> "qui",
                            "working_area"=> "voluptates",
                            "registration_wfm"=> "error",
                            "last_assignment_wfm"=> "quo",
                            "notes"=> "odit",
                            "features"=> [
                                [
                                    "id"=> 1,
                                    "key"=> "status",
                                    "data_type"=> "string",
                                    "is_readable"=> true,
                                    "is_editable"=> true,
                                    "label"=> "this is test label en 1",
                                    "value"=> "this is test value 1",
                                    "created_at"=> "2025-02-12 11:39"
                                ],
                                [
                                    "id"=> 2,
                                    "key"=> "priority",
                                    "data_type"=> "integer",
                                    "is_readable"=> true,
                                    "is_editable"=> true,
                                    "label"=> "priority",
                                    "value"=> null,
                                    "created_at"=> null
                                ],
                            ],
                            "neighbourhood"=> [
                                "id"=> 2,
                                "name"=> "Johanna Rippin",
                                "description"=> "Assumenda quaerat placeat quaerat et voluptas. Magnam et voluptas enim voluptatem.",
                                "avatar"=> "non",
                                "latitude"=> "-34.2797",
                                "longitude"=> "51.635736",
                                "zip"=> "65651-8017",
                                "created_at"=> "2025-02-03 11:34"
                            ],
                            "created_at"=> "2025-02-12 11:26"
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/60',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Show',
                'description' => 'Retrieves detailed information about a specific report along with its check-in steps, media attachments, custom fields, team data, status history, permits, and supervisor sharing details',
                'example_request' => json_encode([
                    "report_id" => "14217",
                    "neighbourhood_id" => "1",
                    "status" => "active",
                    "action" => "add",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.reports.sub_reports",
                    "result"=> [
                        "data"=> [
                            [
                                "current_report"=> [
                                "title"=> null,
                                    "description"=> null,
                                    "latitude"=> "24.605118",
                                    "longitude"=> "46.6319231",
                                    "last_activity"=> null,
                                    "client_phone"=> null,
                                    "coordinates"=> null,
                                    "recipient"=> null,
                                    "subcategory_previous_activity"=> null,
                                    "pipeline_previous_activity"=> null,
                                    "closed_valves_previous_activity"=> null,
                                    "working_area"=> null,
                                    "registration_wfm"=> "2025-04-29",
                                    "last_assignment_wfm"=> "2025-04-29 19:17:00",
                                    "notes"=> null,
                                    "neighbourhood_id"=> null,
                                    "status"=> "closed",
                                    "team_id"=> null,
                                    "HCN"=> null,
                                    "after_status"=> null,
                                    "availability_team"=> null,
                                    "parent_report_id"=> null,
                                    "is_locked"=> 1,
                                    "lock_reason"=> "drilling_permit_pending",
                                    "locked_at"=> "2025-06-23 08:32:15",
                                    "id"=> 14217,
                                    "custom_fields"=> [
                                        [
                                            "custom_field"=> [
                                            "id"=> 17,
                                                "field_name"=> "طول اسفلت اضافي",
                                                "field_type"=> "float",
                                                "group_name"=> "Basic Info",
                                                "validation_rules"=> [
                                                "min"=> "0",
                                                    "max"=> "20",
                                                    "required"=> false
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> true,
                                                "show_in_main_menu"=> true,
                                                "is_readable"=> true,
                                                "is_editable"=> true,
                                                "sort_order"=> 5,
                                                "is_filtered"=> 1,
                                                "after_status"=> "resolved",
                                                "available_to"=> null,
                                                "created_at"=> "2025-04-11 03:22"
                                            ],
                                            "field_value"=> "0",
                                            "created_at"=> "2025-04-29 11:55",
                                            "visible"=> true
                                        ],
                                        [
                                            "custom_field"=> [
                                            "id"=> 38,
                                                "field_name"=> "production",
                                                "field_type"=> "number",
                                                "group_name"=> "production",
                                                "validation_rules"=> [
                                                "min"=> null,
                                                    "max"=> null,
                                                    "required"=> false
                                                ],
                                                "is_active"=> true,
                                                "apply_to_all_reports"=> false,
                                                "show_in_main_menu"=> false,
                                                "is_readable"=> true,
                                                "is_editable"=> false,
                                                "sort_order"=> 0,
                                                "is_filtered"=> 0,
                                                "after_status"=> "open",
                                                "available_to"=> null,
                                                "created_at"=> "2025-05-13 11:21"
                                            ],
                                            "field_value"=> null,
                                            "created_at"=> "2025-06-24 04:00",
                                            "visible"=> true
                                        ]
                                    ],
                                    "neighbourhood"=> null,
                                    "media"=> [
                                        [
                                            "id"=> 170,
                                            "mediable_type"=> "report",
                                            "mediable_id"=> 14217,
                                            "type"=> "default",
                                            "file_name"=> "1000559464.png",
                                            "mime_type"=> "image/png",
                                            "path"=> "media/report/14217/8aaf5e45-0a69-4fca-9034-d503924e4872.png",
                                            "size"=> 2400386,
                                            "meta_data"=> [
                                            "original_name"=> "1000559464.png",
                                                "extension"=> "png",
                                                "full_path"=> "/media/report/14217/8aaf5e45-0a69-4fca-9034-d503924e4872.png",
                                                "public_path"=> "/home/bitech/dev.bitech.com.sa/public/media/report/14217/8aaf5e45-0a69-4fca-9034-d503924e4872.png"
                                            ],
                                            "created_at"=> "2025-04-30 06:04"
                                        ],
                                        [
                                            "id"=> 173,
                                            "mediable_type"=> "report",
                                            "mediable_id"=> 14217,
                                            "type"=> "default",
                                            "file_name"=> "1000559676.png",
                                            "mime_type"=> "image/png",
                                            "path"=> "media/report/14217/19519319-ed6a-41d6-895c-3739dc326268.png",
                                            "size"=> 1360779,
                                            "meta_data"=> [
                                            "original_name"=> "1000559676.png",
                                                "extension"=> "png",
                                                "full_path"=> "/media/report/14217/19519319-ed6a-41d6-895c-3739dc326268.png",
                                                "public_path"=> "/home/bitech/dev.bitech.com.sa/public/media/report/14217/19519319-ed6a-41d6-895c-3739dc326268.png"
                                            ],
                                            "created_at"=> "2025-04-30 06:04"
                                        ]
                                    ],
                                    "status_history"=> [
                                        [
                                            "status"=> "closed",
                                            "date"=> "2025-06-24T14:42:09.000000Z",
                                            "user"=> "Admin2"
                                        ],
                                        [
                                            "status"=> "closed",
                                            "date"=> "2025-06-24T14:44:56.000000Z",
                                            "user"=> "Admin2"
                                        ]
                                    ],
                                    "team"=> [
                                    "id"=> 8,
                                        "name"=> "فريق رمضان"
                                    ],
                                    "is_available_to_team"=> false,
                                    "availability_teams"=> [],
                                    "created_at"=> "2025-04-29 11:55",
                                    "field_visibility"=> [
                                    "has_attended"=> false,
                                        "restricted_fields"=> [
                                        "title",
                                        "Priority",
                                        "HCN",
                                        "description",
                                        "working_area",
                                        "team_id"
                                    ]
                                    ],
                                    "current_status"=> [
                                        [
                                            "id"=> 37,
                                            "user_id"=> 25,
                                            "status"=> "on-site",
                                            "created_at"=> [
                                            "format"=> "2025-04-30 04:01",
                                                "diff_for_humans"=> "منذ شهر"
                                            ],
                                            "updated_at"=> [
                                            "format"=> "2025-04-30 04:01",
                                                "diff_for_humans"=> "منذ شهر"
                                            ]
                                        ]
                                    ]
                                ],
                                "checkin_steps"=> [
                                "daily_checkin"=> [
                                        [
                                            "id"=> 37,
                                            "user_id"=> 25,
                                            "status"=> "on-site",
                                            "latitude"=> null,
                                            "longitude"=> null,
                                            "location_name"=> null,
                                            "device_info"=> null,
                                            "ip_address"=> null,
                                            "note"=> null,
                                            "created_at"=> "2025-04-30 04:01"
                                        ]
                                    ],
                                    "image_upload"=> [
                                    "image_count"=> 0,
                                        "images"=> []
                                    ],
                                    "share_supervisor"=> [
                                        [
                                            "id"=> 3,
                                            "unique_hash"=> "4597038a280d3090be47e02444a7e2dd9cf10d68aabcb56866f4e81fe24269a5",
                                            "pdf_path"=> "qr-pdfs/report_14217_4597038a280d3090be47e02444a7e2dd9cf10d68aabcb56866f4e81fe24269a5.pdf",
                                            "qr_code_path"=> "qr-codes/qr_4597038a280d3090be47e02444a7e2dd9cf10d68aabcb56866f4e81fe24269a5.png",
                                            "location_data"=> [
                                            "latitude"=> "-88.556531",
                                                "longitude"=> "80.215528"
                                            ],
                                            "expires_at"=> "2025-06-23 17:23:44",
                                            "accessed_times"=> 2,
                                            "last_accessed_at"=> "2025-06-21 18:16:37",
                                            "status"=> "active",
                                            "metadata"=> [
                                            "report_title"=> "CCB-4769039546",
                                                "generated_at"=> "2025-06-21T17:23:44.816622Z",
                                                "user_agent"=> "PostmanRuntime/7.44.0",
                                                "ip_address"=> "196.137.142.111"
                                            ],
                                            "is_expired"=> true,
                                            "is_active"=> false,
                                            "public_url"=> "https://unstage.bitech.com.sa/api/v1/qr-pdf/public/pdf/4597038a280d3090be47e02444a7e2dd9cf10d68aabcb56866f4e81fe24269a5"
                                        ]
                                    ],
                                    "digging_permit"=> [
                                        [
                                            "id"=> 6,
                                            "report_id"=> 14217,
                                            "type"=> "drilling_permit",
                                            "status"=> "rejected",
                                            "comment"=> null,
                                            "decision_comment"=> "test",
                                            "file_path"=> null,
                                            "metadata"=> [],
                                            "created_at"=> "2025-06-23T05:32:15.000000Z"
                                        ]
                                    ],
                                    "resolve_fields"=> null
                                ]
                            ]
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/14217/get-steps-check-in',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Update Status',
                'description' => 'Updates the status of a specific report. This endpoint allows changing the report’s workflow state (e.g., in_progress, closed) and returns the updated report details along with its features, media, and status history.',
                'example_request' => json_encode([
                    "status" => "in_progress",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.reports.update_status",
                    "result"=> [
                        "data"=> [
                            "id"=> 73,
                            "title"=> "test",
                            "description"=> "A doloremque aut iure incidunt. Inventore quia harum in ad alias. Totam sed consequuntur eum ipsa laboriosam soluta. Numquam inventore blanditiis eaque adipisci id sit veritatis.",
                            "status"=> "in_progress",
                            "latitude"=> "-88.556531",
                            "longitude"=> "80.215528",
                            "last_activity"=> "aliquam",
                            "client_phone"=> "+13076061176",
                            "coordinates"=> "amet",
                            "recipient"=> "odit",
                            "subcategory_previous_activity"=> "est",
                            "pipeline_previous_activity"=> "placeat",
                            "closed_valves_previous_activity"=> "qui",
                            "working_area"=> "voluptates",
                            "registration_wfm"=> "error",
                            "last_assignment_wfm"=> "quo",
                            "notes"=> "odit",
                            "features"=> [
                                [
                                    "id"=> 1,
                                    "key"=> "status",
                                    "data_type"=> "string",
                                    "is_readable"=> true,
                                    "is_editable"=> true,
                                    "label"=> "this is test label en",
                                    "value"=> "this is test value",
                                    "created_at"=> "2025-03-02 04:35"
                                ],
                                [
                                    "id"=> 2,
                                    "key"=> "priority",
                                    "data_type"=> "integer",
                                    "is_readable"=> true,
                                    "is_editable"=> true,
                                    "label"=> "this is test label en",
                                    "value"=> "this is test value",
                                    "created_at"=> "2025-03-02 04:35"
                                ],
                            ],
                            "media"=> [],
                            "status_history"=> [
                                [
                                    "status"=> "in_progress",
                                    "date"=> "2025-03-02T04:38:39.000000Z",
                                    "user"=> "Admin"
                                ]
                            ],
                            "created_at"=> "2025-03-02 04:35"
                        ]
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'PATCH',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/73/status',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Destroy',
                'description' => 'Deletes a specific report from the system. This endpoint removes the report and its related data. If the deletion cannot be completed, a validation error response will be returned.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> false,
                    "code"=> 422,
                    "title"=> "base.title_success",
                    "message"=> "base.report.delete",
                    "result"=> [
                        "date" => [],
                    ],
                    "errors"=> null,
                ], JSON_PRETTY_PRINT),
                'type' => 'DELETE',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/10233',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Report Sub Reports',
                'description' => 'Retrieve a report with all its related sub-reports, check-in steps, media, supervisor shares, permits, and history.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.reports.sub_reports",
                    "result" => [
                        "data" => [
                            "current_report" => [
                                "title" => null,
                                "description" => null,
                                "latitude" => "24.605118",
                                "longitude" => "46.6319231",
                                "last_activity" => null,
                                "client_phone" => null,
                                "coordinates" => null,
                                "recipient" => null,
                                "subcategory_previous_activity" => null,
                                "pipeline_previous_activity" => null,
                                "closed_valves_previous_activity" => null,
                                "working_area" => null,
                                "registration_wfm" => "2025-04-29",
                                "last_assignment_wfm" => "2025-04-29 19:17:00",
                                "notes" => null,
                                "neighbourhood_id" => null,
                                "status" => "closed",
                                "team_id" => null,
                                "HCN" => null,
                                "after_status" => null,
                                "availability_team" => null,
                                "parent_report_id" => null,
                                "is_locked" => 1,
                                "lock_reason" => "drilling_permit_pending",
                                "locked_at" => "2025-06-23 08:32:15",
                                "id" => 14217,
                                "custom_fields" => [
                                    [
                                        "custom_field" => [
                                            "id" => 38,
                                            "field_name" => "production",
                                            "field_type" => "number",
                                            "group_name" => "production",
                                            "validation_rules" => [
                                                "min" => null,
                                                "max" => null,
                                                "required" => false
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
                                            "created_at" => "2025-05-13 11:21"
                                        ],
                                        "field_value" => null,
                                        "created_at" => "2025-06-24 04:00",
                                        "visible" => true
                                    ]
                                ],
                                "neighbourhood" => null,
                                "media" => [
                                    [
                                        "id" => 173,
                                        "mediable_type" => "report",
                                        "mediable_id" => 14217,
                                        "type" => "default",
                                        "file_name" => "1000559676.png",
                                        "mime_type" => "image/png",
                                        "path" => "media/report/14217/19519319-ed6a-41d6-895c-3739dc326268.png",
                                        "size" => 1360779,
                                        "meta_data" => [
                                            "original_name" => "1000559676.png",
                                            "extension" => "png",
                                            "full_path" => "/media/report/14217/19519319-ed6a-41d6-895c-3739dc326268.png",
                                            "public_path" => "/home/bitech/dev.bitech.com.sa/public/media/report/14217/19519319-ed6a-41d6-895c-3739dc326268.png"
                                        ],
                                        "created_at" => "2025-04-30 06:04"
                                    ]
                                ],
                                "status_history" => [
                                    [
                                        "status" => "closed",
                                        "date" => "2025-06-24T14:44:56.000000Z",
                                        "user" => "Admin2"
                                    ]
                                ],
                                "team" => [
                                    "id" => 8,
                                    "name" => "فريق رمضان"
                                ],
                                "is_available_to_team" => false,
                                "availability_teams" => [],
                                "created_at" => "2025-04-29 11:55",
                                "field_visibility" => [
                                    "has_attended" => false,
                                    "restricted_fields" => [
                                        "title",
                                        "Priority",
                                        "HCN",
                                        "description",
                                        "working_area",
                                        "team_id"
                                    ]
                                ],
                                "current_status" => [
                                    [
                                        "id" => 37,
                                        "user_id" => 25,
                                        "status" => "on-site",
                                        "created_at" => [
                                            "format" => "2025-04-30 04:01",
                                            "diff_for_humans" => "منذ شهر"
                                        ],
                                        "updated_at" => [
                                            "format" => "2025-04-30 04:01",
                                            "diff_for_humans" => "منذ شهر"
                                        ]
                                    ]
                                ]
                            ],
                            "checkin_steps" => [
                                "daily_checkin" => [
                                    "id" => 37,
                                    "user_id" => 25,
                                    "status" => "on-site",
                                    "latitude" => null,
                                    "longitude" => null,
                                    "location_name" => null,
                                    "device_info" => null,
                                    "ip_address" => null,
                                    "note" => null,
                                    "created_at" => "2025-04-30 04:01"
                                ]
                            ],
                            "image_upload" => [
                                "image_count" => 0,
                                "images" => []
                            ],
                            "share_supervisor" => [
                                [
                                    "id" => 3,
                                    "unique_hash" => "4597038a280d3090be47e02444a7e2dd9cf10d68aabcb56866f4e81fe24269a5",
                                    "pdf_path" => "qr-pdfs/report_14217_4597038a280d3090be47e02444a7e2dd9cf10d68aabcb56866f4e81fe24269a5.pdf",
                                    "qr_code_path" => "qr-codes/qr_4597038a280d3090be47e02444a7e2dd9cf10d68aabcb56866f4e81fe24269a5.png",
                                    "location_data" => [
                                        "latitude" => "-88.556531",
                                        "longitude" => "80.215528"
                                    ],
                                    "expires_at" => "2025-06-23 17:23:44",
                                    "accessed_times" => 2,
                                    "last_accessed_at" => "2025-06-21 18:16:37",
                                    "status" => "active",
                                    "metadata" => [
                                        "report_title" => "CCB-4769039546",
                                        "generated_at" => "2025-06-21T17:23:44.816622Z",
                                        "user_agent" => "PostmanRuntime/7.44.0",
                                        "ip_address" => "196.137.142.111"
                                    ],
                                    "is_expired" => true,
                                    "is_active" => false,
                                    "public_url" => "https://unstage.bitech.com.sa/api/v1/qr-pdf/public/pdf/4597038a280d3090be47e02444a7e2dd9cf10d68aabcb56866f4e81fe24269a5"
                                ]
                            ],
                            "digging_permit" => [
                                "id" => 6,
                                "report_id" => 14217,
                                "type" => "drilling_permit",
                                "status" => "rejected",
                                "comment" => null,
                                "decision_comment" => "test",
                                "file_path" => null,
                                "metadata" => [],
                                "created_at" => "2025-06-23T05:32:15.000000Z"
                            ],
                            "resolve_fields" => null
                        ]
                    ],
                    "errors" => null,
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/17694/get-steps-check-in',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Notify Unclosed',
                'description' => 'Notifies about reports that remain unclosed. This endpoint returns the total number of unclosed reports, their details (ID, title, status, assignment duration, team, and neighbourhood), and a timestamp of when the notification was generated.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.reports.notify_unclosed",
                    "result" => [
                        "data" => [
                            "total_unclosed_reports" => 1,
                            "notified_reports" => [
                                [
                                    "id" => 1,
                                    "title" => "velit",
                                    "status" => "open",
                                    "created_at" => "2023-06-01 12:00",
                                    "team_id" => 1,
                                    "neighbourhood_id" => 1,
                                    "hours_since_assignment" => 22
                                ]
                            ],
                            "timestamp" => "2025-03-11 12:22:10"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/report/notify-unclosed',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],

        ]);
    }
}
