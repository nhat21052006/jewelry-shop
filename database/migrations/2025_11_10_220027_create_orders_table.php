<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Thông tin khách hàng
            $table->string('customer_name', 255);
            $table->string('customer_email', 255);
            $table->string('customer_phone', 20);
            $table->string('shipping_address', 500);
            
            $table->decimal('total_amount', 10, 2); // Tổng tiền đơn hàng
            $table->string('status')->default('pending'); // Trạng thái (pending, processing, completed, cancelled)
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};