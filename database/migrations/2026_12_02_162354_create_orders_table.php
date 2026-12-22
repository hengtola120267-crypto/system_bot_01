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
            $table->string('customer_name');
            $table->string('phone');
            $table->text('location_address')->nullable();
            $table->string('map_coordinates')->nullable();
            $table->string('payment_method'); // QR ឬ COD
            $table->integer('total_cups');
            $table->decimal('total_price', 10, 2);
            $table->json('items'); // រក្សាទុកបញ្ជីភេសជ្ជៈដែលបានកម្ម៉ង់
            $table->string('status')->default('Pending');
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
