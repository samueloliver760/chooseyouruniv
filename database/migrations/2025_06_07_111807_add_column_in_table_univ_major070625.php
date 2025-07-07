<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInTableUnivMajor070625 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_univ_major', function (Blueprint $table) {
            $table->enum('required_portofolio', ['0','1'])->after('mandiri_capacity');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('table_univ_major070625', function (Blueprint $table) {
            //
        });
    }
}
