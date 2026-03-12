<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_number');
            $table->string('type');
            $table->decimal('price',8,2);
            $table->integer('capacity');
            $table->string('status')->default('Available');
            $table->timestamps();

            //$table->engine = 'InnoDB';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
