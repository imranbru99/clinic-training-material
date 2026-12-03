<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0339_crew', function (Blueprint $table) {
            $table->id();
            $table->string('skill_name');
            $table->date('review_on')->nullable();
            $table->text('crew_note')->nullable();
            $table->string('language_name');
            $table->string('shift_name');
            $table->unsignedInteger('hours_week')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0339_crew');
    }
};
