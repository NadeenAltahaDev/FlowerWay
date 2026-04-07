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
       Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->string('order_number')->unique();

    $table->string('customer_name');
    $table->string('customer_phone');
    $table->string('address_line');
    $table->string('city');
    $table->string('postal_code', 10);

    $table->decimal('subtotal', 10, 2);
    $table->decimal('delivery_fee', 10, 2)->default(0);
    $table->decimal('total', 10, 2);

    $table->string('payment_method'); // simulated_card | cod_sim
    $table->string('payment_status')->default('simulated_unpaid');

    $table->string('status')->default('pending'); // pending|confirmed|delivered|cancelled
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
