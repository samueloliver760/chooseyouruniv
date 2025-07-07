<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableCity extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_city', function (Blueprint $table) {
            $table->string('city_id',6)->primary();
            $table->string('city_name', 100);
            $table->enum('city_type', ['Kabupaten', 'Kota']);
            $table->string('province_id', 6);
            $table->enum('city_is_active', ['0', '1'])->default('1');
            $table->timestamps();

            $table->foreign('province_id')->references('province_id')->on('table_province')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_city');
    }
}
