<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyTableStudentPreference extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_student_preference', function (Blueprint $table) {
            $table->unsignedBigInteger('recommendation_id')->after('student_preference_id');

            $table->foreign('recommendation_id')->references('recommendation_id')->on('table_result_recommendation')->onDelete('cascade');
        });   
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
