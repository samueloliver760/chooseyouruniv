<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableUser extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_user', function (Blueprint $table) {
            $table->string('user_id',6)->primary();
            $table->string('user_name',256);
            $table->string('user_email', 256)->unique();
            $table->string('user_role_id', 6);
            $table->string('user_password', 256);
            $table->enum('user_is_suspended', ['0', '1'])->default('0');
            $table->enum('user_is_activated', ['0', '1'])->default('1');     
            $table->timestamps();

            $table->foreign('user_role_id')->references('role_id')->on('table_role')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_user');
    }
}
