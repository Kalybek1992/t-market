<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const CATEGORIES_KY = [
        1 => 'Электроника',
        2 => 'Кийим-кече',
        3 => 'Бут кийим',
        4 => 'Үй жана бакча',
        5 => 'Сулуулук жана ден соолук',
        6 => 'Балдар товарлары',
        7 => 'Курулуш жана оңдоо',
        8 => 'Эмерек',
        9 => 'Турмуш-тиричилик техникасы',
        10 => 'Турмуш-тиричилик химиясы',
        11 => 'Жаныбарлар товарлары',
        12 => 'Спорт жана эс алуу',
        13 => 'Канцелярия товарлары',
        14 => 'Автоунаа товарлары',
        15 => 'Дүң товарлар',
    ];

    private const SUBCATEGORIES_KY = [
        1 => 'Смартфондор жана гаджеттер',
        2 => 'Аудио жана видео',
        3 => 'Эркектер кийими',
        4 => 'Аялдар кийими',
        5 => 'Эркектер бут кийими',
        6 => 'Аялдар бут кийими',
        7 => 'Үй үчүн товарлар',
        8 => 'Бакча жана бак',
        9 => 'Терини багуу',
        10 => 'Парфюмерия',
        11 => 'Оюнчуктар',
        12 => 'Балдар кийими',
        13 => 'Аспаптар',
        14 => 'Бүтүрүү материалдары',
        15 => 'Үй эмеректери',
        16 => 'Уктоо бөлмөсүнүн эмеректери',
        17 => 'Чоң техника',
        18 => 'Кичине техника',
        19 => 'Жуу жана тазалоо',
        20 => 'Буюмдарды багуу',
        21 => 'Жаныбарларга тоют',
        22 => 'Жаныбарларга аксессуарлар',
        23 => 'Спорт инвентари',
        24 => 'Активдүү эс алуу',
        25 => 'Кагаз жана жазуу',
        26 => 'Мектепке керектүү буюмдар',
        27 => 'Автоаксессуарлар',
        28 => 'Автохимия',
        29 => 'Дүң товарлар',
        30 => 'Корпоративдик жеткирүүлөр',
        31 => 'Компьютерлер жана ноутбуктар',
        32 => 'ТВ жана проекторлор',
        33 => 'Оюн приставкалары',
        34 => 'Акылдуу үй',
        35 => 'Фото жана видео',
        36 => 'Сырткы кийим',
        37 => 'Спорт кийими',
        38 => 'Аксессуарлар',
        39 => 'Балдар бут кийими',
        40 => 'Спорт бут кийими',
        41 => 'Бут кийимди багуу',
        42 => 'Текстиль',
        43 => 'Декор',
        44 => 'Сактоо',
        45 => 'Бакча жана гриль',
        46 => 'Макияж',
        47 => 'Чачты багуу',
        48 => 'Сулуулук техникасы',
        49 => 'Өнүктүрүү жана чыгармачылык',
        50 => 'Ымыркайларга товарлар',
        51 => 'Спорт жана активдүү эс алуу',
        52 => 'Электрика',
        53 => 'Сантехника',
        54 => 'Бекиткичтер',
        55 => 'Лак-боёк материалдары',
        56 => 'Офис эмеректери',
        57 => 'Жумшак эмерек',
        58 => 'Ашкана эмеректери',
        59 => 'Климаттык техника',
        60 => 'Орнотулма техника',
        61 => 'Ашкана техникасы',
        62 => 'Тазалоочу каражаттар',
        63 => 'Жыт бергичтер жана жыпар жыттар',
        64 => 'Чарба буюмдары',
        65 => 'Багуу жана груминг',
        66 => 'Жаныбарларга оюнчуктар',
        67 => 'Кемирүүчүлөр жана канаттуулар үчүн товарлар',
        68 => 'Фитнес жана йога',
        69 => 'Велоспорт',
        70 => 'Кышкы спорт',
        71 => 'Офис буюмдары',
        72 => 'Чыгармачылык',
        73 => 'Окуу үчүн товарлар',
        74 => 'Шиналар жана дисктер',
        75 => 'Автоунаа аспаптары',
        76 => 'Автоунаа электроникасы',
        77 => 'Таңгак жана идиш',
        78 => 'Чарба товарлары дүң',
    ];

    private const SHOPS_KY = [
        1 => 'T-MARKET расмий дүкөнү: электроника, үй товарлары, кийим-кече, балдар товарлары, спорт, авто жана күнүмдүк сатып алуулар үчүн баары.',
        2 => 'Техника жана электроника дүкөнү: смартфондор, планшеттер, ноутбуктар, аудио, гаджеттер жана окуу-иш үчүн аксессуарлар.',
        3 => 'Үй жана жашоо үчүн товарлар: эмерек, текстиль, идиш-аяк, декор жана жагымдуу мейкиндик үчүн баары.',
        4 => 'Санарип жана тиричилик техникасы: компьютерлер, периферия, телевизорлор, акылдуу түзүлүштөр жана заманбап электроника.',
        5 => 'Бүт үй-бүлө үчүн күнүмдүк товарлар: кийим, үй товарлары, сулуулук, спорт жана күнүмдүк сатып алуулар.',
        6 => 'Электроника жана гаджеттер: смартфондор, акылдуу сааттар, аудиотехника, аксессуарлар жана заманбап жашоо үчүн түзүлүштөр.',
        7 => 'Балдар товарлары: оюнчуктар, конструкторлор, ымыркайлар үчүн товарлар, балдар текстили жана өнүгүү менен чыгармачылык үчүн баары.',
        8 => 'Сулуулук жана ден соолук: косметика, багуу каражаттары, парфюмерия жана күнүмдүк өзүңүзгө кам көрүү үчүн аксессуарлар.',
        9 => 'Автоунаа үчүн товарлар: автоаксессуарлар, аспаптар, автохимия жана унааңызга кам көрүү, ыңгайлуу сапарлар үчүн баары.',
        10 => 'Үй жаныбарлары үчүн зоотоварлар: тоют, аксессуарлар, оюнчуктар, багуу каражаттары жана жаныбарларга кам көрүү үчүн баары.',
        11 => 'Спорт жана активдүү эс алуу: тренажёрлор жана инвентарь, спорт кийими жана бут кийими, машыгуу жана саякат үчүн товарлар.',
        12 => 'Үй, бакча жана дача үчүн товарлар: өсүмдүктөр, кашпо, бакча аспаптары, декор жана сезондук товарлар.',
    ];

    public function up(): void
    {
        if (Schema::hasTable('product_categories') && !Schema::hasColumn('product_categories', 'name_ky')) {
            Schema::table('product_categories', function (Blueprint $table) {
                $table->string('name_ky')->nullable()->after('name_ru');
            });
        }
        if (Schema::hasTable('subcategories') && !Schema::hasColumn('subcategories', 'name_ky')) {
            Schema::table('subcategories', function (Blueprint $table) {
                $table->string('name_ky')->nullable()->after('name');
            });
        }
        if (Schema::hasTable('product_types') && !Schema::hasColumn('product_types', 'name_ky')) {
            Schema::table('product_types', function (Blueprint $table) {
                $table->string('name_ky')->nullable()->after('name');
            });
        }
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'description_ky')) {
            Schema::table('products', function (Blueprint $table) {
                $table->text('description_ky')->nullable()->after('description');
            });
        }
        if (Schema::hasTable('user_shop') && !Schema::hasColumn('user_shop', 'description_ky')) {
            Schema::table('user_shop', function (Blueprint $table) {
                $table->text('description_ky')->nullable()->after('description');
            });
        }

        foreach (self::CATEGORIES_KY as $id => $name) {
            DB::table('product_categories')->where('id', $id)->update(['name_ky' => $name]);
        }
        foreach (self::SUBCATEGORIES_KY as $id => $name) {
            DB::table('subcategories')->where('id', $id)->update(['name_ky' => $name]);
        }
        foreach (self::SHOPS_KY as $id => $description) {
            DB::table('user_shop')->where('id', $id)->update(['description_ky' => $description]);
        }

        $categories = DB::table('product_categories')->pluck('name_ky', 'id')->all();
        $products = DB::table('products')->get(['id', 'name', 'description', 'type_id']);
        foreach ($products as $product) {
            $ky = $this->translateDescription((string) $product->description, (string) $product->name, (string) ($categories[$product->type_id] ?? $categories[1] ?? 'Товарлар'));
            DB::table('products')->where('id', $product->id)->update(['description_ky' => $ky]);
        }
    }

    private function translateDescription(string $description, string $name, string $categoryKy): string
    {
        if (preg_match('/^(.+?) серии (.+?) из категории «(.+?)» (.+)$/u', $description, $m)) {
            $tail = $this->translateTail($m[4], $categoryKy);
            return $m[1] . ' ' . $m[2] . ' сериясы — «' . $categoryKy . '» категориясындагы ' . $tail;
        }
        if (preg_match('/^(.+?) из категории «(.+?)» (.+)$/u', $description, $m)) {
            return $m[1] . ' — «' . $categoryKy . '» категориясындагы ' . $this->translateTail($m[3], $categoryKy);
        }
        return $name . ' — T-MARKET дүкөнүндөгү сапаттуу товар.';
    }

    private function translateTail(string $tail, string $categoryKy): string
    {
        if (str_contains($tail, 'практичное решение')) {
            return 'күнүмдүк милдеттер үчүн практикалык чечим. Таза жыйналышы, узак кызмат мөөнөтү жана ыңгайлуу колдонулушу аны бүт үй-бүлө үчүн мыкты тандоо кылат.' . $this->modelSuffix($tail);
        }
        if (str_contains($tail, 'продуманной эргономикой')) {
            return 'ойлонулган эргономика жана универсалдуулук менен айырмаланат. Буюмду күн сайын оңой колдонсо болот, ал эми стилдүү көрүнүшү каалаган интерьерге шайкеш келет.' . $this->modelSuffix($tail);
        }
        if (str_contains($tail, 'создан для тех')) {
            return 'ыңгайлуулук менен сапатты баалагандар үчүн жаралган. Бекем материалдар узактыкты, ал эми заманбап аткарылышы иште жана багууда ыңгайлуулукту камсыздайт.' . $this->modelSuffix($tail);
        }
        if (str_contains($tail, 'надёжный товар')) {
            return 'текшерилген бренддин ишенимдүү товары. Баа менен сапатты жакшы айкалыштырат, жеке колдонууга ылайыктуу жана жакындарыңызга жагымдуу белек болот.' . $this->modelSuffix($tail);
        }
        return 'заманбап дизайнды, сапаттуу материалдарды жана күнүмдүк колдонууда ишенимдүүлүктү айкалыштырат. Товар сапат текшерүүдөн өтөт жана үй, иш жана эс алуу үчүн ылайыктуу.' . $this->modelSuffix($tail);
    }

    private function modelSuffix(string $tail): string
    {
        if (preg_match('/Модель\s+(.+)\.$/u', $tail, $m)) {
            return ' Модели ' . $m[1] . '.';
        }
        return '';
    }

    public function down(): void
    {
        foreach ([
            ['product_categories', 'name_ky'],
            ['subcategories', 'name_ky'],
            ['product_types', 'name_ky'],
            ['products', 'description_ky'],
            ['user_shop', 'description_ky'],
        ] as [$table, $column]) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, $column)) {
                Schema::table($table, function (Blueprint $blueprint) use ($column) {
                    $blueprint->dropColumn($column);
                });
            }
        }
    }
};
