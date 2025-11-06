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
            
            // Use this for SQLite compatibility
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->string('address');
            $table->string('basket_size'); // Small, Medium, Large
            $table->json('items')->nullable(); // Bedding, Suits, Curtains etc
            $table->enum('status', [
                'Pickup Scheduled',
                'Collected',
                'In Laundry',
                'Out for Delivery',
                'Delivered'
            ])->default('Pickup Scheduled');
            $table->decimal('total_price', 10, 2)->nullable();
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
