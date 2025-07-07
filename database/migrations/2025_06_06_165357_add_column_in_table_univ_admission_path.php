<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInTableUnivAdmissionPath extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_univ_admission_path', function (Blueprint $table) {
            $table->enum('univ_type', ['PTN', 'PTS']);
            $table->text('admission_path_desc');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('annoucement_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('table_univ_admission_path', function (Blueprint $table) {
            //
        });
    }
}
