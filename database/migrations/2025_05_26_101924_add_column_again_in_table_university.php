<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnAgainInTableUniversity extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_university', function (Blueprint $table) {
            $table->integer('university_ranking')->nullable();
            $table->enum('is_require_toefl',['0','1'])->nullable();
            $table->enum('is_require_ielts', ['0','1'])->nullable();
            $table->integer('min_toefl_score')->nullable();
            $table->integer('min_ietls_score')->nullable();
            $table->string('language_of_instruction');
            $table->enum('dorm_avillable', ['0', '1'])->nullable();
            $table->decimal('percentage_inter_student', 3,2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('table_university', function (Blueprint $table) {
            //
        });
    }
}
