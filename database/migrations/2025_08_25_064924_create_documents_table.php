<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('example_request')->nullable();
            $table->json('example_resource')->nullable();
            $table->enum('type',['GET','POST','put','DELETE','PATCH'])->default('GET'); // text enum Class
            $table->json('header')->nullable();
            $table->text('base_url')->nullable();
            $table->timestamps();
        });
    }

    /**.
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
