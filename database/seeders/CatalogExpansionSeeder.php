<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatalogExpansionSeeder extends Seeder
{
    /**
     * Категории и подкатегории, которые должны быть в каталоге.
     * Существующие записи не дублируются: поиск идёт по slug внутри родителя.
     */
    private function catalogTree(): array
    {
        return [
            'electronics' => [
                'smartfony-i-gadzety' => [
                    'Смартфоны и гаджеты',
                    [
                        'smartfon' => 'Смартфон',
                        'planset' => 'Планшет',
                        'smart-casy' => 'Смарт-часы',
                        'pauerbank' => 'Пауэрбанк',
                        'garnitura' => 'Гарнитура',
                    ],
                ],
                'audio-i-video' => [
                    'Аудио и видео',
                    [
                        'nausniki' => 'Наушники',
                        'umnaia-kolonka' => 'Умная колонка',
                        'portativnaia-kolonka' => 'Портативная колонка',
                        'saundbar' => 'Саундбар',
                    ],
                ],
                'kompiutery-i-noutbuki' => [
                    'Компьютеры и ноутбуки',
                    [
                        'noutbuk' => 'Ноутбук',
                        'monitor' => 'Монитор',
                        'klaviatura' => 'Клавиатура',
                        'mys' => 'Мышь компьютерная',
                    ],
                ],
                'tv-i-proektory' => [
                    'ТВ и проекторы',
                    [
                        'televizor' => 'Телевизор',
                        'proektor' => 'Проектор',
                    ],
                ],
                'igrovye-pristavki' => [
                    'Игровые приставки',
                    [
                        'igrovaia-pristavka' => 'Игровая приставка',
                        'geimpad' => 'Геймпад',
                    ],
                ],
                'umnyi-dom' => [
                    'Умный дом',
                    [
                        'umnaia-lampa' => 'Умная лампа',
                        'umnyi-zamok' => 'Умный замок',
                    ],
                ],
                'foto-i-video' => [
                    'Фото и видео',
                    [
                        'fotoapparat' => 'Фотоаппарат',
                        'eksn-kamera' => 'Экшн-камера',
                    ],
                ],
            ],
            'cloth' => [
                'muzskaia-odezda' => [
                    'Мужская одежда',
                    [
                        'futbolka' => 'Футболка',
                        'kurtka' => 'Куртка',
                        'rubaska' => 'Рубашка',
                        'sviter' => 'Свитер',
                    ],
                ],
                'zenskaia-odezda' => [
                    'Женская одежда',
                    [
                        'plate' => 'Платье',
                        'dzinsy' => 'Джинсы',
                        'iubka' => 'Юбка',
                        'bluzka' => 'Блузка',
                    ],
                ],
                'verxniaia-odezda' => [
                    'Верхняя одежда',
                    [
                        'kurtka-zimniaia' => 'Куртка зимняя',
                        'palto' => 'Пальто',
                        'plass' => 'Плащ',
                    ],
                ],
                'sportivnaia-odezda' => [
                    'Спортивная одежда',
                    [
                        'sportivnyi-kostium' => 'Спортивный костюм',
                        'leginsy' => 'Легинсы',
                        'futbolka-sportivnaia' => 'Футболка спортивная',
                    ],
                ],
                'aksessuary-odezdy' => [
                    'Аксессуары',
                    [
                        'remen' => 'Ремень',
                        'sarf' => 'Шарф',
                        'golovnoi-ubor' => 'Головной убор',
                    ],
                ],
            ],
            'shoes' => [
                'muzskaia-obuv' => [
                    'Мужская обувь',
                    [
                        'krossovki' => 'Кроссовки',
                        'botinki' => 'Ботинки',
                        'sandalii' => 'Сандалии',
                        'mokasiny' => 'Мокасины',
                    ],
                ],
                'zenskaia-obuv' => [
                    'Женская обувь',
                    [
                        'tufli' => 'Туфли',
                        'sapogi' => 'Сапоги',
                        'bosonozki' => 'Босоножки',
                        'baletki' => 'Балетки',
                    ],
                ],
                'detskaia-obuv' => [
                    'Детская обувь',
                    [
                        'krossovki-detskie' => 'Кроссовки детские',
                        'botinki-detskie' => 'Ботинки детские',
                    ],
                ],
                'sportivnaia-obuv' => [
                    'Спортивная обувь',
                    [
                        'begovye-krossovki' => 'Беговые кроссовки',
                        'futbolnye-butsi' => 'Футбольные бутсы',
                    ],
                ],
                'uxod-za-obuviu' => [
                    'Уход за обувью',
                    [
                        'krem-dlia-obuvi' => 'Крем для обуви',
                        'tsetka-dlia-obuvi' => 'Щётка для обуви',
                    ],
                ],
            ],
            'home-and-garden' => [
                'tovary-dlia-doma' => [
                    'Товары для дома',
                    [
                        'nabor-posudy' => 'Набор посуды',
                        'pled' => 'Плед',
                        'skatert' => 'Скатерть',
                        'poduska' => 'Подушка',
                    ],
                ],
                'sad-i-ogorod' => [
                    'Сад и огород',
                    [
                        'sadovaia-leika' => 'Садовая лейка',
                        'nabor-sadovyx-instrumentov' => 'Набор садовых инструментов',
                        'semena' => 'Семена',
                        'grunt' => 'Грунт',
                    ],
                ],
                'tekstil' => [
                    'Текстиль',
                    [
                        'postelnoe-belio' => 'Постельное бельё',
                        'polotentsa' => 'Полотенца',
                        'story' => 'Шторы',
                    ],
                ],
                'dekor' => [
                    'Декор',
                    [
                        'vaza' => 'Ваза',
                        'svesi' => 'Свечи',
                        'kartina' => 'Картина',
                    ],
                ],
                'xranenie' => [
                    'Хранение',
                    [
                        'organaizer' => 'Органайзер',
                        'korzina-dlia-belia' => 'Корзина для белья',
                    ],
                ],
                'daca-i-gril' => [
                    'Дача и гриль',
                    [
                        'mangal' => 'Мангал',
                        'ugol' => 'Уголь',
                        'sampur' => 'Шампур',
                    ],
                ],
            ],
            'beauty-products' => [
                'uxod-za-kozei' => [
                    'Уход за кожей',
                    [
                        'krem-dlia-lica' => 'Крем для лица',
                        'syvorotka-dlia-lica' => 'Сыворотка для лица',
                        'tonik' => 'Тоник',
                        'maska-dlia-lica' => 'Маска для лица',
                    ],
                ],
                'parfiumeriia' => [
                    'Парфюмерия',
                    [
                        'parfiumernaia-voda' => 'Парфюмерная вода',
                        'nabor-kosmetiki' => 'Набор косметики',
                        'tualetnaia-voda' => 'Туалетная вода',
                        'dezodorant' => 'Дезодорант',
                    ],
                ],
                'makiaz' => [
                    'Макияж',
                    [
                        'tus-dlia-resnis' => 'Тушь для ресниц',
                        'pomada' => 'Помада',
                        'tonalnyi-krem' => 'Тональный крем',
                    ],
                ],
                'uxod-za-volosami' => [
                    'Уход за волосами',
                    [
                        'sampun' => 'Шампунь',
                        'konditsioner-dlia-volos' => 'Кондиционер для волос',
                        'maska-dlia-volos' => 'Маска для волос',
                    ],
                ],
                'texnika-dlia-krasoty' => [
                    'Техника для красоты',
                    [
                        'fen' => 'Фен',
                        'elektrobritva' => 'Электробритва',
                        'trimmer' => 'Триммер',
                    ],
                ],
            ],
            'childrens-goods' => [
                'igruski' => [
                    'Игрушки',
                    [
                        'konstruktor' => 'Конструктор',
                        'miagkaia-igruska' => 'Мягкая игрушка',
                        'nastolnaia-igra' => 'Настольная игра',
                        'kukla' => 'Кукла',
                    ],
                ],
                'detskaia-odezda' => [
                    'Детская одежда',
                    [
                        'kombinezon' => 'Комбинезон',
                        'pizama' => 'Пижама',
                        'bodi' => 'Боди',
                        'kostium-detskii' => 'Костюм детский',
                    ],
                ],
                'razvitie-i-tvorcestvo' => [
                    'Развитие и творчество',
                    [
                        'razvivaiusii-kovrik' => 'Развивающий коврик',
                        'nabor-dlia-tvorcestva' => 'Набор для творчества',
                    ],
                ],
                'tovary-dlia-malysei' => [
                    'Товары для малышей',
                    [
                        'butylocka' => 'Бутылочка',
                        'koliaska' => 'Коляска',
                        'avtokreslo' => 'Автокресло',
                    ],
                ],
                'sport-i-aktivnyi-otdyx' => [
                    'Спорт и активный отдых',
                    [
                        'samokat-detskii' => 'Самокат детский',
                        'velosiped-detskii' => 'Велосипед детский',
                    ],
                ],
            ],
            'construction-and-repair' => [
                'instrumenty' => [
                    'Инструменты',
                    [
                        'drel' => 'Дрель',
                        'nabor-otvertok' => 'Набор отвёрток',
                        'surupovert' => 'Шуруповёрт',
                        'molotok' => 'Молоток',
                    ],
                ],
                'otdelocnye-materialy' => [
                    'Отделочные материалы',
                    [
                        'oboi' => 'Обои',
                        'keramiceskaia-plitka' => 'Керамическая плитка',
                        'laminat' => 'Ламинат',
                        'kraska' => 'Краска',
                    ],
                ],
                'elektrika' => [
                    'Электрика',
                    [
                        'kabel' => 'Кабель',
                        'rozetka' => 'Розетка',
                        'avtomatuseskii-vykliucatel' => 'Автоматический выключатель',
                    ],
                ],
                'santehnika' => [
                    'Сантехника',
                    [
                        'smesitel' => 'Смеситель',
                        'rakovina' => 'Раковина',
                        'unitaz' => 'Унитаз',
                    ],
                ],
                'krepez' => [
                    'Крепёж',
                    [
                        'samorezy' => 'Саморезы',
                        'diubeli' => 'Дюбели',
                        'ankery' => 'Анкеры',
                    ],
                ],
                'lakokrasocnye-materialy' => [
                    'Лакокрасочные материалы',
                    [
                        'gruntovka' => 'Грунтовка',
                        'lak' => 'Лак',
                        'emal' => 'Эмаль',
                    ],
                ],
            ],
            'furniture' => [
                'mebel-dlia-doma' => [
                    'Мебель для дома',
                    [
                        'stul' => 'Стул',
                        'zurnalnyi-stolik' => 'Журнальный столик',
                        'stellaz' => 'Стеллаж',
                        'komod' => 'Комод',
                    ],
                ],
                'mebel-dlia-spalni' => [
                    'Мебель для спальни',
                    [
                        'krovat' => 'Кровать',
                        'matras' => 'Матрас',
                        'tumba' => 'Тумба',
                        'skaf' => 'Шкаф',
                    ],
                ],
                'ofisnaia-mebel' => [
                    'Офисная мебель',
                    [
                        'kreslo-ofisnoe' => 'Кресло офисное',
                        'stol-pismennyi' => 'Стол письменный',
                    ],
                ],
                'miagkaia-mebel' => [
                    'Мягкая мебель',
                    [
                        'divan' => 'Диван',
                        'kreslo' => 'Кресло',
                    ],
                ],
                'mebel-dlia-kuxni' => [
                    'Мебель для кухни',
                    [
                        'kuxonnyi-garnitur' => 'Кухонный гарнитур',
                        'barnyi-stul' => 'Барный стул',
                    ],
                ],
            ],
            'household-appliances' => [
                'krupnaia-texnika' => [
                    'Крупная техника',
                    [
                        'xolodilnik' => 'Холодильник',
                        'stiralnaia-masina' => 'Стиральная машина',
                        'plita' => 'Плита',
                        'morozilnaia-kamera' => 'Морозильная камера',
                    ],
                ],
                'melkaia-texnika' => [
                    'Мелкая техника',
                    [
                        'blender' => 'Блендер',
                        'elektrocainik' => 'Электрочайник',
                        'mikser' => 'Миксер',
                        'utiug' => 'Утюг',
                    ],
                ],
                'klimatuseskaia-texnika' => [
                    'Климатическая техника',
                    [
                        'konditsioner' => 'Кондиционер',
                        'obogrevatel' => 'Обогреватель',
                        'ocistitel-vozduxa' => 'Очиститель воздуха',
                    ],
                ],
                'vstraivaiemaia-texnika' => [
                    'Встраиваемая техника',
                    [
                        'duxovoi-skaf' => 'Духовой шкаф',
                        'posudomoecnaia-masina' => 'Посудомоечная машина',
                    ],
                ],
                'texnika-dlia-kuxni' => [
                    'Техника для кухни',
                    [
                        'multivarka' => 'Мультиварка',
                        'kofemasina' => 'Кофемашина',
                        'toster' => 'Тостер',
                    ],
                ],
            ],
            'household-chemicals' => [
                'stirka-i-uborka' => [
                    'Стирка и уборка',
                    [
                        'stiralnyi-porosok' => 'Стиральный порошок',
                        'sredstvo-dlia-mytia-polov' => 'Средство для мытья полов',
                        'gel-dlia-stirki' => 'Гель для стирки',
                        'sredstvo-dlia-santehniki' => 'Средство для сантехники',
                    ],
                ],
                'uxod-za-veshhami' => [
                    'Уход за вещами',
                    [
                        'kondicioner-dlia-belia' => 'Кондиционер для белья',
                        'piatnovyvoditel' => 'Пятновыводитель',
                        'sredstvo-dlia-stirki-sersti' => 'Средство для стирки шерсти',
                        'aromatizator' => 'Ароматизатор',
                    ],
                ],
                'cistiashchie-sredstva' => [
                    'Чистящие средства',
                    [
                        'sredstvo-dlia-kuxni' => 'Средство для кухни',
                        'sredstvo-dlia-stekol' => 'Средство для стёкол',
                        'piatnovyvoditel-sprei' => 'Пятновыводитель-спрей',
                    ],
                ],
                'osveziteli-i-aromaty' => [
                    'Освежители и ароматы',
                    [
                        'osvezitel-vozduxa' => 'Освежитель воздуха',
                        'aromaticeskie-sase' => 'Ароматические саше',
                    ],
                ],
                'xoziaistvennye-prinadleznosti' => [
                    'Хозяйственные принадлежности',
                    [
                        'gubki-dlia-posudy' => 'Губки для посуды',
                        'percatki-xoziaistvennye' => 'Перчатки хозяйственные',
                        'musornye-pakety' => 'Мусорные пакеты',
                    ],
                ],
            ],
            'pet-supplies' => [
                'korma-dlia-zivotnyx' => [
                    'Корма для животных',
                    [
                        'korm-dlia-kosek' => 'Корм для кошек',
                        'korm-dlia-sobak' => 'Корм для собак',
                        'korm-dlia-popugaev' => 'Корм для попугаев',
                        'lakomstvo-dlia-zivotnyx' => 'Лакомство для животных',
                    ],
                ],
                'aksessuary-dlia-zivotnyx' => [
                    'Аксессуары для животных',
                    [
                        'perenoska-dlia-pitomca' => 'Переноска для питомца',
                        'igruska-dlia-kosek' => 'Игрушка для кошек',
                        'oseinik' => 'Ошейник',
                        'miska' => 'Миска',
                    ],
                ],
                'uxod-i-gruming' => [
                    'Уход и груминг',
                    [
                        'sampun-dlia-zivotnyx' => 'Шампунь для животных',
                        'tsetka-dlia-sersti' => 'Щётка для шерсти',
                        'kogterezka' => 'Когтерезка',
                    ],
                ],
                'igruski-dlia-zivotnyx' => [
                    'Игрушки для животных',
                    [
                        'miac' => 'Мяч',
                        'kanat' => 'Канат',
                        'myska' => 'Мышка',
                    ],
                ],
                'tovary-dlia-gryzunov-i-ptits' => [
                    'Товары для грызунов и птиц',
                    [
                        'kletka' => 'Клетка',
                        'poilka' => 'Поилка',
                        'korm-dlia-gryzunov' => 'Корм для грызунов',
                    ],
                ],
            ],
            'sports-and-recreation' => [
                'sportivnyi-inventar' => [
                    'Спортивный инвентарь',
                    [
                        'ganteli' => 'Гантели',
                        'kovrik-dlia-iogi' => 'Коврик для йоги',
                        'skakalka' => 'Скакалка',
                        'espander' => 'Эспандер',
                    ],
                ],
                'aktivnyi-otdyx' => [
                    'Активный отдых',
                    [
                        'palatka' => 'Палатка',
                        'turisticeskii-riukzak' => 'Туристический рюкзак',
                        'spalnyi-mesok' => 'Спальный мешок',
                        'termos' => 'Термос',
                    ],
                ],
                'fitnes-i-ioga' => [
                    'Фитнес и йога',
                    [
                        'fitbol' => 'Фитбол',
                        'kovrik-dlia-fitnesa' => 'Коврик для фитнеса',
                    ],
                ],
                'velosport' => [
                    'Велоспорт',
                    [
                        'velosiped' => 'Велосипед',
                        'slem-velosipednyi' => 'Шлем велосипедный',
                        'nasos' => 'Насос',
                    ],
                ],
                'zimnii-sport' => [
                    'Зимний спорт',
                    [
                        'snoubord' => 'Сноуборд',
                        'krepleniia' => 'Крепления',
                        'termobelyo' => 'Термобельё',
                    ],
                ],
            ],
            'stationery' => [
                'bumaga-i-pismo' => [
                    'Бумага и письмо',
                    [
                        'bloknot' => 'Блокнот',
                        'nabor-rucek' => 'Набор ручек',
                        'tetrad' => 'Тетрадь',
                        'ejednevnik' => 'Ежедневник',
                    ],
                ],
                'skolnye-prinadleznosti' => [
                    'Школьные принадлежности',
                    [
                        'penal' => 'Пенал',
                        'skolnyi-riukzak' => 'Школьный рюкзак',
                        'nabor-karandashei' => 'Набор карандашей',
                        'oblozki-dlia-tetradei' => 'Обложки для тетрадей',
                    ],
                ],
                'ofisnye-prinadleznosti' => [
                    'Офисные принадлежности',
                    [
                        'stepler' => 'Степлер',
                        'dyrokol' => 'Дырокол',
                        'papka' => 'Папка',
                    ],
                ],
                'tvorcestvo' => [
                    'Творчество',
                    [
                        'kraski' => 'Краски',
                        'kisti' => 'Кисти',
                        'album-dlia-risovaniia' => 'Альбом для рисования',
                    ],
                ],
                'tovary-dlia-uceby' => [
                    'Товары для учёбы',
                    [
                        'kalkuliator' => 'Калькулятор',
                        'globus' => 'Глобус',
                        'zakladki' => 'Закладки',
                    ],
                ],
            ],
            'for-car-enthusiasts' => [
                'avtoaksessuary' => [
                    'Автоаксессуары',
                    [
                        'avtomobilnyi-derzatel' => 'Автомобильный держатель',
                        'avtomobilnyi-kompressor' => 'Автомобильный компрессор',
                        'avtomobilnyi-kovrik' => 'Автомобильный коврик',
                        'organaizer-v-bagaznik' => 'Органайзер в багажник',
                    ],
                ],
                'avtoximiia' => [
                    'Автохимия',
                    [
                        'motornoe-maslo' => 'Моторное масло',
                        'avtosampun' => 'Автошампунь',
                        'antifriz' => 'Антифриз',
                        'omyvaiusaia-zidkost' => 'Омывающая жидкость',
                    ],
                ],
                'siny-i-diski' => [
                    'Шины и диски',
                    [
                        'avtosina' => 'Автошина',
                        'disk-kolesnyi' => 'Диск колёсный',
                    ],
                ],
                'instrumenty-dlia-avto' => [
                    'Инструменты для авто',
                    [
                        'domkrat' => 'Домкрат',
                        'nabor-klucei' => 'Набор ключей',
                    ],
                ],
                'elektronika-dlia-avto' => [
                    'Электроника для авто',
                    [
                        'vidioregistrator' => 'Видеорегистратор',
                        'avtomagnitola' => 'Автомагнитола',
                        'navigator' => 'Навигатор',
                    ],
                ],
            ],
            'wholesalers' => [
                'tovary-optom' => [
                    'Товары оптом',
                    [
                        'upakovocnye-pakety' => 'Упаковочные пакеты',
                        'plastikovaia-posuda' => 'Пластиковая посуда',
                        'odnorazovye-stakany' => 'Одноразовые стаканы',
                        'korobki-kartonnye' => 'Коробки картонные',
                    ],
                ],
                'korporativnye-postavki' => [
                    'Корпоративные поставки',
                    [
                        'nabor-kanceliarii' => 'Набор канцелярии',
                        'xoziaistvennyi-nabor' => 'Хозяйственный набор',
                        'korporativnye-podarki' => 'Корпоративные подарки',
                        'posuda-dlia-ofisa' => 'Посуда для офиса',
                    ],
                ],
                'upakovka-i-tara' => [
                    'Упаковка и тара',
                    [
                        'streic-plenka' => 'Стрейч-плёнка',
                        'pakety-s-logotipom' => 'Пакеты с логотипом',
                    ],
                ],
                'xoziaistvennye-tovary-optom' => [
                    'Хозяйственные товары оптом',
                    [
                        'meski-dlia-musora-optom' => 'Мешки для мусора оптом',
                        'salfetki-optom' => 'Салфетки оптом',
                        'percatki-optom' => 'Перчатки оптом',
                    ],
                ],
            ],
        ];
    }

    public function run(): void
    {
        $tree = $this->catalogTree();
        $categories = DB::table('product_categories')->get()->keyBy('slug');

        // 1. Достраиваем подкатегории и типы товаров.
        $categoryTypes = [];
        foreach ($tree as $categorySlug => $subcategories) {
            $category = $categories->get($categorySlug);
            if (!$category) {
                continue;
            }

            $categoryId = (int) $category->id;
            $categoryTypes[$categoryId] = [];

            foreach ($subcategories as $subcategorySlug => [$subcategoryName, $types]) {
                $subcategory = DB::table('subcategories')
                    ->where('category_id', $categoryId)
                    ->where(function ($query) use ($subcategorySlug, $subcategoryName) {
                        $query->where('slug', $subcategorySlug)->orWhere('name', $subcategoryName);
                    })
                    ->first();

                if ($subcategory) {
                    $subcategoryId = (int) $subcategory->id;
                    if ((string) ($subcategory->slug ?? '') === '' && $subcategorySlug !== '') {
                        DB::table('subcategories')->where('id', $subcategoryId)->update(['slug' => $subcategorySlug]);
                    }
                } else {
                    $subcategoryId = (int) DB::table('subcategories')->insertGetId([
                        'category_id' => $categoryId,
                        'name' => $subcategoryName,
                        'slug' => $subcategorySlug,
                    ]);
                }

                foreach ($types as $typeSlug => $typeName) {
                    $type = DB::table('product_types')
                        ->where('subcategory_id', $subcategoryId)
                        ->where(function ($query) use ($typeSlug, $typeName) {
                            $query->where('slug', $typeSlug)->orWhere('name', $typeName);
                        })
                        ->first();

                    if ($type) {
                        $typeId = (int) $type->id;
                        if ((string) ($type->slug ?? '') === '' && $typeSlug !== '') {
                            DB::table('product_types')->where('id', $typeId)->update(['slug' => $typeSlug]);
                        }
                    } else {
                        $typeId = (int) DB::table('product_types')->insertGetId([
                            'subcategory_id' => $subcategoryId,
                            'name' => $typeName,
                            'slug' => $typeSlug,
                        ]);
                    }

                    $categoryTypes[$categoryId][] = [
                        'subcategory_id' => $subcategoryId,
                        'subcategory_slug' => $subcategorySlug,
                        'subcategory_name' => $subcategoryName,
                        'type_id' => $typeId,
                        'type_slug' => $typeSlug,
                        'type_name' => $typeName,
                    ];
                }
            }
        }

        // 1.1. Категория «Оптовые товары» остаётся без товаров:
        // переносим все товары из неё в другие категории (идемпотентно).
        $wholesalers = $categories->get('wholesalers');
        $movedProducts = 0;
        if ($wholesalers) {
            $relocationMap = [
                'upakovocnye-pakety' => ['household-chemicals', 'xoziaistvennye-prinadleznosti', 'musornye-pakety'],
                'plastikovaia-posuda' => ['home-and-garden', 'tovary-dlia-doma', 'nabor-posudy'],
                'nabor-kanceliarii' => ['stationery', 'bumaga-i-pismo', 'nabor-rucek'],
                'xoziaistvennyi-nabor' => ['household-chemicals', 'xoziaistvennye-prinadleznosti', 'gubki-dlia-posudy'],
            ];
            $fallbackTarget = ['household-chemicals', 'xoziaistvennye-prinadleznosti', 'gubki-dlia-posudy'];

            $wholesaleProducts = DB::table('products')
                ->where('type_id', (int) $wholesalers->id)
                ->get();

            foreach ($wholesaleProducts as $wholesaleProduct) {
                $oldTypeSlug = DB::table('product_types')
                    ->where('id', (int) $wholesaleProduct->types)
                    ->value('slug');
                [$targetCategorySlug, $targetSubcategorySlug, $targetTypeSlug] = $relocationMap[$oldTypeSlug] ?? $fallbackTarget;

                $targetCategory = $categories->get($targetCategorySlug);
                if (!$targetCategory) {
                    continue;
                }

                $targetSubcategory = DB::table('subcategories')
                    ->where('category_id', (int) $targetCategory->id)
                    ->where('slug', $targetSubcategorySlug)
                    ->first();
                if (!$targetSubcategory) {
                    continue;
                }

                $targetType = DB::table('product_types')
                    ->where('subcategory_id', (int) $targetSubcategory->id)
                    ->where('slug', $targetTypeSlug)
                    ->first();
                if (!$targetType) {
                    continue;
                }

                $targetCategoryName = (string) ($targetCategory->name_ru ?: $targetCategory->name);
                $newDescription = str_replace(
                    '«Оптовые товары»',
                    '«' . $targetCategoryName . '»',
                    (string) ($wholesaleProduct->description ?? '')
                );

                DB::table('products')
                    ->where('id', (int) $wholesaleProduct->id)
                    ->update([
                        'type_id' => (int) $targetCategory->id,
                        'subcategories' => (int) $targetSubcategory->id,
                        'types' => (int) $targetType->id,
                        'description' => $newDescription,
                    ]);

                $movedProducts++;
            }
        }

        // 2. Наполняем товарами все категории, кроме оптовой (она остаётся пустой для проверки empty-state).
        $skipCategorySlugs = ['wholesalers'];
        $skipSubcategorySlugs = ['umnyi-dom']; // подкатегория «Умный дом» остаётся без товаров

        $categoryBasePrice = [
            1 => 15900, 2 => 2490, 3 => 3490, 4 => 1490, 5 => 1090, 6 => 990, 7 => 2190, 8 => 7990,
            9 => 6990, 10 => 540, 11 => 740, 12 => 1790, 13 => 390, 14 => 1590, 15 => 550,
        ];

        $imagePools = [
            1 => [1, 2, 3, 4, 61, 62, 63, 64],
            2 => [5, 6, 7, 8, 65, 66, 67, 68],
            3 => [9, 10, 11, 12, 69, 70, 71, 72],
            4 => [13, 14, 15, 16, 73, 74, 75, 76],
            5 => [17, 18, 19, 20, 77, 78, 79, 80],
            6 => [21, 22, 23, 24, 81, 82, 83, 84],
            7 => [25, 26, 27, 28, 85, 86, 87, 88],
            8 => [29, 30, 31, 32, 89, 90, 91, 92],
            9 => [33, 34, 35, 36, 93, 94, 95, 96],
            10 => [37, 38, 39, 40, 97, 98, 99, 100],
            11 => [41, 42, 43, 44],
            12 => [45, 46, 47, 48],
            13 => [49, 50, 51, 52],
            14 => [53, 54, 55, 56],
            15 => [57, 58, 59, 60],
        ];

        $brands = [
            'Nova', 'Apex', 'Orbit', 'Vesta', 'Lira', 'Zenit', 'Atlas', 'Favorit', 'Vega', 'Status',
            'Prime', 'EcoLine', 'HomeStar', 'KidLand', 'ActivePro', 'AutoDrive', 'OfficeMix', 'Optima', 'Sfera', 'Ultra',
        ];

        $categorySeries = [
            1 => ['Air', 'Pro', 'Smart', 'Ultra', 'Lite', 'Max'],
            2 => ['Classic', 'Slim', 'Comfort', 'Style', 'Premium'],
            3 => ['Classic', 'Sport', 'Comfort', 'Urban', 'Pro'],
            4 => ['Home', 'Comfort', 'Lite', 'Premium', 'Eco'],
            5 => ['Care', 'Intense', 'Premium', 'Daily'],
            6 => ['Kids', 'Fun', 'Soft', 'Smart'],
            7 => ['Pro', 'Master', 'Standard', 'Plus'],
            8 => ['Comfort', 'Modern', 'Lite', 'Premium'],
            9 => ['Pro', 'Smart', 'Compact', 'Premium'],
            10 => ['Fresh', 'Power', 'Eco', 'Plus'],
            11 => ['Care', 'Premium', 'Active', 'Comfort'],
            12 => ['Active', 'Pro', 'Lite', 'Extreme'],
            13 => ['Office', 'School', 'Classic', 'Color'],
            14 => ['Auto', 'Pro', 'Track', 'Comfort'],
            15 => ['Opt', 'Standard', 'Plus'],
        ];

        $colors = ['Чёрный', 'Белый', 'Серый', 'Синий', 'Зелёный', 'Бежевый', 'Красный', 'Графит'];

        $descriptionTemplates = [
            ' сочетает современный дизайн, качественные материалы и надёжность в ежедневном использовании. Товар проходит проверку качества и подходит для дома, работы и отдыха.',
            ' — практичное решение для повседневных задач. Аккуратная сборка, долгий срок службы и удобство эксплуатации делают его отличным выбором для всей семьи.',
            ' отличается продуманной эргономикой и универсальностью. Изделие легко использовать каждый день, а стильный внешний вид гармонично вписывается в любой интерьер.',
            ' создан для тех, кто ценит комфорт и качество. Прочные материалы обеспечивают долговечность, а современное исполнение — удобство в работе и уходе.',
            ' — надёжный товар от проверенного бренда. Хорошо сочетает цену и качество, подходит для личного использования и станет приятным подарком близким.',
        ];

        $priceOverrides = [
            'smartfon' => 18900, 'planset' => 23900, 'smart-casy' => 8990, 'pauerbank' => 2290, 'garnitura' => 2490,
            'noutbuk' => 42900, 'monitor' => 15900, 'klaviatura' => 3490, 'mys' => 1290,
            'televizor' => 28900, 'proektor' => 19900, 'igrovaia-pristavka' => 24900, 'geimpad' => 3990,
            'umnaia-lampa' => 1490, 'umnyi-zamok' => 5490, 'fotoapparat' => 32900, 'eksn-kamera' => 17900,
            'nausniki' => 4490, 'umnaia-kolonka' => 6990, 'portativnaia-kolonka' => 3490, 'saundbar' => 11900,
            'kurtka-zimniaia' => 5900, 'palto' => 8900, 'plass' => 4900, 'sportivnyi-kostium' => 3900,
            'leginsy' => 1890, 'futbolka-sportivnaia' => 1290, 'remen' => 1490, 'sarf' => 990, 'golovnoi-ubor' => 890,
            'krossovki-detskie' => 2290, 'botinki-detskie' => 2490, 'begovye-krossovki' => 4490,
            'futbolnye-butsi' => 3990, 'krem-dlia-obuvi' => 390, 'tsetka-dlia-obuvi' => 290,
            'postelnoe-belio' => 3490, 'polotentsa' => 1190, 'story' => 2990, 'vaza' => 1490, 'svesi' => 690,
            'kartina' => 2490, 'organaizer' => 1290, 'korzina-dlia-belia' => 1690, 'mangal' => 6990, 'ugol' => 890, 'sampur' => 590,
            'tus-dlia-resnis' => 690, 'pomada' => 890, 'tonalnyi-krem' => 1190, 'sampun' => 590,
            'konditsioner-dlia-volos' => 690, 'maska-dlia-volos' => 790, 'fen' => 3490, 'elektrobritva' => 4990, 'trimmer' => 2990,
            'razvivaiusii-kovrik' => 1890, 'nabor-dlia-tvorcestva' => 1290, 'butylocka' => 590, 'koliaska' => 12900,
            'avtokreslo' => 14900, 'samokat-detskii' => 4990, 'velosiped-detskii' => 12900,
            'surupovert' => 4990, 'molotok' => 890, 'laminat' => 1290, 'kraska' => 1690, 'kabel' => 290,
            'rozetka' => 190, 'avtomatuseskii-vykliucatel' => 490, 'smesitel' => 2990, 'rakovina' => 4990, 'unitaz' => 6990,
            'samorezy' => 190, 'diubeli' => 190, 'ankery' => 290, 'gruntovka' => 690, 'lak' => 1290, 'emal' => 990,
            'stellaz' => 4990, 'komod' => 8990, 'tumba' => 3490, 'skaf' => 15900, 'kreslo-ofisnoe' => 10900,
            'stol-pismennyi' => 12900, 'divan' => 29900, 'kreslo' => 13900, 'kuxonnyi-garnitur' => 45900, 'barnyi-stul' => 4990,
            'plita' => 24900, 'morozilnaia-kamera' => 29900, 'mikser' => 2490, 'utiug' => 3490, 'konditsioner' => 29900,
            'obogrevatel' => 3990, 'ocistitel-vozduxa' => 8990, 'duxovoi-skaf' => 24900, 'posudomoecnaia-masina' => 27900,
            'multivarka' => 6990, 'kofemasina' => 15900, 'toster' => 2990,
            'gel-dlia-stirki' => 690, 'sredstvo-dlia-santehniki' => 490, 'sredstvo-dlia-stirki-sersti' => 690,
            'aromatizator' => 390, 'sredstvo-dlia-kuxni' => 490, 'sredstvo-dlia-stekol' => 450,
            'piatnovyvoditel-sprei' => 550, 'osvezitel-vozduxa' => 350, 'aromaticeskie-sase' => 290,
            'gubki-dlia-posudy' => 150, 'percatki-xoziaistvennye' => 190, 'musornye-pakety' => 250,
            'korm-dlia-popugaev' => 550, 'lakomstvo-dlia-zivotnyx' => 390, 'oseinik' => 590, 'miska' => 490,
            'sampun-dlia-zivotnyx' => 690, 'tsetka-dlia-sersti' => 490, 'kogterezka' => 590, 'miac' => 290,
            'kanat' => 390, 'myska' => 290, 'kletka' => 3990, 'poilka' => 490, 'korm-dlia-gryzunov' => 450,
            'skakalka' => 590, 'espander' => 690, 'spalnyi-mesok' => 4990, 'termos' => 1490, 'fitbol' => 1490,
            'kovrik-dlia-fitnesa' => 1590, 'velosiped' => 21900, 'slem-velosipednyi' => 3490, 'nasos' => 1790,
            'snoubord' => 25900, 'krepleniia' => 6990, 'termobelyo' => 2490, 'tetrad' => 150, 'ejednevnik' => 690,
            'nabor-karandashei' => 390, 'oblozki-dlia-tetradei' => 290, 'stepler' => 690, 'dyrokol' => 890, 'papka' => 390,
            'kraski' => 690, 'kisti' => 490, 'album-dlia-risovaniia' => 390, 'kalkuliator' => 1490,
            'globus' => 1290, 'zakladki' => 150,
            'avtomobilnyi-kovrik' => 2490, 'organaizer-v-bagaznik' => 1290, 'antifriz' => 890,
            'omyvaiusaia-zidkost' => 390, 'avtosina' => 6990, 'disk-kolesnyi' => 11900, 'domkrat' => 3490,
            'nabor-klucei' => 5490, 'vidioregistrator' => 6990, 'avtomagnitola' => 9990, 'navigator' => 7990,
        ];

        $shopIds = DB::table('user_shop')->orderBy('id')->pluck('id')->all();
        if (!$shopIds) {
            $shopIds = [1];
        }

        $maxSortOrder = (int) DB::table('products')->max('sort_order');
        $sortOrder = max(100, $maxSortOrder);
        $counter = 0;

        $productImages = [];
        $productRatings = [];
        $productAttributes = [];
        $productDeliveries = [];
        $createdProducts = 0;

        foreach ($categories as $category) {
            $categoryId = (int) $category->id;
            if (in_array($category->slug, $skipCategorySlugs, true)) {
                continue;
            }
            if (empty($categoryTypes[$categoryId])) {
                continue;
            }

            $basePrice = $categoryBasePrice[$categoryId] ?? 1500;
            $pool = $imagePools[$categoryId] ?? [1];
            $seriesPool = $categorySeries[$categoryId] ?? ['Classic', 'Pro', 'Lite'];
            $categoryName = (string) ($category->name_ru ?: $category->name);

            foreach ($categoryTypes[$categoryId] as $typeInfo) {
                if (in_array($typeInfo['subcategory_slug'], $skipSubcategorySlugs, true)) {
                    continue;
                }

                for ($variant = 0; $variant < 2; $variant++) {
                    $counter++;
                    $brand = $brands[($counter * 3 + $variant) % count($brands)];
                    $series = $seriesPool[($counter + $variant * 2) % count($seriesPool)];
                    $modelNumber = 200 + $counter;
                    $name = "{$brand} {$typeInfo['type_name']} {$series} {$modelNumber}";
                    $slug = Str::slug($name) ?: 'product-' . $modelNumber;

                    if (DB::table('products')->where('slug', $slug)->exists()) {
                        continue;
                    }

                    $sortOrder++;
                    $color = $colors[($counter + $variant) % count($colors)];
                    $baseForType = $priceOverrides[$typeInfo['type_slug']] ?? $basePrice;
                    $price = $baseForType
                        + (($counter * 137) % 9) * max(10, (int) round($baseForType / 100))
                        + $variant * max(50, (int) round($baseForType / 20));
                    $price = (int) (round($price / 10) * 10);

                    $description = "{$brand} {$typeInfo['type_name']} серии {$series} из категории «{$categoryName}»"
                        . $descriptionTemplates[($counter + $variant) % count($descriptionTemplates)]
                        . " Модель {$series} {$modelNumber}.";

                    $imageIds = [
                        $pool[$counter % count($pool)],
                        $pool[($counter + 1) % count($pool)],
                        $pool[($counter + 2) % count($pool)],
                    ];
                    $imageIds = array_values(array_unique($imageIds));
                    $images = array_map(static fn ($id) => '/image/products/product-' . $id . '.jpg', $imageIds);

                    $attributes = [
                        'Бренд' => $brand,
                        'Цвет' => $color,
                        'Гарантия' => '12 месяцев',
                        'Страна производства' => 'Кыргызстан',
                    ];

                    if ($categoryId === 1) {
                        if (in_array($typeInfo['type_slug'], ['smartfon', 'planset', 'noutbuk'], true)) {
                            $attributes['Память'] = ['64 ГБ', '128 ГБ', '256 ГБ'];
                        }
                        $attributes['Цвет корпуса'] = $color;
                        $attributes['Комплектация'] = 'Кабель, инструкция';
                    } elseif ($categoryId === 2) {
                        $attributes['Размер'] = ['S', 'M', 'L', 'XL'];
                        $attributes['Материал'] = 'Хлопок и полиэстер';
                        $attributes['Сезон'] = 'Всесезонный';
                    } elseif ($categoryId === 3) {
                        $attributes['Размер обуви'] = ['36', '37', '38', '39', '40', '41', '42', '43'];
                        $attributes['Материал'] = 'Натуральная кожа и текстиль';
                        $attributes['Сезон'] = 'Всесезонный';
                    } elseif ($categoryId === 4) {
                        $attributes['Материал'] = 'Керамика и текстиль';
                        $attributes['Назначение'] = 'Для дома и дачи';
                    } elseif ($categoryId === 5) {
                        $attributes['Объём'] = '50 мл';
                        $attributes['Тип кожи'] = 'Все типы кожи';
                    } elseif ($categoryId === 6) {
                        $attributes['Возраст'] = '3+';
                        $attributes['Материал'] = 'Безопасный пластик и текстиль';
                        if ($typeInfo['subcategory_slug'] === 'detskaia-odezda') {
                            $attributes['Размер'] = ['92', '98', '104', '110', '116'];
                        }
                    } elseif ($categoryId === 7) {
                        $attributes['Материал'] = 'Металл и ударопрочный пластик';
                        $attributes['Вес'] = '1.5 кг';
                    } elseif ($categoryId === 8) {
                        $attributes['Материал'] = 'ЛДСП и металл';
                        $attributes['Комплектация'] = 'Сборка требуется';
                    } elseif ($categoryId === 9) {
                        $attributes['Мощность'] = '2200 Вт';
                        $attributes['Класс энергопотребления'] = 'A++';
                    } elseif ($categoryId === 10) {
                        $attributes['Объём'] = '1 л';
                        $attributes['Назначение'] = 'Для дома';
                    } elseif ($categoryId === 11) {
                        $attributes['Вес'] = '2 кг';
                        $attributes['Возраст'] = 'Для взрослых';
                    } elseif ($categoryId === 12) {
                        $attributes['Материал'] = 'Высокопрочный пластик и текстиль';
                        $attributes['Вес'] = '1 кг';
                    } elseif ($categoryId === 13) {
                        $attributes['Формат'] = 'A5';
                        $attributes['Количество в упаковке'] = '10 шт.';
                    } elseif ($categoryId === 14) {
                        $attributes['Объём'] = '4 л';
                        $attributes['Сезонность'] = 'Всесезонное';
                    }

                    $productId = (int) DB::table('products')->insertGetId([
                        'name' => $name,
                        'slug' => $slug,
                        'description' => $description,
                        'price' => $price,
                        'quantity' => 5 + (($counter * 7) % 96),
                        'shop_id' => $shopIds[$counter % count($shopIds)],
                        'type_id' => $categoryId,
                        'subcategories' => $typeInfo['subcategory_id'],
                        'types' => $typeInfo['type_id'],
                        'sort_order' => $sortOrder,
                        'created_at' => time() - ($sortOrder * 90),
                    ]);

                    $productImages[] = [
                        'product_id' => $productId,
                        'image_urls' => json_encode($images, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                    ];
                    $productRatings[] = [
                        'product_id' => $productId,
                        'rating' => round(3.6 + (($counter * 7) % 15) / 10, 1),
                    ];
                    $productAttributes[] = [
                        'product_id' => $productId,
                        'attributes' => json_encode($attributes, JSON_UNESCAPED_UNICODE),
                    ];
                    $productDeliveries[] = [
                        'product_id' => $productId,
                        'min_days' => 2,
                        'max_days' => 7,
                    ];
                    $createdProducts++;
                }
            }
        }

        foreach (array_chunk($productImages, 200) as $chunk) {
            DB::table('product_images')->insert($chunk);
        }
        foreach (array_chunk($productRatings, 200) as $chunk) {
            DB::table('product_ratings')->insert($chunk);
        }
        foreach (array_chunk($productAttributes, 200) as $chunk) {
            DB::table('product_attributes')->insert($chunk);
        }
        foreach (array_chunk($productDeliveries, 200) as $chunk) {
            DB::table('product_delivery_periods')->insertOrIgnore($chunk);
        }

        // Равномерно распределяем товары по всем магазинам (идемпотентно).
        $allShopIds = DB::table('user_shop')->orderBy('id')->pluck('id')->all();
        $reassignedToShops = 0;
        if (count($allShopIds) > 1) {
            $productsForShops = DB::table('products')->orderBy('id')->get(['id', 'shop_id']);
            foreach ($productsForShops as $index => $productForShop) {
                $targetShopId = (int) $allShopIds[$index % count($allShopIds)];
                if ((int) ($productForShop->shop_id ?? 0) !== $targetShopId) {
                    DB::table('products')
                        ->where('id', (int) $productForShop->id)
                        ->update(['shop_id' => $targetShopId]);
                    $reassignedToShops++;
                }
            }
        }

        $this->command?->info("CatalogExpansionSeeder: добавлено товаров — {$createdProducts}; перенесено из «Оптовых товаров» — {$movedProducts}; распределено по магазинам — {$reassignedToShops}");
    }
}
