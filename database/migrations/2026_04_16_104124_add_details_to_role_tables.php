<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailsToRoleTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $tables = ['students', 'instructors', 'admins', 'moderators'];
        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'name')) {
                        $table->string('name')->nullable()->after('id');
                    }
                    if (!Schema::hasColumn($tableName, 'email')) {
                        $table->string('email')->nullable()->after('name');
                    }
                    if (!Schema::hasColumn($tableName, 'contact')) {
                        $table->string('contact')->nullable()->after('email');
                    }
                    if (!Schema::hasColumn($tableName, 'address')) {
                        $table->string('address')->nullable()->after('contact');
                    }
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('role_tables', function (Blueprint $table) {
            //
        });
    }
}
