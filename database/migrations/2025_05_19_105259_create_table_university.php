<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableUniversity extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_university', function (Blueprint $table) {
            $table->string('university_id', 6)->primary();
            $table->binary('unviersity_logo');
            $table->string('university_name');
            $table->string('university_accreditation', 50);
            $table->string('university_type_id', 7);
            $table->string('university_phone', 12);
            $table->string('university_website');
            $table->string('country_id', 6);
            $table->string('province_id', 6);
            $table->string('city_id', 6);
            $table->decimal('university_latitude', 8,6);
            $table->decimal('university_longitude', 9,6);
            $table->integer('university_min_fee');
            $table->integer('university_max_fee');
            $table->enum('is_available_scholarship', ['0','1']);
            $table->enum('is_istallements', ['0', '1']);
            $table->unsignedTinyInteger('reputation_rating');
            $table->unsignedTinyInteger('facilities_rating');
            $table->unsignedTinyInteger('environment_rating');
            $table->timestamps();

            $table->foreign('university_type_id')->references('university_type_id')->on('table_university_type')->onDelete('cascade');
            $table->foreign('country_id')->references('country_id')->on('table_country')->onDelete('cascade');
            $table->foreign('province_id')->references('province_id')->on('table_province')->onDelete('cascade');
            $table->foreign('city_id')->references('city_id')->on('table_city')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_university');
    }
}
