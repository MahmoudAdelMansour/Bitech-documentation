<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Database\Seeders\RolePermissionSeeder;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            RolePermissionSeeder::class,
            PackageSeeder::class,
            AuthDocumentSeeder::class,
            TeamDocumentSeeder::class,
            NeighbourhoodDocumentSeeder::class,
            DepartmentDocumentSeeder::class,
            ReportDocumentSeeder::class,
            ReportCustomFieldDocumentSeeder::class,
            ReportMediaDocumentSeeder::class,
            EmployeeDocumentSeeder::class,
            SettingDocumentSeeder::class,
            CustomFieldDocumentSeeder::class,
            AttendanceDocumentSeeder::class,
            PusherNotificationDocumentSeeder::class,
            ConfigrationDocumentSeeder::class,
            ViolationDocumentSeeder::class,
            WereHouseDocumentSeeder::class,
            PackageSeeder::class,
            DeveloperSeeder::class,
            SubscribeSeeder::class,
        ]);
    }
}
