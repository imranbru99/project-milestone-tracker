<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_miles', function (Blueprint $table) {
            $table->id();
            $table->string('project');
            $table->string('milestone');
            $table->date('promised')->nullable();
            $table->boolean('landed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_miles');
    }
};
