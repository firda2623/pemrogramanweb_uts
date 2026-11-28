<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nim');
            $table->string('position')->default('Anggota');
            $table->string('study_program')->default('S1 Teknik Informatika');
            $table->string('class_name')->default('Kelas A');
            $table->text('description');
            $table->text('about')->nullable();
            $table->text('tasks')->nullable();
            $table->string('hobby')->nullable();
            $table->string('motto')->nullable();
            $table->string('fun_fact')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
