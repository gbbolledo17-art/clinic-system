<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('logbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->string('student_id_access')->nullable(); // Snapshot of ID at time of visit
            $table->string('program_work_status')->nullable();
            $table->string('year')->nullable();
            $table->text('address')->nullable();
            $table->string('sex')->nullable();
            $table->text('reason_of_visit');
            $table->dateTime('visit_datetime');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('logbooks');
    }
};