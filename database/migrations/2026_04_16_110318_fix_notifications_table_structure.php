<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixNotificationsTableStructure extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('notifications');
        
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('msg');
            $table->unsignedBigInteger('fr_user_id'); // Sender
            $table->unsignedBigInteger('fr_notifier_user_id'); // Recipient
            $table->timestamps();

            $table->foreign('fr_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('fr_notifier_user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notifications');
    }
}
