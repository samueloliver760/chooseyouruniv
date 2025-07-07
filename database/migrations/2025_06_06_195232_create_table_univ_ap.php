<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableUnivAp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_univ_admisson_path', function (Blueprint $table) {
            $table->string('univap_id', 6)->primary();
            $table->string('univap_name');
            $table->string('admission_path_id', 10);
            $table->string('university_id', 6);
            $table->text('univap_desc');
            $table->date('start_date');
            $table->date('end_date');
            $table->date('annoucement_date');
            $table->enum('univap_is_active', ['0', '1']);
            $table->timestamps();

            $table->foreign('admission_path_id')->references('admission_path_id')->on('table_admission_path')->onDelete('cascade');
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
        Schema::dropIfExists('table_univ_ap');
    }
}
