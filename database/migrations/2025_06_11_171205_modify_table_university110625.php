<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyTableUniversity110625 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_university', function (Blueprint $table) {
            $table->dropColumn('university_min_fee');
            $table->dropColumn('university_max_fee');
            $table->dropColumn('university_min_fee_sn');
            $table->dropColumn('university_max_fee_sn');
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
