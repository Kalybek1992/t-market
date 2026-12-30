<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            [
                'name' => 'Электроника',
                'svg' => 'electronics.svg',
                'base_price' => 15000,
                'images' => ['/image/QuickAccessCategories/Gadgets.png', '/image/TestProductImg/product-test.png'],
                'subcategories' => [
                    'Смартфоны и гаджеты' => ['Смартфон', 'Планшет'],
                    'Аудио и видео' => ['Наушники', 'Умная колонка'],
                ],
            ],
            [
                'name' => 'Одежда',
                'svg' => 'cloth.svg',
                'base_price' => 2200,
                'images' => ['/image/QuickAccessCategories/ForMen.png', '/image/QuickAccessCategories/ForWomen.png'],
                'subcategories' => [
                    'Мужская одежда' => ['Футболка', 'Куртка'],
                    'Женская одежда' => ['Платье', 'Джинсы'],
                ],
            ],
            [
                'name' => 'Обувь',
                'svg' => 'shoes.svg',
                'base_price' => 3200,
                'images' => ['/image/QuickAccessCategories/ForMen.png', '/image/QuickAccessCategories/ForWomen.png'],
                'subcategories' => [
                    'Мужская обувь' => ['Кроссовки', 'Ботинки'],
                    'Женская обувь' => ['Туфли', 'Сапоги'],
                ],
            ],
            [
                'name' => 'Дом и сад',
                'svg' => 'home-and-garden.svg',
                'base_price' => 1200,
                'images' => ['/image/QuickAccessCategories/Present.png', '/image/TestProductImg/product-test.png'],
                'subcategories' => [
                    'Товары для дома' => ['Набор посуды', 'Плед'],
                    'Сад и огород' => ['Садовая лейка', 'Набор садовых инструментов'],
                ],
            ],
            [
                'name' => 'Красота и здоровье',
                'svg' => 'beauty-products.svg',
                'base_price' => 950,
                'images' => ['/image/QuickAccessCategories/ForWomen.png', '/image/TestProductImg/product-test.png'],
                'subcategories' => [
                    'Уход за кожей' => ['Крем для лица', 'Сыворотка для лица'],
                    'Парфюмерия' => ['Парфюмерная вода', 'Набор косметики'],
                ],
            ],
            [
                'name' => 'Детские товары',
                'svg' => 'childrens-goods.svg',
                'base_price' => 850,
                'images' => ['/image/QuickAccessCategories/ForChildren.png', '/image/TestProductImg/product-test.png'],
                'subcategories' => [
                    'Игрушки' => ['Конструктор', 'Мягкая игрушка'],
                    'Детская одежда' => ['Комбинезон', 'Пижама'],
                ],
            ],
            [
                'name' => 'Строительство и ремонт',
                'svg' => 'construction-and-repair.svg',
                'base_price' => 1800,
                'images' => ['/image/QuickAccessCategories/Construction.png', '/image/TestProductImg/product-test.png'],
                'subcategories' => [
                    'Инструменты' => ['Дрель', 'Набор отвёрток'],
                    'Отделочные материалы' => ['Обои', 'Керамическая плитка'],
                ],
            ],
            [
                'name' => 'Мебель',
                'svg' => 'furniture.svg',
                'base_price' => 7500,
                'images' => ['/image/QuickAccessCategories/Present.png', '/image/TestProductImg/product-test.png'],
                'subcategories' => [
                    'Мебель для дома' => ['Стул', 'Журнальный столик'],
                    'Мебель для спальни' => ['Кровать', 'Матрас'],
                ],
            ],
            [
                'name' => 'Бытовая техника',
                'svg' => 'household-appliances.svg',
                'base_price' => 6500,
                'images' => ['/image/QuickAccessCategories/Gadgets.png', '/image/TestProductImg/product-test.png'],
                'subcategories' => [
                    'Крупная техника' => ['Холодильник', 'Стиральная машина'],
                    'Мелкая техника' => ['Блендер', 'Электрочайник'],
                ],
            ],
            [
                'name' => 'Бытовая химия',
                'svg' => 'household-chemicals.svg',
                'base_price' => 450,
                'images' => ['/image/QuickAccessCategories/Present.png', '/image/TestProductImg/product-test.png'],
                'subcategories' => [
                    'Стирка и уборка' => ['Стиральный порошок', 'Средство для мытья полов'],
                    'Уход за вещами' => ['Кондиционер для белья', 'Пятновыводитель'],
                ],
            ],
            [
                'name' => 'Зоотовары',
                'svg' => 'pet-supplies.svg',
                'base_price' => 650,
                'images' => ['/image/QuickAccessCategories/Present.png', '/image/TestProductImg/product-test.png'],
                'subcategories' => [
                    'Корма для животных' => ['Корм для кошек', 'Корм для собак'],
                    'Аксессуары для животных' => ['Переноска для питомца', 'Игрушка для кошек'],
                ],
            ],
            [
                'name' => 'Спорт и отдых',
                'svg' => 'sports-and-recreation.svg',
                'base_price' => 1600,
                'images' => ['/image/QuickAccessCategories/ForCarEnthusiasts.png', '/image/TestProductImg/product-test.png'],
                'subcategories' => [
                    'Спортивный инвентарь' => ['Гантели', 'Коврик для йоги'],
                    'Активный отдых' => ['Палатка', 'Туристический рюкзак'],
                ],
            ],
            [
                'name' => 'Канцтовары',
                'svg' => 'stationery.svg',
                'base_price' => 300,
                'images' => ['/image/QuickAccessCategories/School.png', '/image/TestProductImg/product-test.png'],
                'subcategories' => [
                    'Бумага и письмо' => ['Блокнот', 'Набор ручек'],
                    'Школьные принадлежности' => ['Пенал', 'Школьный рюкзак'],
                ],
            ],
            [
                'name' => 'Товары для авто',
                'svg' => 'for-car-enthusiasts.svg',
                'base_price' => 1400,
                'images' => ['/image/QuickAccessCategories/ForCarEnthusiasts.png', '/image/TestProductImg/product-test.png'],
                'subcategories' => [
                    'Автоаксессуары' => ['Автомобильный держатель', 'Автомобильный компрессор'],
                    'Автохимия' => ['Моторное масло', 'Автошампунь'],
                ],
            ],
            [
                'name' => 'Оптовые товары',
                'svg' => 'wholesalers.svg',
                'base_price' => 550,
                'images' => ['/image/Shops/shop.png', '/image/TestProductImg/product-test.png'],
                'subcategories' => [
                    'Товары оптом' => ['Упаковочные пакеты', 'Пластиковая посуда'],
                    'Корпоративные поставки' => ['Набор канцелярии', 'Хозяйственный набор'],
                ],
            ],
        ];

        if (DB::table('product_categories')->count() === 0) {
            $categoryId = 1;
            $subcategoryId = 1;
            $typeId = 1;

            foreach ($catalog as $category) {
                DB::table('product_categories')->updateOrInsert(
                    ['id' => $categoryId],
                    [
                        'name' => $category['name'],
                        'name_ru' => $category['name'],
                        'slug' => Str::slug(pathinfo($category['svg'], PATHINFO_FILENAME)) ?: 'category-' . $categoryId,
                        'svg' => $category['svg'],
                        'status' => 1,
                    ]
                );

                foreach ($category['subcategories'] as $subcategoryName => $types) {
                    DB::table('subcategories')->updateOrInsert(
                        ['id' => $subcategoryId],
                        [
                            'category_id' => $categoryId,
                            'name' => $subcategoryName,
                            'slug' => Str::slug($subcategoryName) ?: 'subcategory-' . $subcategoryId,
                        ]
                    );

                    foreach ($types as $typeName) {
                        DB::table('product_types')->updateOrInsert(
                            ['id' => $typeId],
                            [
                                'subcategory_id' => $subcategoryId,
                                'name' => $typeName,
                                'slug' => Str::slug($typeName) ?: 'type-' . $typeId,
                            ]
                        );
                        $typeId++;
                    }

                    $subcategoryId++;
                }

                $categoryId++;
            }
        }

        if (DB::table('products')->count() > 0) {
            return;
        }

        $types = DB::table('product_types as pt')
            ->join('subcategories as s', 's.id', '=', 'pt.subcategory_id')
            ->join('product_categories as c', 'c.id', '=', 's.category_id')
            ->select([
                'pt.id as type_id',
                'pt.name as type_name',
                'pt.subcategory_id',
                's.category_id',
                'c.name as category_name',
            ])
            ->orderBy('pt.id')
            ->get()
            ->all();

        if (!$types) {
            return;
        }

        $catalogByCategoryId = [];
        foreach ($catalog as $index => $category) {
            $catalogByCategoryId[$index + 1] = $category;
        }

        $brands = [
            'Nova', 'Apex', 'Orbit', 'Vesta', 'Lira', 'Zenit', 'Atlas', 'Favorit',
            'Vega', 'Status', 'Prime', 'EcoLine', 'HomeStar', 'KidLand', 'ActivePro',
            'AutoDrive', 'OfficeMix', 'Optima', 'Sfera', 'Ultra',
        ];
        $colors = ['Чёрный', 'Белый', 'Серый', 'Синий', 'Зелёный', 'Бежевый', 'Красный'];
        $series = ['Classic', 'Pro', 'Plus', 'Lite', 'Max', '2.0'];
        $descriptionTemplates = [
            ' сочетает современный дизайн, качественные материалы и надёжность в ежедневном использовании. Товар проходит проверку качества и подходит для дома, работы и отдыха.',
            ' — практичное решение для повседневных задач. Аккуратная сборка, долгий срок службы и удобство эксплуатации делают его отличным выбором для всей семьи.',
            ' отличается продуманной эргономикой и универсальностью. Изделие легко использовать каждый день, а стильный внешний вид гармонично вписывается в любой интерьер.',
            ' создан для тех, кто ценит комфорт и качество. Прочные материалы обеспечивают долговечность, а современное исполнение — удобство в работе и уходе.',
            ' — надёжный товар от проверенного бренда. Хорошо сочетает цену и качество, подходит для личного использования и станет приятным подарком близким.',
        ];

        $shopIds = DB::table('user_shop')->orderBy('id')->pluck('id')->all();
        if (!$shopIds) {
            $shopIds = [1];
        }

        $productImages = [];
        $productRatings = [];
        $productAttributes = [];
        $productDeliveries = [];
        $productIds = [];
        $now = time();

        for ($i = 1; $i <= 100; $i++) {
            $type = $types[($i - 1) % count($types)];
            $category = $catalogByCategoryId[$type->category_id] ?? $catalog[0];

            $brand = $brands[($i - 1) % count($brands)];
            $color = $colors[($i - 1) % count($colors)];
            $seriesName = $series[($i - 1) % count($series)];

            $name = "{$brand} {$type->type_name} {$seriesName} " . (100 + $i);
            $description = "{$brand} {$type->type_name} из категории «{$type->category_name}»"
                . $descriptionTemplates[($i - 1) % count($descriptionTemplates)]
                . " Модель {$seriesName} " . (100 + $i) . '.';

            $basePrice = $category['base_price'];
            $price = $basePrice + (($i * 137) % 15) * max(10, (int) round($basePrice / 10));
            $price = (int) (round($price / 10) * 10);

            $productId = DB::table('products')->insertGetId([
                'name' => $name,
                'slug' => Str::slug($name) ?: 'product-' . $i,
                'description' => $description,
                'price' => $price,
                'quantity' => 5 + (($i * 7) % 96),
                'shop_id' => $shopIds[($i - 1) % count($shopIds)],
                'type_id' => $type->category_id,
                'subcategories' => $type->subcategory_id,
                'types' => $type->type_id,
                'sort_order' => $i,
                'created_at' => $now - ($i * 3600),
            ]);

            $productIds[] = $productId;
            $productDeliveries[] = [
                'product_id' => $productId,
                'min_days' => 2,
                'max_days' => 7,
            ];

            $productImage = '/image/products/product-' . $productId . '.jpg';
            if (!file_exists(public_path(ltrim($productImage, '/')))) {
                $productImage = $category['images'][0];
            }

            $galleryImages = [];
            for ($galleryIndex = 1; $galleryIndex <= 100; $galleryIndex++) {
                $candidate = '/image/products/product-' . $galleryIndex . '.jpg';
                if (file_exists(public_path(ltrim($candidate, '/')))) {
                    $galleryImages[] = $candidate;
                }
            }
            $extraImages = array_values(array_diff($galleryImages, [$productImage]));
            shuffle($extraImages);
            $targetImageCount = random_int(2, 4);
            $images = array_merge(
                [$productImage],
                array_slice($extraImages, 0, max(0, $targetImageCount - 1))
            );
            $images = array_values(array_unique($images));

            $productImages[] = [
                'product_id' => $productId,
                'image_urls' => json_encode($images, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ];

            $productRatings[] = [
                'product_id' => $productId,
                'rating' => round(3.5 + (($i * 7) % 16) / 10, 1),
            ];

            $attributes = [
                'Бренд' => $brand,
                'Цвет' => $color,
                'Гарантия' => '12 месяцев',
                'Страна производства' => 'Кыргызстан',
            ];

            if (in_array($type->category_id, [2, 3], true)) {
                $attributes['Размер'] = ['S', 'M', 'L', 'XL'];
                $attributes['Материал'] = $type->category_id === 3 ? 'Натуральная кожа' : 'Хлопок';
            } elseif ($type->category_id === 1) {
                $attributes['Память'] = ['64 ГБ', '128 ГБ', '256 ГБ'];
                $attributes['Цвет корпуса'] = $color;
            } elseif ($type->category_id === 8) {
                $attributes['Материал'] = 'ЛДСП и металл';
                $attributes['Комплектация'] = 'Сборка требуется';
            } elseif ($type->category_id === 9) {
                $attributes['Мощность'] = '2200 Вт';
                $attributes['Класс энергопотребления'] = 'A++';
            } elseif ($type->category_id === 13) {
                $attributes['Количество в упаковке'] = '10 шт.';
                $attributes['Формат'] = 'A5';
            }

            $productAttributes[] = [
                'product_id' => $productId,
                'attributes' => json_encode($attributes, JSON_UNESCAPED_UNICODE),
            ];
        }

        foreach (array_chunk($productImages, 50) as $chunk) {
            DB::table('product_images')->insert($chunk);
        }
        foreach (array_chunk($productRatings, 50) as $chunk) {
            DB::table('product_ratings')->insert($chunk);
        }
        foreach (array_chunk($productAttributes, 50) as $chunk) {
            DB::table('product_attributes')->insert($chunk);
        }
        foreach (array_chunk($productDeliveries, 50) as $chunk) {
            DB::table('product_delivery_periods')->insertOrIgnore($chunk);
        }

        if (DB::table('orders')->count() === 0 && count($productIds) >= 3) {
            $firstUserId = DB::table('buyer_users')->orderBy('id')->value('id');
            $delivery = DB::table('districts')
                ->where('id', DB::table('buyer_users')->where('id', $firstUserId)->value('district_id'))
                ->value('prise_delivery') ?? 200;

            if ($firstUserId) {
                $sampleOrders = [];
                foreach (array_slice($productIds, 0, 3) as $index => $productId) {
                    $product = DB::table('products')->where('id', $productId)->first();
                    $quantity = $index + 1;
                    $sampleOrders[] = [
                        'user_id' => $firstUserId,
                        'product_id' => $productId,
                        'quantity' => $quantity,
                        'status' => $index % 2,
                        'delivery_fee' => $delivery,
                        'total_amount' => $product->price * $quantity,
                        'product_attributes' => json_encode(['Цвет' => 'Чёрный'], JSON_UNESCAPED_UNICODE),
                        'created_at' => $now - (($index + 1) * 86400),
                    ];
                }
                DB::table('orders')->insert($sampleOrders);
            }
        }
    }
}
