<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableUnivScholarship extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_univ_scholarship', function (Blueprint $table) {
            $table->bigIncrements('univ_scholarship_id');
            $table->string('univ_scholarship_name', 256);
            $table->string('university_id', 6)->nullable();
            $table->string('scholarship_id', 10);
            $table->integer('univ_scholarship_min_coverage');
            $table->integer('univ_scholarship_max_coverage');
            $table->string('univ_scholarship_desc', 256);
            $table->date('univ_scholarship_start_date');
            $table->date('univ_scholarship_end_date');
            $table->enum('umiv_scholarship_is_active', ['0','1'])->default('1');
            $table->timestamps();

            $table->foreign('university_id')->references('university_id')->on('table_university')->onDelete('cascade');
            $table->foreign('scholarship_id')->references('scholarship_id')->on('table_scholarship')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_univ_scholarship');
    }
}
