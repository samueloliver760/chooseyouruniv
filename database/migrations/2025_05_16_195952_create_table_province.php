<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableProvince extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_province', function (Blueprint $table) {
            $table->string('province_id',6)->primary();
            $table->string('province_name', 100);
            $table->string('country_id', 6);
            $table->enum('province_is_active', ['0', '1'])->default('1');
            $table->timestamps();

            $table->foreign('country_id')->references('country_id')->on('table_country')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_province');
    }
}
