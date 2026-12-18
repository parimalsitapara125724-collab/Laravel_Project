<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('camps', function (Blueprint $table) {
            $table->id();
            $table->string('camp_name', 150);
            $table->string('location', 255);
            $table->date('camp_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('organizer_name', 100);
            $table->string('contact_number', 15);
            $table->text('description')->nullable();
            $table->enum('status', ['Upcoming', 'Completed', 'Cancelled'])->default('Upcoming');
            $table->timestamps();

            $table->index('camp_date');
            $table->index('status');
            $table->index('camp_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('camps');
    }
};
