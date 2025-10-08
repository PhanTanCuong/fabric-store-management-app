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
        //
        Schema::table('users', function (Blueprint $table) {
            $table->char('name',length:50)->change();
            $table->enum('role',['khach_hang','nv_cua_hang','nv_kho'])->default('khach_hang')->after('password');
            $table->enum('status',['inactive','active'])->default('inactive')->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->change();
            $table->dropColumn(['role','status']);
        });

    }
};
