<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ProductCategory;
use App\Models\AddProduct;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'System Administrator',
                'contact_number' => '9876543210',
                'password' => 'admin',
                'aadhar_number' => '123456789012',
                'pan_card' => 'ABCDE1234F',
                'address' => 'Jankipuram, Lucknow, UP',
                'status' => 'APPROVED',
                'role' => 'ADMIN',
                'reg_date' => Carbon::now(),
            ]
        );

        // 2. Demo Farmer User
        $farmer = User::firstOrCreate(
            ['email' => 'farmer@gmail.com'],
            [
                'name' => 'Ramesh Kumar (Farmer)',
                'contact_number' => '9876543211',
                'password' => 'farmer',
                'aadhar_number' => '123456789013',
                'pan_card' => 'ABCDE1234G',
                'address' => 'Varanasi, Uttar Pradesh',
                'status' => 'APPROVED',
                'role' => 'FARMER',
                'reg_date' => Carbon::now(),
            ]
        );

        // 3. Demo Merchant User
        User::firstOrCreate(
            ['email' => 'merchant@gmail.com'],
            [
                'name' => 'Suresh Verma (Merchant)',
                'contact_number' => '9876543212',
                'password' => 'merchant',
                'aadhar_number' => '123456789014',
                'pan_card' => 'ABCDE1234H',
                'address' => 'Kanpur, Uttar Pradesh',
                'status' => 'APPROVED',
                'role' => 'MERCHANT',
                'reg_date' => Carbon::now(),
            ]
        );

        // 4. Product Categories
        $categories = ['Grains', 'Vegetables', 'Fruits', 'Pulses', 'Spices'];
        foreach ($categories as $cat) {
            ProductCategory::firstOrCreate(['category_name' => $cat]);
        }

        // 5. Initial Sample Products
        AddProduct::firstOrCreate(
            ['product_name' => 'Organic Basmati Rice'],
            [
                'price_per_unit' => 65.0,
                'quantity' => 500,
                'farmer_id' => $farmer->id,
                'offer_price' => 5.0,
                'category' => 'Grains',
                'product_image' => 'Product_Image_17543657432931.png',
                'status' => 'AVAILABLE',
            ]
        );

        AddProduct::firstOrCreate(
            ['product_name' => 'Fresh Farm Tomatoes'],
            [
                'price_per_unit' => 30.0,
                'quantity' => 200,
                'farmer_id' => $farmer->id,
                'offer_price' => 2.0,
                'category' => 'Vegetables',
                'product_image' => 'Product_Image_1754459797028img1_.png',
                'status' => 'AVAILABLE',
            ]
        );
    }
}
