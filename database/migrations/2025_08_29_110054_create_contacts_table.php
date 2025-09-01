<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
      Schema::create('contacts', function (Blueprint $table) {
    $table->id();
    $table->string('phone', 100)->nullable();
    $table->string('address', 200)->nullable();
    $table->string('city', 200)->nullable();
    $table->timestamps();

    //  working code 
    // $table->foreignId('student_id')
    //       ->unique()
    //       ->constrained('students')
    //       ->onDelete('cascade');

            $table->foreignId('student_id')
          ->references('id')
          ->on('students')
          ->onDelete('cascade');
});

    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
