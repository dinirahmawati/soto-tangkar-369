<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class menuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Soto Daging Sapi',
                'category' => 'Makanan',
                'description' => 'Soto berkuah rempah dengan daging sapi.',
                'price' => 38000,
                'image' => 'images/menu-1.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Soto Tangkar Campur',
                'category' => 'Makanan',
                'description' => 'Soto tangkar dengan aneka isian pilihan.',
                'price' => 36000,
                'image' => 'images/menu-2.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Sate Kuah',
                'category' => 'Makanan',
                'description' => 'Sate dengan kuah santan.',
                'price' => 40000,
                'image' => 'images/menu-3.jpeg',
                'is_available' => true,
            ],
            [
                'name' => 'Mie Ayam',
                'category' => 'Makanan',
                'description' => 'Mie ayam dengan kuah kaldu gurih.',
                'price' => 25000,
                'image' => 'images/menu-4.jpeg',
                'is_available' => true,
            ],
            [
                'name' => 'Nasi Putih',
                'category' => 'Pelengkap',
                'description' => 'Nasi putih hangat sebagai pendamping soto.',
                'price' => 5000,
                'image' => 'images/menu-5.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Emping',
                'category' => 'Pelengkap',
                'description' => 'Emping renyah sebagai pelengkap hidangan.',
                'price' => 5000,
                'images' => 'images/menu-6.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Kerupuk',
                'category' => 'Pelengkap',
                'description' => 'Kerupuk renyah untuk teman makan.',
                'price' => 3000,
                'image' => 'images/menu-7.jpeg',
                'is_available' => true,
            ],
            [
                'name' => 'Es Teh Manis',
                'category' => 'Minuman',
                'description' => 'Teh manis dingin yang menyegarkan.',
                'price' => 5000,
                'image' => 'images/menu-8.jpeg',
                'is_available' => true,
            ],
            [
                'name' => 'Es Jeruk',
                'category' => 'Minuman',
                'description' => 'Minuman jeruk dingin yang menyegarkan.',
                'price' => 10000,
                'image' => 'images/menu-9.jpeg',
                'is_available' => true,
            ],
            [
                'name' => 'Air Mineral',
                'category' => 'Minuman',
                'description' => 'Air mineral dalam kemasan botol.',
                'price' => 5000,
                'image' => 'images/menu-10.jpg',
                'is_available' => true,
            ],
        ];

        foreach ($menus as $menu) {
            $menu['created_at'] = now();
            $menu['updated_at'] = now();

            DB::table('menus')->insert($menu);
        }
    }
}