<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddCheckContraintTableUniversity extends Migration
{

    public function up()
    {
        Schema::table('table_university', function (Blueprint $table) {

            DB::statement('ALTER TABLE table_university ADD CONSTRAINT chk_reputation_rating CHECK (reputation_rating BETWEEN 0 AND 5);');
            DB::statement('ALTER TABLE table_university ADD CONSTRAINT chk_environment_rating CHECK (environment_rating BETWEEN 0 AND 5);');
            DB::statement('ALTER TABLE table_university ADD CONSTRAINT chk_facilities_rating CHECK (facilities_rating BETWEEN 0 AND 5);');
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
