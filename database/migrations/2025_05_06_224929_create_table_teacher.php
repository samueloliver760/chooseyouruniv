<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableTeacher extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_teacher', function (Blueprint $table) {
            $table->string('teacher_id', 12)->primary();
            $table->string('user_id', 6);
            $table->string('teacher_name', 100);
            $table->enum('teacher_gender', ['Pria', 'Wanita']);
            $table->enum('teacher_status', ['Honorer', 'Tetap']);
            $table->date('teacher_birthdate');
            $table->string('teacher_domicile', 256);
            $table->enum('teacher_is_active', ['0', '1'])->default('1');
            $table->binary('teacher_photo');
            $table->timestamps();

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
        Schema::dropIfExists('table_teacher');
    }
}
