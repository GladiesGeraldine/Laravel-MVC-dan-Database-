<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsTable extends Migration
{
    public function up()
    {
        // Mendefinisikan tabel students menggunakan Blueprint [cite: 62]
        Schema::create('students', function (Blueprint $table) {
            $table->id(); // [cite: 63]
            $table->string('name'); // [cite: 64]
            $table->string('email')->unique(); // [cite: 65]
            $table->string('password'); // [cite: 66]
            $table->timestamps(); // [cite: 67]
        });
    }

    public function down()
    {
        Schema::dropIfExists('students'); // [cite: 72]
    }
}