<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableStudentPreference extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_student_preference', function (Blueprint $table) {
            $table->bigIncrements('student_preference_id');
            $table->string('session_id', 100);
            $table->string('location_preference',256);
            $table->string('coordinate', 256)->nullable();
            $table->string('distance_preference', 256)->nullable();
            $table->char('have_place')->nullable();
            $table->char('enabled_dorm')->nullable();
            $table->char('enable_scholarship')->nullable();
            $table->string('priority_1');
            $table->string('priority_2');
            $table->string('priority_3');
            $table->string('priority_4');
            $table->string('priority_5');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_student_preference');
    }
}
