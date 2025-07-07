<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableRecap extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_recap', function (Blueprint $table) {
            $table->string('recap_id', 6)->primary();
            $table->string('schedule_id',6)->nullable();
            $table->string('recap_topic', 50);
            $table->text('recap_desc');
            $table->string('recap_summary', 256);
            $table->enum('is_scheduled', ['0','1']);
            $table->timestamps();

            $table->foreign('schedule_id')->references('schedule_id')->on('table_consult_schedule')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_recap');
    }
}
