<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_blocks', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->string('subject');
            $table->unsignedInteger('minutes')->default(0);
            $table->string('chapter');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_blocks');
    }
};
