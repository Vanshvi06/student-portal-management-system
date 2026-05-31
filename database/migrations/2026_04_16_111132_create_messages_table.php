<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMessagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->text('msg');
            $table->unsignedBigInteger('fr_sender_id');
            $table->unsignedBigInteger('fr_reciver_id');
            $table->timestamps();

            $table->foreign('fr_sender_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('fr_reciver_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('messages');
    }
}
