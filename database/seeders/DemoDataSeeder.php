<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\QuantityType;
use App\Models\Shop;
use App\Models\ShopProduct;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            QuantityTypeSeeder::class,
            CategorySeeder::class,
        ]);

        $quantityTypes = QuantityType::pluck('id', 'quantity_type_name');

        $shops = [
            [
                'shop_name' => 'Apoorva Super Mart',
                'owner_name' => 'Apoorva',
                'mobile_number' => '9876543210',
                'whatsapp_number' => '9876543210',
                'address' => 'Theni',
                'catalog_mode' => 'selected',
                'default_quantity_type_id' => null,
            ],
            [
                'shop_name' => 'Sri Lakshmi Stores',
                'owner_name' => 'Lakshmi',
                'mobile_number' => '9876543211',
                'whatsapp_number' => '9876543211',
                'address' => 'Theni',
                'catalog_mode' => 'all',
                'default_quantity_type_id' => $quantityTypes['Piece'],
            ],
            [
                'shop_name' => 'Vetri Provision Store',
                'owner_name' => 'Vetri',
                'mobile_number' => '9876543212',
                'whatsapp_number' => '9876543212',
                'address' => 'Theni',
                'catalog_mode' => 'selected',
                'default_quantity_type_id' => null,
            ],
        ];

        foreach ($shops as $shop) {
            Shop::updateOrCreate(
                ['shop_name' => $shop['shop_name']],
                $shop + ['is_active' => true],
            );
        }

        $categories = Category::pluck('id', 'category_name');

        $products = [
            ['product_name' => '100 Salt', 'category_name' => 'Grocery', 'sku' => 'SALT-100'],
            ['product_name' => '175 Ciba', 'category_name' => 'Grocery', 'sku' => 'CIBA-175'],
            ['product_name' => '2 Rupa Pink', 'category_name' => 'Household', 'sku' => 'RUPA-PINK'],
            ['product_name' => '2 Rupa Blue', 'category_name' => 'Household', 'sku' => 'RUPA-BLUE'],
            ['product_name' => 'Kajal Pencil', 'category_name' => 'Stationery', 'sku' => 'KAJAL-01'],
            ['product_name' => '200 Baby Powder', 'category_name' => 'Baby Care', 'sku' => 'BABY-200'],
            ['product_name' => 'Sugar 1kg', 'category_name' => 'Grocery', 'sku' => 'SUGAR-1'],
            ['product_name' => 'Tea Powder 250g', 'category_name' => 'Snacks & Beverages', 'sku' => 'TEA-250'],
            ['product_name' => 'Washing Powder 1kg', 'category_name' => 'Household', 'sku' => 'WASH-1'],
            ['product_name' => 'Shampoo 180ml', 'category_name' => 'Personal Care', 'sku' => 'SHAMPOO-180'],
            ['product_name' => 'Marie Biscuits', 'category_name' => 'Snacks & Beverages', 'sku' => 'BISCUIT-MARIE'],
            ['product_name' => 'Notebook 200p', 'category_name' => 'Stationery', 'sku' => 'NOTE-200'],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['product_name' => $product['product_name']],
                [
                    'category_id' => $categories[$product['category_name']],
                    'sku' => $product['sku'],
                    'is_active' => true,
                ],
            );
        }

        $shopsByName = Shop::pluck('id', 'shop_name');
        $productsByName = Product::pluck('id', 'product_name');

        $catalog = [
            'Apoorva Super Mart' => [
                ['product' => '100 Salt', 'quantity_type' => 'Piece', 'price' => 25.00],
                ['product' => '175 Ciba', 'quantity_type' => 'Piece', 'price' => 30.00],
                ['product' => '2 Rupa Pink', 'quantity_type' => 'Roll', 'price' => 120.00],
                ['product' => '2 Rupa Blue', 'quantity_type' => 'Roll', 'price' => 120.00],
                ['product' => 'Kajal Pencil', 'quantity_type' => 'Box', 'price' => 60.00],
                ['product' => '200 Baby Powder', 'quantity_type' => 'Box', 'price' => 95.00],
                ['product' => 'Sugar 1kg', 'quantity_type' => 'Pack', 'price' => 55.00],
                ['product' => 'Tea Powder 250g', 'quantity_type' => 'Pack', 'price' => 80.00],
                ['product' => 'Washing Powder 1kg', 'quantity_type' => 'Pack', 'price' => 110.00],
                ['product' => 'Shampoo 180ml', 'quantity_type' => 'Piece', 'price' => 145.00],
                ['product' => 'Marie Biscuits', 'quantity_type' => 'Box', 'price' => 40.00],
                ['product' => 'Notebook 200p', 'quantity_type' => 'Piece', 'price' => 35.00],
            ],
            'Sri Lakshmi Stores' => [
                ['product' => '100 Salt', 'quantity_type' => 'Piece', 'price' => 25.00],
                ['product' => 'Sugar 1kg', 'quantity_type' => 'Pack', 'price' => 55.00],
                ['product' => 'Tea Powder 250g', 'quantity_type' => 'Pack', 'price' => 80.00],
                ['product' => 'Marie Biscuits', 'quantity_type' => 'Box', 'price' => 40.00],
                ['product' => 'Kajal Pencil', 'quantity_type' => 'Box', 'price' => 60.00],
                ['product' => 'Notebook 200p', 'quantity_type' => 'Piece', 'price' => 35.00],
                ['product' => 'Shampoo 180ml', 'quantity_type' => 'Piece', 'price' => 145.00],
                ['product' => 'Washing Powder 1kg', 'quantity_type' => 'Pack', 'price' => 110.00],
            ],
            'Vetri Provision Store' => [
                ['product' => '100 Salt', 'quantity_type' => 'Piece', 'price' => 25.00],
                ['product' => '175 Ciba', 'quantity_type' => 'Piece', 'price' => 30.00],
                ['product' => '2 Rupa Pink', 'quantity_type' => 'Roll', 'price' => 120.00],
                ['product' => '2 Rupa Blue', 'quantity_type' => 'Roll', 'price' => 120.00],
                ['product' => 'Marie Biscuits', 'quantity_type' => 'Box', 'price' => 40.00],
                ['product' => 'Sugar 1kg', 'quantity_type' => 'Pack', 'price' => 55.00],
            ],
        ];

        foreach ($catalog as $shopName => $items) {
            foreach ($items as $item) {
                ShopProduct::updateOrCreate(
                    [
                        'shop_id' => $shopsByName[$shopName],
                        'product_id' => $productsByName[$item['product']],
                    ],
                    [
                        'quantity_type_id' => $quantityTypes[$item['quantity_type']],
                        'price' => $item['price'],
                        'is_available' => true,
                    ],
                );
            }
        }
    }
}
