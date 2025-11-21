<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::insert([
            // ----- Vòng cổ -----
            [
                'name' => 'Vòng cổ ngọc trai',
                'slug' => 'vong-co-ngoc-trai',
                'sku' => 'SKU001',
                'description' => 'Vòng cổ ngọc trai cao cấp, thiết kế sang trọng, phù hợp cho dạ tiệc.',
                'price' => 120.00,
                'stock_quantity' => 10,
                'image_url' => 'images/products/necklace1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Vòng cổ bạc ý 925',
                'slug' => 'vong-co-bac-y-925',
                'sku' => 'SKU002',
                'description' => 'Vòng cổ bạc ý 925 mạ bạch kim, tinh xảo, bền màu.',
                'price' => 95.00,
                'stock_quantity' => 15,
                'image_url' => 'images/products/necklace2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ----- Nhẫn -----
            [
                'name' => 'Nhẫn kim cương sang trọng',
                'slug' => 'nhan-kim-cuong',
                'sku' => 'SKU003',
                'description' => 'Nhẫn đính kim cương tự nhiên 18K, phong cách quý phái.',
                'price' => 450.00,
                'stock_quantity' => 5,
                'image_url' => 'images/products/ring1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Nhẫn vàng 24K trơn',
                'slug' => 'nhan-vang-24k-tron',
                'sku' => 'SKU004',
                'description' => 'Nhẫn vàng 24K trơn, biểu tượng của sự tinh tế và sang trọng.',
                'price' => 380.00,
                'stock_quantity' => 7,
                'image_url' => 'images/products/ring2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Nhẫn bạc nữ đính đá zircon',
                'slug' => 'nhan-bac-dinh-da',
                'sku' => 'SKU005',
                'description' => 'Nhẫn bạc cao cấp, điểm xuyết đá zircon sáng lấp lánh.',
                'price' => 60.00,
                'stock_quantity' => 20,
                'image_url' => 'images/products/ring3.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ----- Bông tai -----
            [
                'name' => 'Bông tai vàng trắng',
                'slug' => 'bong-tai-vang-trang',
                'sku' => 'SKU006',
                'description' => 'Bông tai vàng trắng tinh tế, tôn lên vẻ đẹp nữ tính.',
                'price' => 250.00,
                'stock_quantity' => 12,
                'image_url' => 'images/products/earring1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bông tai ngọc trai tròn',
                'slug' => 'bong-tai-ngoc-trai',
                'sku' => 'SKU007',
                'description' => 'Bông tai ngọc trai tự nhiên, phong cách cổ điển thanh lịch.',
                'price' => 180.00,
                'stock_quantity' => 8,
                'image_url' => 'images/products/earring2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khuyên tai bạc xoắn',
                'slug' => 'khuyen-tai-bac-xoan',
                'sku' => 'SKU008',
                'description' => 'Khuyên tai bạc ý xoắn cách điệu, phù hợp phong cách hiện đại.',
                'price' => 85.00,
                'stock_quantity' => 25,
                'image_url' => 'images/products/earring3.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ----- Vòng tay -----
            [
                'name' => 'Vòng tay vàng 18K',
                'slug' => 'vong-tay-vang-18k',
                'sku' => 'SKU009',
                'description' => 'Vòng tay vàng 18K kiểu dáng đơn giản, thanh lịch.',
                'price' => 320.00,
                'stock_quantity' => 6,
                'image_url' => 'images/products/bracelet1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Vòng tay đá phong thủy',
                'slug' => 'vong-tay-da-phong-thuy',
                'sku' => 'SKU010',
                'description' => 'Vòng tay đá phong thủy tự nhiên, mang lại may mắn và tài lộc.',
                'price' => 110.00,
                'stock_quantity' => 18,
                'image_url' => 'images/products/bracelet2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Vòng tay bạc đính đá CZ',
                'slug' => 'vong-tay-bac-dinh-da-cz',
                'sku' => 'SKU011',
                'description' => 'Vòng tay bạc nữ đính đá CZ lấp lánh, thiết kế tinh tế.',
                'price' => 135.00,
                'stock_quantity' => 9,
                'image_url' => 'images/products/bracelet3.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Charm bracelet bạc Italy',
                'slug' => 'vong-tay-charm-bac-italy',
                'sku' => 'SKU012',
                'description' => 'Vòng tay charm bạc Italy, tùy chọn charm theo cá tính.',
                'price' => 160.00,
                'stock_quantity' => 10,
                'image_url' => 'images/products/bracelet4.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
