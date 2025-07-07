<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTablePasswordResets extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_password_resets', function (Blueprint $table) {
            $table->bigIncrements('reset_id');
            $table->string('email', 256)->index(); 
            $table->string('user_id', 6)->nullable();
            $table->string('token', 256);
            $table->string('role_id', 6)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->foreign('role_id')->references('role_id')->on('table_role')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('table_user')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_password_resets');
    }
}