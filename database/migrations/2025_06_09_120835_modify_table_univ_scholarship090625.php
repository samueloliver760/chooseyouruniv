<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyTableUnivScholarship090625 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_univ_scholarship', function (Blueprint $table) {
            $table->dropColumn('univ_scholarship_min_coverage');
            $table->dropColumn('univ_scholarship_max_coverage');
            $table->string('univ_scholarship_coverage')->after('univ_scholarship_desc');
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
