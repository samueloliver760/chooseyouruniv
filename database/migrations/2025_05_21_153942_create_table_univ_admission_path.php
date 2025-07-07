<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableUnivAdmissionPath extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_univ_admission_path', function (Blueprint $table) {
            $table->bigIncrements('univ_admision_path_id');
            $table->string('univ_admission_path_name');
            $table->string('university_id', 6);
            $table->string('admission_path_id', 10);
            $table->integer('univ_admission_path_capacity')->nullable();
            $table->enum('is_active', ['0','1'])->default('1');
            $table->timestamps();

            $table->foreign('university_id')->references('university_id')->on('table_university')->onDelete('cascade');
            $table->foreign('admission_path_id')->references('admission_path_id')->on('table_admission_path')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_univ_admission_path');
    }
}
