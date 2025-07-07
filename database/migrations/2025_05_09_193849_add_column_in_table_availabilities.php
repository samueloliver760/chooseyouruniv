<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInTableAvailabilities extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_avilabilities', function (Blueprint $table) {
            $table->enum('consult_type', ['Individu', 'Kelompok']);
            $table->integer('max_students');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('table_availabilities', function (Blueprint $table) {
            //
        });
    }
}
