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
        Schema::table('products', function (Blueprint $table) {
            $table->string('purchase_unit')->default('Unidad/es')->after('image');      // Unidad de Compra
            $table->decimal('pack_quantity', 10, 2)->default(1)->after('purchase_unit'); // Cantidad por pack
            $table->decimal('profit_margin', 10, 3)->default(0)->after('pack_quantity'); // % Ganancia
            $table->decimal('price_without_tax', 10, 2)->default(0)->after('profit_margin'); // Precio sin IVA
            $table->string('tax_rate')->default('0%')->after('price_without_tax');       // IVA
            $table->decimal('final_price', 10, 2)->default(0)->after('tax_rate');        // Precio final
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['purchase_unit','pack_quantity','profit_margin','price_without_tax','tax_rate','final_price']);
        });
    }
};
