<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableUniversity extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_university', function (Blueprint $table) {
            $table->dropColumn('min_ietls_score');
            $table->dropColumn('is_required_hsk');
            $table->dropColumn('min_hsk_level');
            $table->dropColumn('min_hsk_score');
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
