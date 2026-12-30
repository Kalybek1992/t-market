<?php

namespace App\Http\Controllers;

use App\Base\Core\Logger;
use App\Project\LogicPdoModel\BasketsLM;
use App\Project\LogicPdoModel\ProductCategoriesLM;
use App\Project\LogicPdoModel\ProductsLM;
use App\Project\Models\BuyerUsers;
use App\Project\Services\SearchHistoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductsController extends Controller
{
    public function products(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('offset')) {
                $limit = max(1, min(40, (int) $request->input('limit', 24)));
                $offset = max(0, (int) $request->input('offset', 0));
            } else {
                $limit = 36;
                $page = max(1, (int) $request->input('page', 1));
                $offset = 35 + ($page - 1) * $limit;
            }
            $products = ProductsLM::getOffsetProducts($offset, $limit + 1);
            $hasMore = count($products) > $limit;

            if ($hasMore) {
                $products = array_slice($products, 0, $limit);
            }

            if ($products) {
                return response()->json([
                    'html' => $this->renderProductGridChunk($products, $offset, $request),
                    'hasMore' => $hasMore,
                    'nextPageUrl' => $hasMore ? '/products/scroll?offset=' . ($offset + $limit) . '&limit=' . $limit : null,
                ]);
            }
            return response()->json(['html' => '', 'hasMore' => false]);
        }

        ProductsLM::updateRandSortProducts();
        $products = ProductsLM::getOffsetProducts(0, 41);
        $hasMore = count($products) > 40;
        if ($hasMore) {
            $products = array_slice($products, 0, 40);
        }
        $shops = config('tmarket.show_shops', false)
            ? DB::table('user_shop')->orderBy('id')->get()
            : collect();

        return view('home_page', [
            'products' => $products,
            'shops' => $shops,
            'hasMore' => $hasMore,
            'product_categories' => ProductCategoriesLM::getAllCategories()
        ]);
    }

    public function productShow(Request $request, $id, $slug = null)
    {
        $product_id = (int) $id;
        $product = ProductsLM::getProductId($product_id);

        if (!$product) {
            abort(404);
        }

        if (($product->slug ?? null) && $slug !== $product->slug) {
            return redirect(product_path($product), 301);
        }

        return $this->renderProductPage($request, $product_id, $product);
    }

    public function productOrderPage(Request $request)
    {
        $rawProductId = $request->input('product_id');
        if ($rawProductId === null || $rawProductId === '') {
            return redirect('/catalog', 301);
        }

        if (!is_numeric($rawProductId)) {
            abort(404);
        }

        $product_id = (int) $rawProductId;
        $product = ProductsLM::getProductId($product_id);

        if (!$product) {
            abort(404);
        }

        return redirect(product_path($product), 301);
    }

    public function legacySearchRedirect(Request $request)
    {
        $queryString = $request->getQueryString();

        return redirect('/search' . ($queryString ? '?' . $queryString : ''), 301);
    }

    private function renderProductPage(Request $request, int $product_id, object $product)
    {
        $basket_id = $_COOKIE['basket'] ?? null;
        $basket = false;

        // Актуальная корзина привязана к аккаунту пользователя
        $isInCart = false;
        try {
            $cartUserId = (int) (BuyerUsers::$user->id ?? 0);
            if ($cartUserId > 0) {
                $cartFingerprint = sha1((string) $request->userAgent());
                $userBasket = BasketsLM::findUserBasket($cartUserId, $cartFingerprint);
                if ($userBasket) {
                    $isInCart = DB::table('cart_items')
                        ->where('basket_id', $userBasket->id)
                        ->where('product_id', $product_id)
                        ->exists();
                }
            }
        } catch (\Throwable $e) {
            $isInCart = false;
        }

        // Логика работы с $basket_id
        if ($basket_id) {
            $productWithBasket = ProductsLM::getProductBasketsId($product_id, $basket_id);
            if ($productWithBasket->cart_items ?? false) {
                $basket = true;
            }
        }

        $product->rating = $product->rating ?? 0;
        $product->image_urls = $product->image_urls ?? json_encode(['/image/TestProductImg/product-test.png']);
        $product->attributes = $product->attributes ?? null;

        ProductsLM::updateRandSortProducts();
        $products = ProductsLM::getOffsetProductType(
            $product->id,
            $product->type_id,
            0,
            41,
        );
        $hasMore = count($products) > 40;
        if ($hasMore) {
            $products = array_slice($products, 0, 40);
        }

        $category = $product->type_id;
        $subcategory = $product->subcategories;
        $type = $product->types;

        $categories_name = ProductCategoriesLM::getCategoriesName($category, $subcategory, $type);

        return view('Order.product_order_page', [
            'product' => $product,
            'products' => $products,
            'product_id' => $product_id,
            'type_id' => $product->type_id,
            'basket' => $basket,
            'isInCart' => $isInCart,
            'categories_breadcrumbs' => $categories_name,
            'hasMore' => $hasMore,
        ]);
    }

    public function productReviewsPage(Request $request, int $id, ?string $slug = null)
    {
        $product = ProductsLM::getProductId($id);
        if (!$product) {
            abort(404);
        }

        $canonicalSlug = (string) ($product->slug ?? '');
        if ($canonicalSlug !== '' && $slug !== $canonicalSlug) {
            return redirect(product_reviews_path($product), 301);
        }
        if ($canonicalSlug === '' && $slug !== null) {
            return redirect(product_reviews_path($product), 301);
        }

        $limit = 10;
        $reviewsTotal = product_reviews_count($id);
        $reviews = product_reviews_page($id, 0, $limit);
        $hasMoreReviews = $reviewsTotal > count($reviews);

        $detailImages = json_decode($product->image_urls ?? '[]', true);
        if (!is_array($detailImages) || count($detailImages) === 0) {
            $detailImages = ['/image/TestProductImg/product-test.png'];
        }

        $detailAttributes = json_decode($product->attributes ?? '{}', true);
        if (!is_array($detailAttributes)) {
            $detailAttributes = [];
        }

        $detailRating = (float) ($product->rating ?? 0);
        $detailRatingBars = product_rating_breakdown($id, $detailRating);
        $detailCommentCounts = product_review_comment_counts($id);
        $currentCommentUser = BuyerUsers::$user ?? null;
        $isCommentAuthorized = !empty($currentCommentUser);
        $currentVoteUserId = $currentCommentUser ? (int) ($currentCommentUser->id ?? 0) : null;
        $detailVotes = product_review_votes($id, $currentVoteUserId);

        $productUrl = product_url($product);
        $reviewsUrl = product_reviews_url($product);
        $reviewsWord = plural_ru($reviewsTotal, 'отзыв', 'отзыва', 'отзывов');
        $seoDescription = \Illuminate\Support\Str::limit(
            'Отзывы покупателей о ' . $product->name . ': ' . $reviewsTotal . ' ' . $reviewsWord
                . '. Рейтинг ' . number_format($detailRating, 1) . ' из 5. '
                . preg_replace('/\s+/', ' ', strip_tags(product_description($product))),
            157
        );

        return view('Order.product_reviews', [
            'product' => $product,
            'reviews' => $reviews,
            'reviewsTotal' => $reviewsTotal,
            'hasMoreReviews' => $hasMoreReviews,
            'reviewsLimit' => $limit,
            'detailImages' => $detailImages,
            'detailAttributes' => $detailAttributes,
            'detailRating' => $detailRating,
            'detailRatingBars' => $detailRatingBars,
            'detailCommentCounts' => $detailCommentCounts,
            'detailVotes' => $detailVotes,
            'isCommentAuthorized' => $isCommentAuthorized,
            'productUrl' => $productUrl,
            'reviewsUrl' => $reviewsUrl,
            'seoDescription' => $seoDescription,
        ]);
    }

    public function productReviews(Request $request, int $id)
    {
        $product = ProductsLM::getProductId($id);
        if (!$product) {
            abort(404);
        }

        $offset = max(0, (int) $request->query('offset', 0));
        $limit = max(1, min(20, (int) $request->query('limit', 10)));
        $total = product_reviews_count($id);
        $reviews = product_reviews_page($id, $offset, $limit);

        $detailImages = json_decode($product->image_urls ?? '[]', true);
        if (!is_array($detailImages) || count($detailImages) === 0) {
            $detailImages = ['/image/TestProductImg/product-test.png'];
        }

        $currentCommentUser = BuyerUsers::$user ?? null;
        $isCommentAuthorized = !empty($currentCommentUser);
        $currentVoteUserId = $currentCommentUser ? (int) ($currentCommentUser->id ?? 0) : null;
        $hasMore = ($offset + count($reviews)) < $total;

        $html = view('Order._review_items', [
            'reviews' => $reviews,
            'product' => $product,
            'detailImages' => $detailImages,
            'detailCommentCounts' => product_review_comment_counts($id),
            'detailVotes' => product_review_votes($id, $currentVoteUserId),
            'isCommentAuthorized' => $isCommentAuthorized,
            'showPhotos' => false,
        ])->render();

        $nextOffset = $offset + count($reviews);

        return response()->json([
            'html' => $html,
            'hasMore' => $hasMore,
            'total' => $total,
            'offset' => $nextOffset,
            'nextPageUrl' => $hasMore ? '/product/' . $id . '/reviews?offset=' . $nextOffset . '&limit=' . $limit : null,
        ]);
    }

    public function scrollProductsType(Request $request)
    {
        $request->validate([
            'page' => 'nullable|integer',
            'offset' => 'nullable|integer|min:0',
            'limit' => 'nullable|integer|min:1|max:40',
            'product_id' => 'required|integer',
            'type_id' => 'required|integer',
        ]);

        $product_id = $request->input('product_id');
        $type_id = $request->input('type_id');
        if ($request->has('offset')) {
            $limit = max(1, min(40, (int) $request->input('limit', 24)));
            $offset = max(0, (int) $request->input('offset', 0));
        } else {
            $page = max(1, (int) $request->input('page', 1));
            $limit = 8;
            $offset = 7 + ($page - 1) * $limit;
        }

        $products = ProductsLM::getOffsetProductType(
            $product_id,
            $type_id,
            $offset,
            $limit + 1,
        );
        $hasMore = count($products) > $limit;
        if ($hasMore) {
            $products = array_slice($products, 0, $limit);
        }

        if (!$products) {
            return response()->json(['html' => '', 'hasMore' => false]);
        }

        return response()->json([
            'html' => $this->renderProductGridChunk($products, $offset, $request),
            'hasMore' => $hasMore,
            'nextPageUrl' => $hasMore ? '/product/' . $product_id : null,
        ]);
    }

    public function productsSearch(Request $request)
    {
        $request->validate([
            'query' => 'required|string',
        ]);

        $query = $request->input('query');
        $products = ProductsLM::getSearchProducts($query);

        $products_arr = [];
        foreach ($products as $product) {
            $images = json_decode($product->image_urls ?? '[]', true);
            $products_arr[] = [
                'name' => $product->name,
                'url' => product_path($product),
                'image_url' => (is_array($images) && count($images) > 0) ? $images[0] : '/image/TestProductImg/product-test.png',
            ];
        }

        if (!$products_arr) {
            return response()->json([
                'error' => 'product_not_found'
            ]);
        }

        return response()->json($products_arr);
    }

    public function searchResult(Request $request)
    {
        $query = trim((string) $request->input('query', ''));
        $query = SearchHistoryService::normalizeQuery($query);
        if ($query !== '') {
            SearchHistoryService::remember($request, $query);
        }
        $category = 'all';
        $products = $query !== '' ? ProductsLM::getSearchProductsOffset($query, 0, 41) : [];
        $hasMore = count($products) > 40;
        if ($hasMore) {
            $products = array_slice($products, 0, 40);
        }

        return view('Search.result_search', [
            'products' => $products,
            'query' => $query,
            'category' => $category,
            'hasMore' => $hasMore,
            'product_categories' => ProductCategoriesLM::getAllCategories(),
        ]);
    }

    /**
     * Подсказки для поиска в шапке.
     *
     * Пустой query: недавние запросы пользователя + популярные товары.
     * Непустой query: совпадающие недавние запросы + найденные товары.
     */
    public function searchSuggestions(Request $request)
    {
        $query = SearchHistoryService::normalizeQuery((string) $request->input('query', ''));
        $recent = SearchHistoryService::recent($request);
        $popular = [];
        $products = [];

        if ($query === '') {
            try {
                $popular = $this->mapSuggestionsProducts(ProductsLM::getPopularProducts(6));
            } catch (\Throwable $e) {
                // Нет популярных товаров/ошибка выборки — секцию не показываем.
                $popular = [];
            }
        } else {
            $lower = mb_strtolower($query);
            $recent = array_values(array_filter($recent, static function ($item) use ($lower) {
                return mb_stripos((string) $item, $lower) !== false;
            }));
            $recent = array_slice($recent, 0, 3);

            $found = ProductsLM::getSearchProducts($query, 0, 6);
            $products = $this->mapSuggestionsProducts($found);
        }

        return response()->json([
            'query' => $query,
            'recent' => array_values($recent),
            'popular' => $popular,
            'products' => $products,
        ]);
    }

    /**
     * Удаление запроса или всей истории недавних поисков пользователя.
     */
    public function forgetSearchHistory(Request $request)
    {
        $request->validate([
            'query' => 'nullable|string|max:120',
            'all' => 'nullable|boolean',
        ]);

        if ($request->boolean('all')) {
            SearchHistoryService::forget($request, null);
        } else {
            $query = SearchHistoryService::normalizeQuery((string) $request->input('query', ''));
            if ($query !== '') {
                SearchHistoryService::forget($request, $query);
            }
        }

        return response()->json([
            'ok' => true,
            'recent' => SearchHistoryService::recent($request),
        ]);
    }

    /**
     * @param iterable<int, mixed> $products
     * @return array<int, array{name: string, url: string, image_url: string}>
     */
    private function mapSuggestionsProducts(iterable $products): array
    {
        $result = [];
        foreach ($products as $product) {
            $images = json_decode($product->image_urls ?? '[]', true);
            $result[] = [
                'name' => (string) ($product->name ?? ''),
                'url' => product_path($product),
                'image_url' => (is_array($images) && count($images) > 0)
                    ? (string) $images[0]
                    : '/image/TestProductImg/product-test.png',
            ];
        }

        return $result;
    }

    public function scrollSearch(Request $request)
    {
        $request->validate([
            'query' => 'required|string',
            'page' => 'nullable|integer',
            'offset' => 'nullable|integer|min:0',
            'limit' => 'nullable|integer|min:1|max:40',
        ]);

        $query = $request->input('query');
        if ($request->has('offset')) {
            $limit = max(1, min(40, (int) $request->input('limit', 24)));
            $offset = max(0, (int) $request->input('offset', 0));
        } else {
            $page = max(1, (int) $request->input('page', 1));
            $limit = 8;
            $offset = 7 + ($page - 1) * $limit;
        }

        $products = ProductsLM::getSearchProductsOffset($query, $offset, $limit + 1);
        $hasMore = count($products) > $limit;
        if ($hasMore) {
            $products = array_slice($products, 0, $limit);
        }

        if (!$products) {
            return response()->json(['html' => '', 'hasMore' => false]);
        }

        return response()->json([
            'html' => $this->renderProductGridChunk($products, $offset, $request),
            'hasMore' => $hasMore,
            'nextPageUrl' => $hasMore ? '/search?query=' . urlencode($query) : null,
        ]);
    }

    public function categories(Request $request)
    {
        $product_categories = ProductCategoriesLM::getAllCategoriesJoin();

        return response()->json($product_categories);
    }

    public function catalogIndex(Request $request)
    {
        $products = ProductsLM::getOffsetProducts(0, 41);
        $hasMore = count($products) > 40;
        if ($hasMore) {
            $products = array_slice($products, 0, 40);
        }

        return view('Catalog.index', [
            'categories' => ProductCategoriesLM::getAllCategoriesJoin(),
            'product_categories' => ProductCategoriesLM::getAllCategories(),
            'products' => $products,
            'hasMore' => $hasMore,
        ]);
    }

    public function scrollCatalogIndex(Request $request)
    {
        $request->validate([
            'page' => 'nullable|integer',
            'offset' => 'nullable|integer|min:0',
            'limit' => 'nullable|integer|min:1|max:40',
        ]);

        if ($request->has('offset')) {
            $limit = max(1, min(40, (int) $request->input('limit', 24)));
            $offset = max(0, (int) $request->input('offset', 0));
        } else {
            $page = max(1, (int) $request->input('page', 1));
            $limit = 12;
            $offset = 11 + ($page - 1) * $limit;
        }

        $products = ProductsLM::getOffsetProducts($offset, $limit + 1);
        $hasMore = count($products) > $limit;
        if ($hasMore) {
            $products = array_slice($products, 0, $limit);
        }

        if (!$products) {
            return response()->json([
                'html' => '',
                'hasMore' => false,
                'nextPageUrl' => null,
            ]);
        }

        return response()->json([
            'html' => $this->renderProductGridChunk($products, $offset, $request),
            'hasMore' => $hasMore,
            'nextPageUrl' => $hasMore ? '/catalog' : null,
        ]);
    }

    private const COLLECTIONS = [
        'men' => [
            'title' => 'Мужчинам',
            'subtitle' => 'Мужская одежда, обувь, гаджеты и автотовары.',
            'categories' => ['for-car-enthusiasts'],
            'subcategories' => ['muzskaia-odezda', 'muzskaia-obuv'],
        ],
        'women' => [
            'title' => 'Женщинам',
            'subtitle' => 'Женская одежда, обувь и товары для красоты.',
            'categories' => ['beauty-products'],
            'subcategories' => ['zenskaia-odezda', 'zenskaia-obuv'],
        ],
        'children' => [
            'title' => 'Детям',
            'subtitle' => 'Игрушки и детская одежда.',
            'categories' => ['childrens-goods'],
            'subcategories' => [],
        ],
        'school' => [
            'title' => 'Школа',
            'subtitle' => 'Канцтовары и школьные принадлежности.',
            'categories' => ['stationery'],
            'subcategories' => [],
        ],
        'construction' => [
            'title' => 'Стройка',
            'subtitle' => 'Инструменты и отделочные материалы.',
            'categories' => ['construction-and-repair'],
            'subcategories' => [],
        ],
        'gadgets' => [
            'title' => 'Гаджеты',
            'subtitle' => 'Смартфоны, планшеты, наушники и умные колонки.',
            'categories' => ['electronics'],
            'subcategories' => [],
        ],
        'auto' => [
            'title' => 'Автолюбителям',
            'subtitle' => 'Автоаксессуары и автохимия.',
            'categories' => ['for-car-enthusiasts'],
            'subcategories' => [],
        ],
        'gifts' => [
            'title' => 'Подарки',
            'subtitle' => 'Красота, уют для дома и приятные мелочи.',
            'categories' => ['beauty-products', 'home-and-garden', 'childrens-goods'],
            'subcategories' => [],
        ],
    ];

    public function showCollection(Request $request, string $slug)
    {
        if (!isset(self::COLLECTIONS[$slug])) {
            abort(404);
        }

        $collection = self::COLLECTIONS[$slug];
        $collectionCategories = $collection['categories'] ?? [];
        $collectionSubcategories = $collection['subcategories'] ?? [];
        $collectionTypes = $collection['types'] ?? [];
        $products = ProductsLM::getCollectionProducts(
            $collectionCategories,
            $collectionSubcategories,
            $collectionTypes,
            0,
            41
        );
        $hasMore = count($products) > 40;
        if ($hasMore) {
            $products = array_slice($products, 0, 40);
        }
        $totalProducts = ProductsLM::countCollectionProducts(
            $collectionCategories,
            $collectionSubcategories,
            $collectionTypes
        );

        return view('Collections.show', [
            'slug' => $slug,
            'collection' => $collection,
            'products' => $products,
            'hasMore' => $hasMore,
            'totalProducts' => $totalProducts,
        ]);
    }

    public function scrollCollection(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'slug' => 'required|string',
            'offset' => 'nullable|integer|min:0',
            'limit' => 'nullable|integer|min:1|max:40',
        ]);

        $slug = (string) $request->input('slug');
        if (!isset(self::COLLECTIONS[$slug])) {
            return response()->json([
                'html' => '',
                'hasMore' => false,
                'nextPageUrl' => null,
            ]);
        }

        $collection = self::COLLECTIONS[$slug];
        $limit = max(1, min(40, (int) $request->input('limit', 24)));
        $offset = max(0, (int) $request->input('offset', 0));

        $products = ProductsLM::getCollectionProducts(
            $collection['categories'] ?? [],
            $collection['subcategories'] ?? [],
            $collection['types'] ?? [],
            $offset,
            $limit + 1
        );
        $hasMore = count($products) > $limit;
        if ($hasMore) {
            $products = array_slice($products, 0, $limit);
        }

        if (!$products) {
            return response()->json([
                'html' => '',
                'hasMore' => false,
                'nextPageUrl' => null,
            ]);
        }

        return response()->json([
            'html' => $this->renderProductGridChunk($products, $offset, $request),
            'hasMore' => $hasMore,
            'nextPageUrl' => $hasMore ? '/collections/' . rawurlencode($slug) : null,
        ]);
    }

    public function shopsIndex(Request $request)
    {
        if (!config('tmarket.show_shops', false)) {
            abort(404);
        }

        $perPage = 6;
        $totalShops = DB::table('user_shop')->count();
        $totalPages = max(1, (int) ceil($totalShops / $perPage));
        $currentPage = max(1, (int) $request->query('page', 1));
        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $shops = DB::table('user_shop as s')
            ->leftJoin('products as p', function ($join) {
                $join->on('p.shop_id', '=', 's.id')
                    ->where('p.status', 1)
                    ->where('p.deleted_at', 0);
            })
            ->groupBy('s.id', 's.shop_name', 's.description', 's.description_ky')
            ->orderBy('s.id')
            ->forPage($currentPage, $perPage)
            ->get([
                's.id as id',
                's.shop_name as shop_name',
                's.description as description',
                's.description_ky as description_ky',
                DB::raw('COUNT(p.id) as products_count'),
            ]);

        return view('Shops.shops_page', [
            'shops' => $shops,
            'totalShops' => $totalShops,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'canonicalUrl' => $currentPage > 1 ? url('/shops') . '?page=' . $currentPage : url('/shops'),
        ]);
    }

    public function shopShow(Request $request, int $id)
    {
        if (!config('tmarket.show_shops', false)) {
            abort(404);
        }

        $shop = DB::table('user_shop')->where('id', $id)->first();

        if (!$shop) {
            abort(404);
        }

        $sortOptions = [
            'popular' => 'Сначала популярные',
            'new' => 'Новинки',
            'price_asc' => 'Цена ниже',
            'price_desc' => 'Цена выше',
            'rating' => 'По рейтингу',
            'default' => 'По умолчанию',
        ];

        $sort = (string) $request->query('sort', 'popular');
        if (!isset($sortOptions[$sort])) {
            $sort = 'popular';
        }

        $products = $this->shopProductsQuery($id, $sort)->limit(41)->get()->all();
        $hasMore = count($products) > 40;
        if ($hasMore) {
            $products = array_slice($products, 0, 40);
        }
        $totalShopProducts = DB::table('products')
            ->where('shop_id', $id)
            ->where('status', 1)
            ->where('deleted_at', 0)
            ->count();

        return view('Shops.shop_page', [
            'shop' => $shop,
            'products' => $products,
            'hasMore' => $hasMore,
            'filters' => [
                'sort' => $sort,
            ],
            'sortOptions' => $sortOptions,
            'totalShopProducts' => $totalShopProducts,
        ]);
    }

    public function scrollShop(Request $request): \Illuminate\Http\JsonResponse
    {
        if (!config('tmarket.show_shops', false)) {
            abort(404);
        }

        $request->validate([
            'shop_id' => 'required|integer',
            'offset' => 'nullable|integer|min:0',
            'limit' => 'nullable|integer|min:1|max:40',
            'sort' => 'nullable|string|in:popular,new,price_asc,price_desc,rating,default',
        ]);

        $shopId = (int) $request->input('shop_id');
        $sort = (string) $request->input('sort', 'popular');
        if (!in_array($sort, ['popular', 'new', 'price_asc', 'price_desc', 'rating', 'default'], true)) {
            $sort = 'popular';
        }

        $limit = max(1, min(40, (int) $request->input('limit', 24)));
        $offset = max(0, (int) $request->input('offset', 0));

        $products = $this->shopProductsQuery($shopId, $sort)
            ->offset($offset)
            ->limit($limit + 1)
            ->get()
            ->all();

        $hasMore = count($products) > $limit;
        if ($hasMore) {
            $products = array_slice($products, 0, $limit);
        }

        if (!$products) {
            return response()->json([
                'html' => '',
                'hasMore' => false,
                'nextPageUrl' => null,
            ]);
        }

        return response()->json([
            'html' => $this->renderProductGridChunk($products, $offset, $request),
            'hasMore' => $hasMore,
            'nextPageUrl' => $hasMore ? '/shops/' . $shopId . '?sort=' . rawurlencode($sort) : null,
        ]);
    }

    private function shopProductsQuery(int $shopId, string $sort)
    {
        $query = DB::table('products as p')
            ->leftJoin('product_ratings as pr', 'pr.product_id', '=', 'p.id')
            ->leftJoin('product_images as pi', 'pi.product_id', '=', 'p.id')
            ->where('p.shop_id', $shopId)
            ->where('p.status', 1)
            ->where('p.deleted_at', 0)
            ->select([
                'p.*',
                'pi.image_urls as image_urls',
                'pr.rating as rating',
            ]);

        $effectivePrice = 'CASE WHEN p.sale_price IS NOT NULL AND p.sale_price > 0 AND p.sale_price < p.price AND (p.sale_starts_at IS NULL OR p.sale_starts_at <= UNIX_TIMESTAMP()) AND (p.sale_ends_at IS NULL OR p.sale_ends_at >= UNIX_TIMESTAMP()) THEN p.sale_price ELSE p.price END';

        if ($sort === 'new') {
            $query->orderByDesc('p.created_at')->orderByDesc('p.id');
        } elseif ($sort === 'price_asc') {
            $query->orderByRaw($effectivePrice . ' ASC')->orderBy('p.id');
        } elseif ($sort === 'price_desc') {
            $query->orderByRaw($effectivePrice . ' DESC')->orderBy('p.id');
        } elseif ($sort === 'rating') {
            $query->orderByDesc('pr.rating')->orderByDesc('p.id');
        } elseif ($sort === 'default') {
            $query->orderByDesc('p.sort_order')->orderByDesc('p.id');
        } else {
            $sales = DB::table('orders')
                ->selectRaw('product_id, SUM(quantity) as sold_qty')
                ->groupBy('product_id');
            $query->leftJoinSub($sales, 'sales', function ($join) {
                $join->on('sales.product_id', '=', 'p.id');
            })->orderByRaw('COALESCE(sales.sold_qty, 0) DESC')->orderByDesc('p.id');
        }

        return $query;
    }

    public function catalogShow(Request $request, string $categorySlug, ?string $subcategorySlug = null, ?string $typeSlug = null)
    {
        $category = DB::table('product_categories')
            ->where('slug', $categorySlug)
            ->where('status', 1)
            ->first();

        if (!$category) {
            abort(404);
        }

        $subcategory = null;
        $type = null;

        if ($subcategorySlug !== null && $subcategorySlug !== '') {
            $subcategory = DB::table('subcategories')
                ->where('category_id', $category->id)
                ->where('slug', $subcategorySlug)
                ->first();

            if (!$subcategory) {
                abort(404);
            }
        }

        if ($typeSlug !== null && $typeSlug !== '') {
            if (!$subcategory) {
                abort(404);
            }

            $type = DB::table('product_types')
                ->where('subcategory_id', $subcategory->id)
                ->where('slug', $typeSlug)
                ->first();

            if (!$type) {
                abort(404);
            }
        }

        return $this->renderCatalog(
            $request,
            (int) $category->id,
            (int) ($subcategory->id ?? 0),
            (int) ($type->id ?? 0)
        );
    }

    public function catalog(Request $request)
    {
        $rawCategory = $request->input('category');
        $categoryId = is_numeric($rawCategory) ? (int) $rawCategory : 0;

        $legacyFilters = $request->only(['sort', 'min_price', 'max_price']);
        $legacyFilters = array_filter($legacyFilters, static fn ($value) => $value !== null && $value !== '');
        $filterQuery = $legacyFilters ? '?' . http_build_query($legacyFilters) : '';

        if ($rawCategory === null || $rawCategory === '') {
            return redirect('/catalog' . $filterQuery, 301);
        }

        if ($categoryId <= 0) {
            abort(404);
        }

        $category = DB::table('product_categories')->where('id', $categoryId)->first();

        if (!$category) {
            abort(404);
        }

        $path = '/catalog/' . rawurlencode($category->slug ?: (string) $category->id);

        $subcategoryId = is_numeric($request->input('subcategory'))
            ? (int) $request->input('subcategory')
            : 0;
        $typeId = is_numeric($request->input('type'))
            ? (int) $request->input('type')
            : 0;

        if ($subcategoryId) {
            $subcategory = DB::table('subcategories')->where('id', $subcategoryId)->first();
            if ($subcategory) {
                $path .= '/' . rawurlencode($subcategory->slug ?: (string) $subcategory->id);
                if ($typeId) {
                    $type = DB::table('product_types')->where('id', $typeId)->first();
                    if ($type) {
                        $path .= '/' . rawurlencode($type->slug ?: (string) $type->id);
                    }
                }
            }
        }

        return redirect($path . $filterQuery, 301);
    }

    private const CATALOG_SORTS = ['default', 'new', 'price_asc', 'price_desc', 'popular', 'random'];

    private function catalogFiltersFromRequest(Request $request): array
    {
        $sort = (string) $request->input('sort', 'default');
        if (!in_array($sort, self::CATALOG_SORTS, true)) {
            $sort = 'default';
        }

        $parsePrice = static function ($value): ?float {
            if ($value === null || $value === '' || !is_numeric($value)) {
                return null;
            }
            $number = (float) $value;
            if (!is_finite($number)) {
                return null;
            }
            return $number < 0 ? 0.0 : $number;
        };

        $minPrice = $parsePrice($request->input('min_price'));
        $maxPrice = $parsePrice($request->input('max_price'));
        if ($minPrice !== null && $maxPrice !== null && $minPrice > $maxPrice) {
            [$minPrice, $maxPrice] = [$maxPrice, $minPrice];
        }

        $seed = null;
        if ($sort === 'random') {
            $seedInput = $request->input('seed');
            $seed = (is_numeric($seedInput) && (int) $seedInput > 0)
                ? min(2147483647, (int) $seedInput)
                : random_int(1000, 999999999);
        }

        return [
            'sort' => $sort,
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
            'seed' => $seed,
        ];
    }

    private function renderCatalog(Request $request, int $category, int $subcategory = 0, int $type = 0)
    {
        $categories_name = ProductCategoriesLM::getCategoriesName($category, $subcategory, $type);
        $filters = $this->catalogFiltersFromRequest($request);
        $products = ProductsLM::getProductsTypeCatalog($category, $subcategory, $type, 0, 41, $filters);
        $hasMore = count($products) > 40;
        if ($hasMore) {
            $products = array_slice($products, 0, 40);
        }
        $allCategories = ProductCategoriesLM::getAllCategoriesJoin();
        $categoryTree = null;
        foreach ($allCategories as $treeCategory) {
            if ((int) ($treeCategory['id'] ?? 0) === $category) {
                $categoryTree = $treeCategory;
                break;
            }
        }

        $sortOptions = [
            'new' => 'Новинки',
            'price_asc' => 'Цена ниже',
            'price_desc' => 'Цена выше',
            'popular' => 'Популярные (по покупкам)',
            'random' => 'Случайно',
            'default' => 'По умолчанию',
        ];

        return view('Catalog.catalog_page', [
            'products' => $products,
            'category' => $category,
            'subcategory' => $subcategory,
            'type' => $type,
            'categories_breadcrumbs' => $categories_name,
            'canonical_url' => url(end($categories_name)['url'] ?? '/catalog'),
            'product_categories' => ProductCategoriesLM::getAllCategories(),
            'categoryTree' => $categoryTree,
            'allCategories' => $allCategories,
            'filters' => $filters,
            'sortOptions' => $sortOptions,
            'hasMore' => $hasMore,
        ]);
    }

    public function scrollCatalog(Request $request)
    {
        $request->validate([
            'category' => 'required|integer',
            'subcategory' => 'nullable|integer',
            'type' => 'nullable|integer',
            'page' => 'nullable|integer',
            'offset' => 'nullable|integer|min:0',
            'limit' => 'nullable|integer|min:1|max:40',
            'sort' => 'nullable|string|in:default,new,price_asc,price_desc,popular,random',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'seed' => 'nullable|integer|min:1|max:2147483647',
        ]);

        $category = (int) $request->input('category');
        $subcategory = (int) ($request->input('subcategory') ?? 0);
        $type = (int) ($request->input('type') ?? 0);
        if ($request->has('offset')) {
            $limit = max(1, min(40, (int) $request->input('limit', 24)));
            $offset = max(0, (int) $request->input('offset', 0));
        } else {
            $page = max(1, (int) $request->input('page', 1));
            $limit = 8;
            $offset = 7 + ($page - 1) * $limit;
        }

        $filters = $this->catalogFiltersFromRequest($request);
        $products = ProductsLM::getProductsTypeCatalog($category, $subcategory, $type, $offset, $limit + 1, $filters);
        $hasMore = count($products) > $limit;
        if ($hasMore) {
            $products = array_slice($products, 0, $limit);
        }

        if (!$products) {
            return response()->json(['html' => '', 'hasMore' => false]);
        }

        return response()->json([
            'html' => $this->renderProductGridChunk($products, $offset, $request),
            'hasMore' => $hasMore,
            'nextPageUrl' => $hasMore ? '/catalog' : null,
        ]);
    }

    public function productsSearchScroll(Request $request)
    {
        $request->validate([
            'query' => 'required|string',
            'page' => 'required|integer'
        ]);

        $page = (int) $request->input('page');
        $query = $request->input('query');
        $offset = $page * 5;
        $products = ProductsLM::getSearchProducts($query, $offset);

        $products_arr = [];
        foreach ($products as $product) {
            $images = json_decode($product->image_urls ?? '[]', true);
            $products_arr[] = [
                'name' => $product->name,
                'url' => product_path($product),
                'image_url' => (is_array($images) && count($images) > 0) ? $images[0] : '/image/TestProductImg/product-test.png',
            ];
        }

        if (!$products_arr) {
            return response()->json([
                'error' => 'product_not_found'
            ]);
        }

        return response()->json($products_arr);
    }

    private function renderProductGridChunk(array $products, int $offset, Request $request): string
    {
        $allowInlineBanners = $request->is('products/scroll');

        return view('Products.products_next_list', [
            'products' => $products,
            'offset' => $offset,
            'bannersCount' => $request->filled('banners_count') ? max(0, (int) $request->input('banners_count')) : null,
            'bannerOffset' => max(0, (int) $request->input('banner_offset', 0)),
            'showInlineBanners' => $allowInlineBanners && (int) $request->input('inline_banners', 0) === 1,
        ])->render();
    }
}
