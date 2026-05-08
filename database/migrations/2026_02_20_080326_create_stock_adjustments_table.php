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
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Responsable
            $table->date('date');
            $table->text('note')->nullable();
            // Adjustment could be 'adjustment' or we can infer from details? Let's add details table?
            // User request implies simple history. Let's keep it simple for now or adding details table later.
            // Screenshot shows "Fecha", "Sucursal", "Responsable".
            // Since we need to store WHICH products were adjusted, we probably need a JSON column or a separate table.
            // Given the complexity of "Purchase" vs "Adjustment", let's use a separate table for details or JSON.
            // For simplicity and speed, let's use a JSON column for details if SQLite supports it well, or a TEXT column.
            // OR create a separate table `stock_adjustment_details`.
            // Let's create a separate table `stock_movement_details` or just `stock_adjustment_details`.
            // Wait, I can't easily create another model/migration in this step without running another command.
            // I'll add a `details` JSON column to keep it contained in one table for now, or use a separate migration if needed.
            // Actually, for "Ajuste de Stock", it's usually one or more products.
            // Let's use a JSON column `products` for now: [{product_id, quantity, type}].
            $table->json('details')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};
