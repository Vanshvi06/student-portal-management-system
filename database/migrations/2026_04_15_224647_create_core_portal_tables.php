<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCorePortalTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
            });
        }

        if (!Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('pbody');
                $table->unsignedBigInteger('fr_user_id');
                $table->unsignedBigInteger('fr_category_id');
                $table->integer('status')->default(1);
                $table->integer('views')->default(0);
                $table->string('image')->nullable();
                $table->timestamps();
            });
        } else {
            // Add missing columns to existing posts table if they don't exist
            Schema::table('posts', function (Blueprint $table) {
                if (!Schema::hasColumn('posts', 'pbody')) {
                    $table->text('pbody')->after('title');
                }
                if (!Schema::hasColumn('posts', 'fr_user_id')) {
                    $table->unsignedBigInteger('fr_user_id')->after('pbody');
                }
                if (!Schema::hasColumn('posts', 'fr_category_id')) {
                    $table->unsignedBigInteger('fr_category_id')->after('fr_user_id');
                }
                if (!Schema::hasColumn('posts', 'status')) {
                    $table->integer('status')->default(1)->after('fr_category_id');
                }
                if (!Schema::hasColumn('posts', 'views')) {
                    $table->integer('views')->default(0)->after('status');
                }
                if (!Schema::hasColumn('posts', 'image')) {
                    $table->string('image')->nullable()->after('views');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('posts');
        Schema::dropIfExists('categories');
    }
}
