<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Enums\Role;
use App\Enums\Status;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //
        Schema::table('users', function (Blueprint $table) {
            $table->enum(
                'role',
                array_column(
                    Role::cases(),
                    'value'
                )
            )
                ->default(Role::Customer->value)
                ->after('password');
            $table->enum(
                'status',
                array_column(
                    Status::cases(),
                    'value'
                )
            )
                ->default(Status::Inactive->value)
                ->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'status'
            ]);
        });

    }
};
