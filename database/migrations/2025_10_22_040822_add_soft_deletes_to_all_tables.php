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
        // Add soft deletes to users table
        Schema::table('users', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to products table
        Schema::table('products', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to transactions table
        Schema::table('transactions', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to carts table
        Schema::table('carts', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to likes table
        Schema::table('likes', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to data_master table
        Schema::table('data_master', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove soft deletes from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Remove soft deletes from products table
        Schema::table('products', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Remove soft deletes from transactions table
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Remove soft deletes from carts table
        Schema::table('carts', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Remove soft deletes from likes table
        Schema::table('likes', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Remove soft deletes from data_master table
        Schema::table('data_master', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
