<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WereHouseDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('documents')->insert([
            [
                'title' => 'List Warehouse Items',
                'description' => 'Retrieve a paginated list of all warehouse items along with their inventory details and related requests.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.items.index",
                    "result" => [
                        "data" => [
                            [
                                "id" => 5,
                                "name" => "Moon",
                                "description" => "this is test",
                                "unit_of_measurement" => "pcs",
                                "initial_quantity" => "1000.00",
                                "category" => "shine",
                                "type" => null,
                                "is_active" => true,
                                "inventory" => [
                                    [
                                        "item_id" => 5,
                                        "item_name" => "Moon",
                                        "unit_of_measurement" => "pcs",
                                        "category" => "shine",
                                        "current_balance" => "1000.00",
                                        "reserved_quantity" => "12.00",
                                        "available_quantity" => 988,
                                        "is_low_stock" => false
                                    ]
                                ],
                                "requests" => [
                                    [
                                        "id" => 14,
                                        "team_id" => 16,
                                        "item_id" => 5,
                                        "quantity" => "200.00",
                                        "notes" => "this is test",
                                        "status" => "pending",
                                        "rejection_reason" => null,
                                        "requested_by" => 9,
                                        "processed_by" => null,
                                        "processed_at" => null,
                                        "created_at" => "2025-07-09 01:54"
                                    ]
                                ],
                                "created_at" => "2025-07-09 10:21"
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/items',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Create Warehouse Item',
                'description' => 'Create a new item in the warehouse with its initial quantity, category, and unit of measurement.',
                'example_request' => json_encode([
                    "name" => "this is test 2",
                    "description" => "this is test",
                    "unit_of_measurement" => "pcs",
                    "initial_quantity" => 1000,
                    "category" => "this category test",
                    // "type" => "optional",
                    // "is_active" => true
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.items.created",
                    "result" => [
                        "data" => [
                            "id" => 6,
                            "name" => "this is test 2",
                            "description" => "this is test",
                            "unit_of_measurement" => "pcs",
                            "initial_quantity" => "1000",
                            "category" => "this category test",
                            "type" => null,
                            "is_active" => null,
                            "inventory" => [],
                            "requests" => [],
                            "created_at" => "2025-09-03 03:07"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/items',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Warehouse Item Details',
                'description' => 'Retrieve detailed information for a specific warehouse item, including its inventory and request history.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.items.show",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "name" => "test",
                            "description" => "test",
                            "unit_of_measurement" => "",
                            "initial_quantity" => "1.00",
                            "category" => "test",
                            "type" => "test",
                            "is_active" => true,
                            "inventory" => [
                                [
                                    "item_id" => 1,
                                    "item_name" => "test",
                                    "unit_of_measurement" => "",
                                    "category" => "test",
                                    "current_balance" => "100.00",
                                    "reserved_quantity" => "0.00",
                                    "available_quantity" => 100,
                                    "is_low_stock" => false
                                ],
                                [
                                    "item_id" => 1,
                                    "item_name" => "test",
                                    "unit_of_measurement" => "",
                                    "category" => "test",
                                    "current_balance" => "500.00",
                                    "reserved_quantity" => "24.00",
                                    "available_quantity" => 476,
                                    "is_low_stock" => false
                                ]
                            ],
                            "requests" => [
                                [
                                    "id" => 16,
                                    "team_id" => 3,
                                    "item_id" => 1,
                                    "quantity" => "1.00",
                                    "notes" => null,
                                    "status" => "approved",
                                    "rejection_reason" => null,
                                    "requested_by" => 43,
                                    "processed_by" => 43,
                                    "processed_at" => "2025-07-10T23:07:44.000000Z",
                                    "created_at" => "2025-07-09 10:26"
                                ],
                                // ... more request history
                            ],
                            "created_at" => "2025-07-01 01:21"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/items/1',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Update Warehouse Item',
                'description' => 'Update an existing warehouse item’s details, including name, description, unit of measurement, initial quantity, and category.',
                'example_request' => json_encode([
                    "name" => "this is test 23",
                    "description" => "this is test 1s",
                    "unit_of_measurement" => "pcs",
                    "initial_quantity" => 10,
                    "category" => "this category test"
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.items.updated",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "name" => "this is test 23",
                            "description" => "this is test 1s",
                            "unit_of_measurement" => "pcs",
                            "initial_quantity" => 10,
                            "category" => "this category test",
                            "type" => "test",
                            "is_active" => true,
                            "inventory" => [
                                [
                                    "item_id" => 1,
                                    "item_name" => "this is test 23",
                                    "unit_of_measurement" => "pcs",
                                    "category" => "this category test",
                                    "current_balance" => "100.00",
                                    "reserved_quantity" => "0.00",
                                    "available_quantity" => 100,
                                    "is_low_stock" => false
                                ],
                                [
                                    "item_id" => 1,
                                    "item_name" => "this is test 23",
                                    "unit_of_measurement" => "pcs",
                                    "category" => "this category test",
                                    "current_balance" => "500.00",
                                    "reserved_quantity" => "24.00",
                                    "available_quantity" => 476,
                                    "is_low_stock" => false
                                ]
                            ],
                            "requests" => [
                                [
                                    "id" => 1,
                                    "team_id" => 3,
                                    "item_id" => 1,
                                    "quantity" => "50.00",
                                    "notes" => "this is test",
                                    "status" => "completed",
                                    "rejection_reason" => null,
                                    "requested_by" => 2,
                                    "processed_by" => 18,
                                    "processed_at" => "2025-07-07T11:06:48.000000Z",
                                    "created_at" => "2025-07-01 01:23"
                                ],
                                // ... additional request history
                            ],
                            "created_at" => "2025-07-01 01:21"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'PUT',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/items/1',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Delete Warehouse Item',
                'description' => 'Delete (archive) a warehouse item by its ID. This action cannot be undone.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.items.deleted",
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/items/1',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Team Balance for Item',
                'description' => 'Retrieve the balance details of a specific warehouse item for a given team, including current balance, reserved quantity, and available quantity.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.items.team_balance",
                    "result" => [
                        "data" => [
                            "item_id" => 2,
                            "team_id" => "2",
                            "current_balance" => 0,
                            "reserved_quantity" => 0,
                            "available_quantity" => 0,
                            "unit_of_measurement" => "pcs"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/items/2/team-balance?team_id=2',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Create Warehouse Request',
                'description' => 'Create a new warehouse request by providing the team, item, quantity, and optional notes. The request will be created in a pending status until processed.',
                'example_request' => json_encode([
                    "team_id" => 15,
                    "item_id" => 5,
                    "quantity" => 10,
                    "notes" => "this is test"
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.requests.created",
                    "result" => [
                        "data" => [
                            "id" => 21,
                            "team_id" => 15,
                            "item_id" => 5,
                            "quantity" => "10.00",
                            "notes" => "this is test",
                            "status" => "pending",
                            "rejection_reason" => null,
                            "requested_by" => 2,
                            "processed_by" => null,
                            "processed_at" => null,
                            "item" => [
                                "id" => 5,
                                "name" => "Moon",
                                "description" => "this is test",
                                "unit_of_measurement" => "pcs",
                                "initial_quantity" => "1000.00",
                                "category" => "shine",
                                "type" => null,
                                "is_active" => true,
                                "created_at" => "2025-07-09 10:21"
                            ],
                            "requested_by_user" => [
                                "id" => 2,
                                "name" => "Admin2",
                                "email" => "Admin@bitech.com",
                                "phone" => "0545406582",
                                "status" => "active",
                                "team_id" => 15,
                                "roles" => ["Admin"],
                                "created_at" => "2025-03-12 07:54"
                            ],
                            "created_at" => "2025-09-03 03:27"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/requests',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Show Warehouse Request',
                'description' => 'Retrieve detailed information about a specific warehouse request, including the item, requesting user, processing user, and its status.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.requests.show",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "team_id" => 3,
                            "item_id" => 1,
                            "quantity" => "50.00",
                            "notes" => "this is test",
                            "status" => "completed",
                            "rejection_reason" => null,
                            "requested_by" => 2,
                            "processed_by" => 18,
                            "processed_at" => "2025-07-07T11:06:48.000000Z",
                            "item" => null,
                            "requested_by_user" => [
                                "id" => 2,
                                "name" => "Admin2",
                                "email" => "Admin@bitech.com",
                                "phone" => "0545406582",
                                "status" => "active",
                                "team_id" => 15,
                                "roles" => ["Admin"],
                                "created_at" => "2025-03-12 07:54"
                            ],
                            "processed_by_user" => [
                                "id" => 18,
                                "name" => "Admin2",
                                "email" => "Admin@admin.com",
                                "roles" => ["Admin"],
                                "created_at" => "2025-04-07 04:22"
                            ],
                            "created_at" => "2025-07-01 01:23"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/requests/1',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Update Warehouse Request Status',
                'description' => 'Update the status of a specific warehouse request. A request can be approved, rejected, or completed. If rejected, a rejection reason is required.',
                'example_request' => json_encode([
                    "status" => "completed", // options: approved, rejected, completed
                    "rejection_reason" => "this is test" // required if status = rejected
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.requests.status_updated",
                    "result" => [
                        "data" => [
                            "id" => 19,
                            "team_id" => 3,
                            "item_id" => 5,
                            "quantity" => "12.00",
                            "notes" => null,
                            "status" => "completed",
                            "rejection_reason" => "this is test",
                            "requested_by" => 43,
                            "processed_by" => 2,
                            "processed_at" => "2025-09-03T12:34:10.000000Z",
                            "item" => [
                                "id" => 5,
                                "name" => "Moon",
                                "description" => "this is test",
                                "unit_of_measurement" => "pcs",
                                "initial_quantity" => "1000.00",
                                "category" => "shine",
                                "type" => null,
                                "is_active" => true,
                                "created_at" => "2025-07-09 10:21"
                            ],
                            "requested_by_user" => [
                                "id" => 43,
                                "name" => "Team Leader",
                                "email" => "admin@team.com",
                                "phone" => "012345678",
                                "status" => "active",
                                "team_id" => 3,
                                "roles" => ["Team Leader"],
                                "created_at" => "2025-06-30 05:39"
                            ],
                            "processed_by_user" => [
                                "id" => 2,
                                "name" => "Admin2",
                                "email" => "Admin@bitech.com",
                                "status" => "active",
                                "team_id" => 15,
                                "roles" => ["Admin"],
                                "created_at" => "2025-03-12 07:54"
                            ],
                            "created_at" => "2025-07-11 02:40"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'PUT',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/requests/19/status',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Item Team Balances',
                'description' => 'Retrieve the balance details of a specific warehouse item across different teams, including total balance and per-team balances.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.inventory.item_balances",
                    "result" => [
                        "data" => [
                            "item" => [
                                "id" => 2,
                                "name" => "sparkel",
                                "description" => "this is test",
                                "unit_of_measurement" => "pcs",
                                "initial_quantity" => "1000.00",
                                "category" => "shine",
                                "type" => null,
                                "is_active" => true,
                                "created_at" => "2025-07-07T08:06:30.000000Z",
                                "updated_at" => "2025-07-07T08:06:30.000000Z",
                                "deleted_at" => null
                            ],
                            "team_balances" => [],
                            "total_balance" => 0
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/inventory/items/2/team-balances',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get Team Inventory',
                'description' => 'Retrieve the inventory details of all items assigned to a specific team, including available balances.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.inventory.team_inventory",
                    "result" => [
                        "data" => []
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'GET',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/inventory/team?team_id=15',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Get User Inventory',
                'description' => 'Retrieve the inventory details of all items assigned to the currently authenticated user, including balances, reserved quantities, and low-stock status.',
                'example_request' => json_encode([], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.inventory.user_inventory",
                    "result" => [
                        "data" => [
                            [
                                "item_id" => 1,
                                "item_name" => "this is test 1",
                                "unit_of_measurement" => "pcs",
                                "category" => "this category test",
                                "current_balance" => "0.00",
                                "reserved_quantity" => "0.00",
                                "available_quantity" => 0,
                                "is_low_stock" => true
                            ],
                            [
                                "item_id" => 1,
                                "item_name" => "this is test 1",
                                "unit_of_measurement" => "pcs",
                                "category" => "this category test",
                                "current_balance" => "0.00",
                                "reserved_quantity" => "0.00",
                                "available_quantity" => 0,
                                "is_low_stock" => true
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/inventory/user',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Adjust Inventory Stock',
                'description' => 'Manually adjust the stock level of a specific item for a team. Supports increasing or decreasing the balance, with an optional note for audit tracking.',
                'example_request' => json_encode([
                    "item_id" => 1,
                    "team_id" => 1,
                    "adjustment_type" => "increase", // increase | decrease
                    "quantity" => 20,
                    "notes" => "this is test"
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.inventory.stock_adjusted",
                    "result" => [
                        "data" => [
                            "item_id" => 1,
                            "item_name" => "this is test 1",
                            "unit_of_measurement" => "pcs",
                            "category" => "this category test",
                            "current_balance" => "20.00",
                            "reserved_quantity" => "0.00",
                            "available_quantity" => 20,
                            "is_low_stock" => false
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/inventory/adjust',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Warehouse Audit Logs',
                'description' => 'Retrieve a paginated list of warehouse audit logs. Each log contains information about the action performed (e.g., inventory adjustments, disbursements), the affected entity, the user responsible, and related references. Useful for tracking changes and ensuring accountability.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.audit.index",
                    "result" => [
                        "data" => [
                            [
                                "id" => 18,
                                "action" => "inventory_disbursed",
                                "entity_type" => "inventory",
                                "entity_id" => 2,
                                "user_id" => 2,
                                "old_values" => null,
                                "new_values" => [
                                    "quantity_disbursed" => "20.00",
                                    "current_balance" => 0
                                ],
                                "notes" => "Disbursed 20.00 pcs from user 2 to team 1",
                                "reference_type" => "App\\Models\\WarehouseRequest",
                                "reference_id" => 1,
                                "user" => [
                                    "id" => 2,
                                    "name" => "Admin2",
                                    "email" => "Admin@bitech.com",
                                    "phone" => "05454065813",
                                    "status" => "active",
                                    "team_id" => 3,
                                    "roles" => ["Admin"],
                                    "permissions" => [
                                        "VIEW_USER" => true,
                                        "CREATE_USER" => true,
                                        "UPDATE_USER" => true,
                                        "DELETE_USER" => true
                                    ],
                                    "created_at" => "2025-03-12 06:54"
                                ],
                                "created_at" => "2025-06-30 06:49"
                            ]
                        ],
                        "pagination" => [
                            "total" => 19,
                            "count" => 10,
                            "per_page" => 10,
                            "current_page" => 1,
                            "total_pages" => 2,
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/audit',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Entity-Specific Audit Logs',
                'description' => 'Retrieve audit logs for a specific warehouse entity (e.g., inventory item, request, etc.). Useful for tracking all actions performed on a particular record, including stock increases, disbursements, and status updates.',
                'example_request' => json_encode([
                    "entity_type" => "inventory", // The type of entity (e.g., "inventory", "request")
                    "entity_id" => 2              // The ID of the entity to fetch logs for
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.audit.entity_log",
                    "result" => [
                        "data" => [
                            [
                                "id" => 18,
                                "action" => "inventory_disbursed",
                                "entity_type" => "inventory",
                                "entity_id" => 2,
                                "user_id" => 2,
                                "old_values" => null,
                                "new_values" => [
                                    "quantity_disbursed" => "20.00",
                                    "current_balance" => 0
                                ],
                                "notes" => "Disbursed 20.00 pcs from user 2 to team 1",
                                "reference_type" => "App\\Models\\WarehouseRequest",
                                "reference_id" => 1,
                                "user" => [
                                    "id" => 2,
                                    "name" => "Admin2",
                                    "email" => "Admin@bitech.com",
                                    "phone" => "05454065813",
                                    "status" => "active",
                                    "team_id" => 3,
                                    "roles" => ["Admin"]
                                ],
                                "created_at" => "2025-06-30 06:49"
                            ],
                            [
                                "id" => 6,
                                "action" => "inventory_increased",
                                "entity_type" => "inventory",
                                "entity_id" => 2,
                                "user_id" => 2,
                                "old_values" => [
                                    "current_balance" => 0
                                ],
                                "new_values" => [
                                    "current_balance" => 20
                                ],
                                "notes" => "Stock increased by 20",
                                "reference_type" => null,
                                "reference_id" => null,
                                "user" => [
                                    "id" => 2,
                                    "name" => "Admin2",
                                    "email" => "Admin@bitech.com",
                                    "phone" => "05454065813",
                                    "status" => "active",
                                    "team_id" => 3,
                                    "roles" => ["Admin"]
                                ],
                                "created_at" => "2025-06-30 06:44"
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/audit/entity?entity_type=inventory&entity_id=2',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'List Fulfillments',
                'description' => 'Retrieve a list of all warehouse fulfillments. Each fulfillment represents stock issued to a team based on a completed warehouse request. Includes item and request details for traceability.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.warehouse.fulfillments.index",
                    "result" => [
                        "data" => [
                            [
                                "id" => 3,
                                "request_id" => 1,
                                "item_id" => 1,
                                "team_id" => 1,
                                "quantity_fulfilled" => 20,
                                "fulfilled_by" => 2,
                                "fulfilled_at" => "2025-06-30T15:49:51.000000Z",
                                "notes" => "Auto-generated on request completion",
                                "item" => [
                                    "id" => 1,
                                    "name" => "this is test 1",
                                    "description" => "this is test",
                                    "unit_of_measurement" => "pcs",
                                    "initial_quantity" => "1000.00",
                                    "category" => "this category test",
                                    "is_active" => true,
                                    "created_at" => "2025-06-30 06:43"
                                ],
                                "request" => [
                                    "id" => 1,
                                    "team_id" => 1,
                                    "item_id" => 1,
                                    "quantity" => "20.00",
                                    "notes" => "this is test",
                                    "status" => "completed",
                                    "rejection_reason" => "this is test",
                                    "requested_by" => 2,
                                    "processed_by" => 2,
                                    "processed_at" => "2025-06-30T15:49:51.000000Z",
                                    "created_at" => "2025-06-30 06:44"
                                ]
                            ],
                            [
                                "id" => 2,
                                "request_id" => 6,
                                "item_id" => 1,
                                "team_id" => 1,
                                "quantity_fulfilled" => 10,
                                "fulfilled_by" => 2,
                                "fulfilled_at" => "2025-06-30T15:46:41.000000Z",
                                "notes" => "Auto-generated on request completion"
                            ],
                            [
                                "id" => 1,
                                "request_id" => 5,
                                "item_id" => 1,
                                "team_id" => 1,
                                "quantity_fulfilled" => 10,
                                "fulfilled_by" => 2,
                                "fulfilled_at" => "2025-06-30T15:46:36.000000Z",
                                "notes" => "Auto-generated on request completion"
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
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/warehouse/fulfillments',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],

        ]);

    }
}
