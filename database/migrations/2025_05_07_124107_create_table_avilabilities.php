<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableAvilabilities extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_avilabilities', function (Blueprint $table) {
            $table->string('availability_id', 6)->primary();
            $table->string('teacher_id', 12);
            $table->date('available_date');
            $table->string('consult_place', 50);
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('availability_status', ['0', '1']);
            $table->timestamps();

            $table->foreign('teacher_id')->references('teacher_id')->on('table_teacher')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_avilabilities');
    }
}
