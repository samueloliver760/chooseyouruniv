<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableAdmissionPath extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_admission_path', function (Blueprint $table) {
            $table->string('admission_path_id',10)->primary();
            $table->string('admission_path_type');
            $table->enum('university_type', ['PTN', 'PTS']);
            $table->text('admission_path_desc');
            $table->date('start_date');
            $table->date('end_date');
            $table->date('annocument_date');
            $table->enum('admission_path_is_active', ['0','1'])->default('1');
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
        Schema::dropIfExists('table_admission_path');
    }
}
