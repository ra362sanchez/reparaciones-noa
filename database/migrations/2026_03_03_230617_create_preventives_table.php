<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preventives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->foreignId('equipment_id')->constrained('equipment')->onDelete('cascade');
            $table->text('job');
            $table->date('start_date');
            $table->boolean('fixed')->default(false);
            $table->unsignedTinyInteger('years')->default(0);
            $table->unsignedTinyInteger('months')->default(0);
            $table->unsignedTinyInteger('days')->default(0);
            $table->date('maintenance_date');
            $table->boolean('auto_schedule')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preventives');
    }
};
