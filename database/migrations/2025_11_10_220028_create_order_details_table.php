<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Bảng này lưu chi tiết từng sản phẩm trong một đơn hàng
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            // Khóa ngoại liên kết đến bảng 'orders'
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            // Khóa ngoại liên kết đến bảng 'products'
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null'); 
            
            $table->string('product_name', 255); // Lưu lại tên SP phòng trường hợp SP gốc bị xóa
            $table->integer('quantity'); // Số lượng
            $table->decimal('price', 10, 2); // Giá tại thời điểm mua
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};