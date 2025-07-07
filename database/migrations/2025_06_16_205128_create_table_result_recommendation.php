<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableResultRecommendation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_result_recommendation', function (Blueprint $table) {
            $table->bigIncrements('recommendation_id');
            $table->string('student_id', 10);
            $table->date('result_date');
            $table->string('province_id', 6);
            $table->string('city_id', 6);
            $table->string('university_id', 6);
            $table->enum('university_type', ['PTN', 'PTS']);
            $table->string('major_id', 6);
            $table->decimal('result_score', 3,2);
            $table->integer('result_rank');
            $table->timestamp('created_at');

            $table->foreign('student_id')->references('student_id')->on('table_student')->onDelete('cascade');
            $table->foreign('province_id')->references('province_id')->on('table_province')->onDelete('cascade');
            $table->foreign('city_id')->references('city_id')->on('table_city')->onDelete('cascade');
            $table->foreign('university_id')->references('university_id')->on('table_university')->onDelete('cascade');
            $table->foreign('major_id')->references('major_id')->on('table_major')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_result_recommendation');
    }
}
