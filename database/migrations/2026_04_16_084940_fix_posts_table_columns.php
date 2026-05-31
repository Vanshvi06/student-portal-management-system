<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixPostsTableColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'description')) {
                $table->dropColumn('description');
            }
            if (!Schema::hasColumn('posts', 'pbody')) {
                $table->text('pbody')->nullable()->after('title');
            }
            if (!Schema::hasColumn('posts', 'fr_user_id')) {
                $table->unsignedBigInteger('fr_user_id')->nullable()->after('pbody');
            }
            if (!Schema::hasColumn('posts', 'fr_category_id')) {
                $table->unsignedBigInteger('fr_category_id')->nullable()->after('fr_user_id');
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

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['pbody', 'fr_user_id', 'fr_category_id', 'status', 'views', 'image']);
        });
    }
}
