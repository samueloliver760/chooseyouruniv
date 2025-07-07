<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableScholarshipType extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_scholarship', function (Blueprint $table) {
            $table->string('scholarship_id', 6)->primary();
            $table->string('scholarship_type', 256);
            $table->string('scholarship_type_desc', 256);
            $table->enum('scholarship_is_active', ['0','1'])->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_scholarship_type');
    }
}
