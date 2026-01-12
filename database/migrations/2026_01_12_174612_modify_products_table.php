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
        Schema::table('products', function (Blueprint $table) {
            $table->text('description')->after('name');
            $table->foreignId('seller_id')->after('description')->constrained('users')->onDelete('cascade');
            $table->dropColumn('price'); // Remove price from products as it will be in brands
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['description', 'seller_id']);
            $table->decimal('price', 8, 2)->after('name');
        });
    }
};
