<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableMajor extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_major', function (Blueprint $table) {
            $table->string('major_id', 6)->primary();
            $table->string('major_name');
            $table->enum('major_group', ['Soshum', 'Saintek', 'Campuran']);
            $table->enum('major_field', ['Agama', 'Ekonomi', 'Humaniora', 'Kesehatan', 'MIPA', 'Pendidikan', 'Pertanian', 'Seni', 'Sosial', 'Teknik']);
            $table->enum('major_is_active', ['0', '1'])->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_major');
    }
}
