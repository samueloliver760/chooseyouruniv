<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChangeColumnInTableConsultSchedule extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE table_consult_schedule 
            MODIFY COLUMN schedule_status ENUM('Batal oleh Siswa', 'Batal oleh Guru', 'Selesai', 'Aktif', 'Menunggu') 
            NOT NULL DEFAULT 'Menunggu'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('table_consult_schedule', function (Blueprint $table) {
            //
        });
    }
}
