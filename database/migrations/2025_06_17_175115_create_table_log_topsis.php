<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableLogTopsis extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_log_topsis', function (Blueprint $table) {
            $table->bigIncrements('topsis_id');
            $table->string('university_id');
            $table->unsignedTinyInteger('reputation_rating_new');
            $table->unsignedTinyInteger('facilities_rating_new');
            $table->unsignedTinyInteger('environment_new');
            $table->unsignedTinyInteger('location_rating');
            $table->unsignedTinyInteger('accredication_rating');
            $table->decimal('reputation_nk',8,4);
            $table->decimal('facilities_nk',8,4);
            $table->decimal('environment_nk',8,4);
            $table->decimal('location_nk',8,4);
            $table->decimal('accredication_nk',8,4);
            $table->decimal('reputation_na',8,4);
            $table->decimal('facilities_na',8,4);
            $table->decimal('environment_na',8,4);
            $table->decimal('location_na',8,4);
            $table->decimal('accredication_na',8,4);
            $table->decimal('reputation_mktb',8,4);
            $table->decimal('facilities_mktb',8,4);
            $table->decimal('environment_mktb',8,4);
            $table->decimal('location_mktb',8,4);
            $table->decimal('accredication_mktb',8,4);
            $table->decimal('reputation_pos',8,4);
            $table->decimal('facilities_pos',8,4);
            $table->decimal('environment_pos',8,4);
            $table->decimal('location_pos',8,4);
            $table->decimal('accredication_pos',8,4);
            $table->decimal('reputation_neg',8,4);
            $table->decimal('facilities_neg',8,4);
            $table->decimal('environment_neg',8,4);
            $table->decimal('location_neg',8,4);
            $table->decimal('accredication_neg',8,4);
            $table->decimal('solusi_positif',8,4);
            $table->decimal ('solusi_negatif',8,4);
            $table->decimal('distance',8,4);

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
        Schema::dropIfExists('table_log_topsis');
    }
}
