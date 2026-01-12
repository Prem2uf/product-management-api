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
        Schema::table('users', function (Blueprint $table) {
            $table->string('mobile_no')->nullable()->after('email');
            $table->string('country')->nullable()->after('mobile_no');
            $table->string('state')->nullable()->after('country');
            $table->json('skills')->nullable()->after('state');
            $table->enum('role', ['admin', 'seller'])->default('seller')->after('skills');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['mobile_no', 'country', 'state', 'skills', 'role']);
        });
    }
};
