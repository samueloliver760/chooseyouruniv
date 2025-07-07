<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeleteMoreStuffInTableUniversity extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_university', function (Blueprint $table) {
            $table->dropColumn('snbp_capacity');
            $table->dropColumn('snbt_capacity');
            $table->dropColumn('mandiri_capacity');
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
