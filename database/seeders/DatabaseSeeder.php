<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Города
        $surgutId = DB::table('cities')->insertGetId([
            'name' => 'Сургут',
        ]);

        $spbId = DB::table('cities')->insertGetId([
            'name' => 'Санкт-Петербург',
        ]);

        $ekaterinburgId = DB::table('cities')->insertGetId([
            'name' => 'Екатеринбург',
        ]);


        // Основные категории
        $clothesId = DB::table('categories')->insertGetId([
            'name' => 'Одежда',
            'description' => 'Мужская и женская одежда',
            'parent_id' => null,
        ]);

        $accessoriesId = DB::table('categories')->insertGetId([
            'name' => 'Аксессуары',
            'description' => 'Аксессуары и дополнения к образу',
            'parent_id' => null,
        ]);


        // Дочерние категории одежды
        $shoesId = DB::table('categories')->insertGetId([
            'name' => 'Обувь',
            'description' => 'Мужская и женская обувь',
            'parent_id' => $clothesId,
        ]);

        $outerwearId = DB::table('categories')->insertGetId([
            'name' => 'Верхняя одежда',
            'description' => 'Куртки, пальто и другая верхняя одежда',
            'parent_id' => $clothesId,
        ]);

        $tshirtsId = DB::table('categories')->insertGetId([
            'name' => 'Футболки',
            'description' => 'Футболки и майки',
            'parent_id' => $clothesId,
        ]);


        // Дочерние категории аксессуаров
        $bagsId = DB::table('categories')->insertGetId([
            'name' => 'Сумки',
            'description' => 'Сумки, рюкзаки и другие аксессуары',
            'parent_id' => $accessoriesId,
        ]);


        // Пользователи
        $user1Id = DB::table('users')->insertGetId([
            'name' => 'Иван',
            'email' => 'ivan@example.com',
            'phone' => '+79990000001',
            'city_id' => $surgutId,
            'rating' => 5,
            'password_hash' => Hash::make('password'),
            'created_at' => now(),
        ]);

        $user2Id = DB::table('users')->insertGetId([
            'name' => 'Анна',
            'email' => 'anna@example.com',
            'phone' => '+79990000002',
            'city_id' => $spbId,
            'rating' => 4,
            'password_hash' => Hash::make('password'),
            'created_at' => now(),
        ]);


        // Объявления
        $listing1Id = DB::table('listings')->insertGetId([
            'user_id' => $user1Id,
            'category_id' => $shoesId,
            'city_id' => $surgutId,
            'title' => 'Кроссовки Nike',
            'offer_type' => 'sell',
            'description' => 'Кроссовки в хорошем состоянии',
            'price' => 6500,
            'gender' => 'male',
            'size' => '42',
            'condition' => 'used',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $listing2Id = DB::table('listings')->insertGetId([
            'user_id' => $user2Id,
            'category_id' => $outerwearId,
            'city_id' => $spbId,
            'title' => 'Куртка Adidas',
            'offer_type' => 'sell',
            'description' => 'Демисезонная куртка в отличном состоянии',
            'price' => 8000,
            'gender' => 'female',
            'size' => 'M',
            'condition' => 'used',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $listing3Id = DB::table('listings')->insertGetId([
            'user_id' => $user1Id,
            'category_id' => $tshirtsId,
            'city_id' => $ekaterinburgId,
            'title' => 'Футболка Uniqlo',
            'offer_type' => 'free',
            'description' => 'Отдам футболку бесплатно',
            'price' => 0,
            'gender' => 'male',
            'size' => 'L',
            'condition' => 'used',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $listing4Id = DB::table('listings')->insertGetId([
            'user_id' => $user2Id,
            'category_id' => $bagsId,
            'city_id' => $surgutId,
            'title' => 'Черная сумка',
            'offer_type' => 'sell',
            'description' => 'Небольшая повседневная сумка',
            'price' => 2500,
            'gender' => 'unisex',
            'size' => '-',
            'condition' => 'used',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        // Дополнительные объявления для демонстрации пагинации
        for ($i = 1; $i <= 6; $i++) {
            DB::table('listings')->insert([
                'user_id' => $user1Id,
                'category_id' => $tshirtsId,
                'city_id' => $surgutId,
                'title' => "Тестовое объявление $i",
                'offer_type' => 'sell',
                'description' => "Тестовое описание объявления $i",
                'price' => 1000 + ($i * 100),
                'gender' => 'male',
                'size' => 'M',
                'condition' => 'used',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        for ($i = 1; $i <= 6; $i++) {
            $number = 6 + $i;

            DB::table('listings')->insert([
                'user_id' => $user2Id,
                'category_id' => $tshirtsId,
                'city_id' => $surgutId,
                'title' => "Тестовое объявление $number",
                'offer_type' => 'sell',
                'description' => "Тестовое описание объявления $number",
                'price' => 600 + ($i * 250),
                'gender' => 'female',
                'size' => 'M',
                'condition' => 'used',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }


        // Фотографии объявлений
        DB::table('listing_photos')->insert([
            [
                'listing_id' => $listing1Id,
                'file_path' => 'images/nike1.jpg',
                'is_main' => true,
                'sort_order' => 1,
            ],
            [
                'listing_id' => $listing1Id,
                'file_path' => 'images/nike2.jpg',
                'is_main' => false,
                'sort_order' => 2,
            ],
            [
                'listing_id' => $listing2Id,
                'file_path' => 'images/adidas-jacket.jpg',
                'is_main' => true,
                'sort_order' => 1,
            ],
            [
                'listing_id' => $listing3Id,
                'file_path' => 'images/uniqlo-shirt.jpg',
                'is_main' => true,
                'sort_order' => 1,
            ],
            [
                'listing_id' => $listing4Id,
                'file_path' => 'images/bag.jpg',
                'is_main' => true,
                'sort_order' => 1,
            ],
        ]);


        // Избранное
        DB::table('favorites')->insert([
            [
                'user_id' => $user1Id,
                'listing_id' => $listing2Id,
                'created_at' => now(),
            ],
            [
                'user_id' => $user1Id,
                'listing_id' => $listing4Id,
                'created_at' => now(),
            ],
            [
                'user_id' => $user2Id,
                'listing_id' => $listing1Id,
                'created_at' => now(),
            ],
            [
                'user_id' => $user2Id,
                'listing_id' => $listing3Id,
                'created_at' => now(),
            ],
        ]);
    }
}