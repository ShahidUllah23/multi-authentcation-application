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
            $table->unsignedBigInteger('user_id'); // customer who placed the order
            $table->string('status')->default('pending'); // e.g. pending, shipped, delivered
            $table->decimal('grand_total', 10, 2)->default(0);
            $table->string('payment_method')->nullable(); // e.g. COD, bank transfer, etc.
            $table->string('payment_status')->default('unpaid'); // e.g. paid, unpaid
            $table->text('shipping_address')->nullable();
            $table->timestamps();

            // Foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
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
