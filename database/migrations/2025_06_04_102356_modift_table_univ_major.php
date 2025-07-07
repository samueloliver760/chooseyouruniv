<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModiftTableUnivMajor extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_univ_major', function (Blueprint $table) {
        $table->dropColumn('univ_major_capacity');
        $table->integer('snbp_capacity')->nullable();
        $table->integer('snbt_capacity')->nullable();
        $table->integer('mandiri_capacity')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
