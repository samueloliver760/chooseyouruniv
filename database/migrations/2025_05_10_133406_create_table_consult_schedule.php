<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableConsultSchedule extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_consult_schedule', function (Blueprint $table) {
            $table->string('schedule_id', 6);
            $table->string('availability_id',6);
            $table->string('student_id', 10);
            $table->enum('schedule_status', ['Selesai', 'Batal', 'Aktif', 'Menunggu'])->default('Menunggu');
            $table->timestamps();

            $table->primary(['schedule_id','student_id']);
            $table->foreign('availability_id')->references('availability_id')->on('table_avilabilities')->onDelete('cascade');
            $table->foreign('student_id')->references('student_id')->on('table_student')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_consult_schedule');
    }
}
