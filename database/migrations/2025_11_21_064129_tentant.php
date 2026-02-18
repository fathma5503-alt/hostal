<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
            Schema::create('tentants',function(Blueprint $table){
            $table->id();
            $table ->string('name');
            $table ->string('phone');
            $table ->string('proof');
            $table ->string('email')->unique();
            $table->foreignId('room_no')->constrained()->onDelete('cascade');
            $table->foreignId('rent')->constrained()->onDelete('cascade');
            $table ->string('status');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tentants');
    }
};
