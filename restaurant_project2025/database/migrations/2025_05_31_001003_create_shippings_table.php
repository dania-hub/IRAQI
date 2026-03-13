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
       Schema::create('shippings', function (Blueprint $table) {
    $table->id();
    $table->date('shipping_date')->nullable();
    $table->date('delivery_date')->nullable();
    $table->string('country', 45);
    $table->string('city', 45);
    $table->string('address')->nullable();
    $table->string('state', 45)->nullable();
    $table->string('postal', 45)->nullable();
    $table->string('tracking_number', 45)->nullable();
    $table->timestamps();
    $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shippings');
    }
};
