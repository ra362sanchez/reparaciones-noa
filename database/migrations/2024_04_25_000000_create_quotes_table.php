<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('quotes', function (Blueprint $header) {
            $header->id();
            $header->foreignId('client_id')->constrained()->onDelete('cascade');
            $header->foreignId('equipment_id')->nullable()->constrained('equipment')->onDelete('set null');
            $header->string('quote_number')->unique();
            $header->string('status')->default('draft'); // draft, sent, approved, rejected
            $header->json('sections');
            $header->decimal('subtotal', 15, 2)->default(0);
            $header->decimal('tax', 15, 2)->default(0);
            $header->decimal('total', 15, 2)->default(0);
            $header->integer('validity_days')->default(15);
            $header->integer('delivery_days')->default(1);
            $header->string('payment_method')->nullable();
            $header->text('notes')->nullable();
            $header->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quotes');
    }
};
