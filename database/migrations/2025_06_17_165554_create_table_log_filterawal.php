<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableLogFilterawal extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_log_filterawal', function (Blueprint $table) {
            $table->bigIncrements('filterawal_id');
            $table->string('university_id', 6);
            $table->unsignedTinyInteger('reputation_rating');
            $table->unsignedTinyInteger('facilities_rating');
            $table->unsignedTinyInteger('environment_rating');
            $table->string('university_coordinate', 256);
            $table->string('univ_major_accreditation',20);

            $table->foreign('university_id')->references('university_id')->on('table_university')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_log_filterawal');
    }
}
