<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableLogHaversine extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_log_haversine', function (Blueprint $table) {
            $table->bigIncrements('haversine_id');
            $table->string('university_id', 6);
            $table->string('univ_lang', 256);
            $table->string('univ_long', 256);
            $table->decimal('lang_radians',6,5);
            $table->decimal('long_radians',6,5);
            $table->decimal('subr_lang',6,5);
            $table->decimal('subr_long',6,5);
            $table->decimal('a_value',11,10);
            $table->decimal('c_value',6,5);
            $table->decimal('d_value',3,2);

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
        Schema::dropIfExists('table_log_haversine');
    }
}
