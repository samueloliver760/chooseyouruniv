<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInTableUnivScholarship090625 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_univ_scholarship', function (Blueprint $table) {
            $table->string('info_link')->after('univ_scholarship_coverage');
            $table->string('univ_scholarship_coverage')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('table_univ_scholarship', function (Blueprint $table) {
            //
        });
    }
}
