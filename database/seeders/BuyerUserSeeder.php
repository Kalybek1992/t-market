<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuyerUserSeeder extends Seeder
{
    public function run(): void
    {
            $accounts = [
            [
                'name' => 'Азамат Осмонов',
                'phone' => '700000001',
                'password' => 'password123',
                'region_id' => 8,
                'district_id' => 42,
                'address' => 'г. Бишкек, ул. Чуй 100, кв. 12',
                // The official shop belongs to the dedicated seller demo account.
                'shop' => null,
            ],
            [
                'name' => 'Аида Садыкова',
                'phone' => '700000002',
                'password' => 'password123',
                'region_id' => 1,
                'district_id' => 1,
                'address' => 'г. Бишкек, мкр. Асанбай 5, кв. 44',
                'shop' => 'TechnoPlus',
            ],
            [
                'name' => 'Нурлан Абдыкадыров',
                'phone' => '700000003',
                'password' => 'password123',
                'region_id' => 4,
                'district_id' => 24,
                'address' => 'г. Каракол, ул. Токтогула 7',
                'shop' => 'Дом и Уют',
            ],
            [
                'name' => 'Жанара Токтогулова',
                'phone' => '555000004',
                'password' => 'password123',
                'region_id' => 2,
                'district_id' => 9,
                'address' => 'г. Ош, ул. Ленина 25',
                'shop' => null,
            ],
            [
                'name' => 'Мирбек Асанов',
                'phone' => '777000005',
                'password' => 'password123',
                'region_id' => 7,
                'district_id' => 38,
                'address' => 'г. Талас, ул. Бердике Баатыра 3',
                'shop' => null,
            ],
            [
                'name' => 'Эрлан Жумабеков',
                'phone' => '700000006',
                'password' => 'password123',
                'region_id' => 1,
                'district_id' => 1,
                'address' => 'г. Бишкек, пр. Манаса 40',
                'shop' => 'TechnoLine',
            ],
            [
                'name' => 'Гулмира Исакова',
                'phone' => '700000007',
                'password' => 'password123',
                'region_id' => 2,
                'district_id' => 9,
                'address' => 'г. Ош, ул. Курманжан Датка 120',
                'shop' => 'Nur Market',
            ],
            [
                'name' => 'Бакыт Орозов',
                'phone' => '700000008',
                'password' => 'password123',
                'region_id' => 1,
                'district_id' => 1,
                'address' => 'г. Бишкек, ул. Токтогула 125',
                'shop' => 'Азия Электро',
            ],
            [
                'name' => 'Айпери Ким',
                'phone' => '700000009',
                'password' => 'password123',
                'region_id' => 4,
                'district_id' => 24,
                'address' => 'г. Каракол, ул. Ленина 54',
                'shop' => 'KidsPark',
            ],
            [
                'name' => 'Алина Сыдыкова',
                'phone' => '700000010',
                'password' => 'password123',
                'region_id' => 2,
                'district_id' => 9,
                'address' => 'г. Ош, ул. Ленина 310',
                'shop' => 'BeautyBox',
            ],
            [
                'name' => 'Тимур Осмонов',
                'phone' => '700000011',
                'password' => 'password123',
                'region_id' => 1,
                'district_id' => 1,
                'address' => 'г. Бишкек, ул. Боконбаева 150',
                'shop' => 'АвтоМир',
            ],
            [
                'name' => 'Азамат Токтогулов',
                'phone' => '700000012',
                'password' => 'password123',
                'region_id' => 4,
                'district_id' => 24,
                'address' => 'г. Каракол, ул. Пржевальского 88',
                'shop' => 'ЗооЛэнд',
            ],
            [
                'name' => 'Нурбек Абдиев',
                'phone' => '700000013',
                'password' => 'password123',
                'region_id' => 8,
                'district_id' => 42,
                'address' => 'г. Бишкек, ул. Гоголя 20',
                'shop' => 'SportLine',
            ],
            [
                'name' => 'Чолпон Бекова',
                'phone' => '700000014',
                'password' => 'password123',
                'region_id' => 7,
                'district_id' => 38,
                'address' => 'г. Талас, ул. Чолпонбая 14',
                'shop' => 'Уютный Сад',
            ],
        ];

        foreach ($accounts as $account) {
            $user = DB::table('buyer_users')->where('phone', $account['phone'])->first();

            if (!$user) {
                $userId = DB::table('buyer_users')->insertGetId([
                    'name' => $account['name'],
                    'token' => bin2hex(random_bytes(16)),
                    'password' => $account['password'],
                    'region_id' => $account['region_id'],
                    'district_id' => $account['district_id'],
                    'address' => $account['address'],
                    'phone' => $account['phone'],
                    'created_at' => time(),
                ]);
            } else {
                $userId = $user->id;
                if (empty($user->name)) {
                    DB::table('buyer_users')->where('id', $userId)->update(['name' => $account['name']]);
                }
            }

            if ($account['shop']) {
                $exists = DB::table('user_shop')->where('user_id', $userId)->exists();
                if (!$exists) {
                    DB::table('user_shop')->insert([
                        'user_id' => $userId,
                        'shop_name' => $account['shop'],
                    ]);
                }
            }
        }
    }
}
