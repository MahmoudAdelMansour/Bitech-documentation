<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('documents')->insert([
            [
                'title' => 'Login',
                'description' => 'Authenticate a user using phone and password.
    On success, an access token will be returned.
    ⚠️ This token must be included in the `Authorization: Bearer <token>` header for all subsequent requests that require authentication.',
                'example_request' => json_encode([
                    "phone" => "0545406582",
                    "password" => "password@123"
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.auth.login",
                    "result" => [
                        "data" =>[
                            "id" => 2,
                            "name" => "Admin2",
                            "email" => "Admin@bitech.com",
                            "employment_number" => null,
                            "phone" => "0545406582",
                            "position" => null,
                            "date_of_hire" => null,
                            "status" => "active",
                            "department_id" => 4,
                            "theme" => "default",
                            "theme_color" => null,
                            "team_id" => 15,
                            "team_leader_tag" => null,
                            "team_member_tag" => "T-6815daac3008c",
                            "roles" => [
                                "Admin"
                            ],
                            "permissions" => [
                                "CONFIGURE_WIDGET" => true,
                                "CREATE_ACTIVITYLOG" => true,
                                "CREATE_CHART" => true,
                                "CREATE_CUSTOMFIELD" => true,
                                "CREATE_DASHBOARD" => true,
                                "CREATE_DASHBOARDCARD" => true,
                                "CREATE_DEPARTMENT" => true,
                                "CREATE_DRILLINGPERMITREQUEST" => true,
                                "CREATE_FIELDVISIBILITYRULE" => true,
                                "CREATE_FILE" => true,
                                "CREATE_NEIGHBOURHOOD" => true,
                                "CREATE_PERMISSION" => true,
                                "CREATE_QRPDFLINK" => true,
                                "CREATE_REPORT" => true,
                                "CREATE_REPORTIMAGE" => true,
                            ],
                            "created_at" => "2025-03-12 07:54",
                            "access_token" => "608|Vp4oEhNilwkHqwzssUlqXYwcyJUzVgcFI7anqyo0410158c1",
                            "existing_tokens_count" => 13
                        ],
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json"
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/login',
                'created_at' => Carbon::parse('2025-08-25 19:59:29'),
                'updated_at' => Carbon::parse('2025-08-27 09:16:56'),
            ],
            [
                'title' => 'logout',
                'description' => 'Log out the currently authenticated user.
                This request requires a valid access token in the `Authorization: Bearer <token>` header.
                After logout, the provided token will be revoked and can no longer be used.',
                'example_request' => json_encode([
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.auth_logout",
                    "result"=> [
                        "data"=> []
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/logout',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Update Password',
                'description' => 'This endpoint allows an authenticated user to update their account password.
It requires the current email, a new password, and a password confirmation to ensure correctness.
The request must include a valid Bearer token in the Authorization header.',
                'example_request' => json_encode([
                    "email" => "admin@admin",
                    "password" => "password@123",
                    "password_confirmation" => "password@123"
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.auth_update_password",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "name" => "Admin",
                            "email" => "Admin@test.com",
                            "email_verified_at" => null,
                            "created_at" => "2025-01-28T10:57:50.000000Z",
                            "updated_at" => "2025-01-28T11:58:27.000000Z",
                            "employment_number" => null,
                            "phone" => "1-956-358-7818",
                            "position" => null,
                            "date_of_hire" => null,
                            "status" => "active",
                            "department_id" => null,
                            "theme" => "default",
                            "theme_color" => null
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/update-password',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Forgot Password',
                'description' => 'This endpoint is used when a user forgets their password.
By providing a valid email address, the system will send a password reset link or instructions to the user\'s email.
No authentication token is required for this request.'
                ,
                'example_request' => json_encode([
                    "email" => "admin@admin",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.auth_forgot_password",
                    "result" => [
                        "data" =>[]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/forgot-password',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Reset Password',
                'description' => 'This endpoint allows a user to reset their password after receiving a verification code.
The request must include the user\'s email, the verification code sent to their email,
the new password, and a confirmation of the new password.',
                'example_request' => json_encode([
                    "email" => "admin@admin",
                    "code" => "245678",
                    "password" => "password@123",
                    "password_confirmation" => "password@123"
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.auth_logout",
                    "result"=> [
                        "data"=> []
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/reset-password',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Verify Code',
                'description' => 'This endpoint verifies the reset code sent to the user\'s email.
It ensures that the provided code matches the one generated by the system before allowing a password reset.',
                'example_request' => json_encode([
                    "email" => "admin@admin",
                    "code" => "245678",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status"=> true,
                    "code"=> 200,
                    "title"=> "base.title_success",
                    "message"=> "base.auth_logout",
                    "result"=> [
                        "data"=> []
                    ],
                    "errors"=> null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/verify-code',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Check User',
                'description' => 'This endpoint retrieves the authenticated user\'s profile and permissions.
It returns detailed information such as ID, name, email, role, permissions,
and access token. A valid Bearer token must be provided in the Authorization header.',
                'example_request' => json_encode([

                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.auth_check_user",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "name" => "Admin",
                            "email" => "eydaob@gmail.com",
                            "employment_number" => null,
                            "phone" => "1-956-358-7818",
                            "position" => null,
                            "date_of_hire" => null,
                            "status"=> "active",
                            "department_id"=> null,
                            "theme" => "default",
                            "theme_color" => null,
                            "role" => [
                                "super_admin"
                            ],
                            "permissions" => [
                                "view_users",
                                "create_users",
                                "edit_users",
                                "delete_users",
                                "view_roles",
                                "create_roles",
                                "edit_roles",
                                "delete_roles",
                                "view_posts",
                                "create_posts",
                                "edit_posts",
                                "delete_posts"
                            ],
                            "created_at"=> "2025-01-28 02:10",
                            "access_token" => "9|5BgJnjtPgtCSyYtaq3m1xjg7NxA7P0lrlfgeXooGe20520a1"
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/check-user?destroy_other_sessions=true',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
            [
                'title' => 'Profile Update',
                'description' => 'This endpoint allows the authenticated user to update their profile information.
It supports updating fields such as name, email, password, phone number, position,
employment details, account status, department, and theme preferences.
A valid Bearer token is required in the Authorization header.',
                'example_request' => json_encode([
                    "name" => "admin",
                    "email" => "admin@admin",
                    "password" => "password@123",
                    "password_confirmation" => "password@123",
                    "phone" => "1-956-358-7818",
                    "position" => null,
                    "date_of_hire" => null,
                    "status"=> "active",
                    "department_id"=> null,
                    "theme" => "default",
                    "theme_color" => "#FFF",
                ], JSON_PRETTY_PRINT),
                'example_resource' => json_encode([
                    "status" => true,
                    "code" => 200,
                    "title" => "base.title_success",
                    "message" => "base.auth_check_user",
                    "result" => [
                        "data" => [
                            "id" => 1,
                            "name" => "Admin",
                            "email" => "eydaob@gmail.com",
                            "employment_number" => null,
                            "phone" => "1-956-358-7818",
                            "position" => null,
                            "date_of_hire" => null,
                            "status"=> "active",
                            "department_id"=> null,
                            "theme" => "default",
                            "theme_color" => null,
                            "role" => [
                                "super_admin"
                            ],
                            "permissions" => [
                                "view_users",
                                "create_users",
                                "edit_users",
                                "delete_users",
                                "view_roles",
                                "create_roles",
                                "edit_roles",
                                "delete_roles",
                                "view_posts",
                                "create_posts",
                                "edit_posts",
                                "delete_posts"
                            ],
                            "created_at" => "2025-01-28 02:10",
                            "updated_at" => "2025-01-28 02:10",
                        ]
                    ],
                    "errors" => null
                ], JSON_PRETTY_PRINT),
                'type' => 'POST',
                'header' => json_encode([
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer 609|QL2gikwTIzAjChTvWhsottNAd2Dch2XpDbfhw4m81820588c",
                ], JSON_PRETTY_PRINT),
                'base_url' => 'https://unstage.bitech.com.sa/api/v1/auth/profile/update',
                'created_at' => Carbon::parse('2025-08-27 09:44:48'),
                'updated_at' => Carbon::parse('2025-08-27 09:44:48'),
            ],
        ]);
    }
}
