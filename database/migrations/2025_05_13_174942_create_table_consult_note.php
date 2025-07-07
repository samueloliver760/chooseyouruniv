<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableConsultNote extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_consult_note', function (Blueprint $table) {
            $table->string('note_id', 6)->primary();
            $table->string('schedule_id', 6);
            $table->string('student_id', 10);
            $table->string('note_topic', 256);
            $table->text('note_description');
            $table->string('note_summary', 256);
            $table->timestamps();

            $table->foreign('schedule_id')->references('schedule_id')->on('table_consult_schedule')->onDelete('cascade');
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
        Schema::dropIfExists('table_consult_note');
    }
}
