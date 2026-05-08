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
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained();
            $table->foreignId('equipment_id')->constrained('equipment');
            $table->string('priority')->default('normal');
            $table->string('status')->default('entrada');
            $table->string('area')->nullable();
            $table->text('job')->nullable();
            $table->text('general_description')->nullable();
            $table->string('diagnostic')->default('No');
            $table->string('warranty')->default('No');
            $table->string('password')->nullable();
            $table->string('accessories')->nullable();
            $table->date('promised_date')->nullable();
            $table->decimal('budget', 12, 2)->default(0);
            $table->decimal('advance', 12, 2)->default(0);
            $table->string('task_template')->nullable();
            $table->string('responsible')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};
