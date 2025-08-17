<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Remove 'name' first
            $table->dropColumn('name');
        });

        Schema::table('users', function (Blueprint $table) {
            // Add first_name and last_name
            $table->string('first_name')->after('id');
            $table->string('last_name')->after('first_name');

            // Add role
            $table->enum('role', ['registrar', 'super_admin'])
                  ->default('registrar')
                  ->after('remember_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Remove new columns
            $table->dropColumn(['first_name', 'last_name', 'role']);

            // Add back original name
            $table->string('name')->after('id');
        });
    }
};
