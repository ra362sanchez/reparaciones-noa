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
        Schema::create('cheques', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['emitido', 'recibido'])->default('emitido');
            $table->string('number');
            $table->string('account')->nullable();
            $table->string('concept')->nullable();
            $table->date('issue_date');
            $table->date('payment_date')->nullable();
            $table->enum('status', ['pendiente', 'cobrado', 'rechazado', 'anulado'])->default('pendiente');
            $table->decimal('amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cheques');
    }
};
