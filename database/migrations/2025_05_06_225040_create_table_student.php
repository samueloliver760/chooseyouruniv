<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableStudent extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_student', function (Blueprint $table) {
            $table->string('student_id', 10)->primary();
            $table->string('user_id',6 );
            $table->string('student_name', 100);
            $table->enum('student_gender', ['Laki-Laki', 'Perempuan']);
            $table->date('student_birthdate');
            $table->string('student_domicile', 256);
            $table->string('student_class', 10);
            $table->string('student_graduate_year', 4);
            $table->enum('student_is_active', ['0','1'])->default('1');
            $table->binary('student_photo');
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
        Schema::dropIfExists('table_student');
    }
}
