<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnInTableUniversity030625 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_university', function (Blueprint $table) {
            $table->enum('university_type', ['PTN', 'PTS'])->after('university_accreditation');
            $table->string('university_ppdikti_code', 6)->after('unviersity_logo')->nullable();
            $table->integer('university_major_number')->after('university_accreditation');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('table_university030625', function (Blueprint $table) {
            //
        });
    }
}
