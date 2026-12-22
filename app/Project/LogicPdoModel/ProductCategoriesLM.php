<?php


namespace App\Project\LogicPdoModel;

use App\Project\Connectors\PdoConnector;
use App\Project\Models\BuyerUsers;
use App\Project\Models\ProductCategories;
use App\Project\Services\Translator;

/**
 * @DESC Validates email unique in users table
 */
class ProductCategoriesLM
{
    private static function loc(?string $ru, ?string $ky): string
    {
        $ru = (string) $ru;
        $ky = trim((string) $ky);
        if (Translator::isKyrgyz() && $ky !== '') {
            return $ky;
        }
        return $ru;
    }

    public static function getAllCategoriesJoin()
    {
        $build = ProductCategories::newQueryBuilder()
            ->select([
                '*',
                'pt.id as product_type_id',
                'pt.subcategory_id as subcategory_id',
                'pt.name as product_type_name',
                'pt.name_ky as product_type_name_ky',
                'pt.slug as product_type_slug',
                's.id as subcategories_id',
                's.category_id as sub_category_id',
                's.name as subcategories_name',
                's.name_ky as subcategories_name_ky',
                's.slug as subcategory_slug',
            ])
            ->leftJoin('subcategories s')
            ->on([
                's.category_id = id'
            ])
            ->leftJoin('product_types pt')
            ->on([
                'pt.subcategory_id = s.id'
            ])->where([
                'status = ?' => 1
            ]);

        $product_categories = PdoConnector::execute($build) ?? [];

        if (!$product_categories) {
            return [];
        }

        $categories = [];
        $subcategories = [];
        $product_types = [];
        $subcategory_ids = [];
        $product_type_ids = [];
        $category_ids = [];

        foreach ($product_categories as $product_category) {
            $categorySlug = $product_category->slug ?? '';

            if (!in_array($product_category->id, $category_ids, true)) {
                $category_ids[] = $product_category->id;
                $categories[] = [
                    "id" => $product_category->id,
                    "name" => self::loc($product_category->name_ru ?: $product_category->name, $product_category->name_ky ?? null),
                    "slug" => $categorySlug,
                    "url" => '/catalog/' . rawurlencode($categorySlug),
                    "svg" => $product_category->svg,
                    'subcategories' => []
                ];
            }

            if (!in_array($product_category->subcategories_id, $subcategory_ids, true)) {
                $subcategory_ids[] = $product_category->subcategories_id;
                $subSlug = $product_category->subcategory_slug ?? '';
                $subcategories[] = [
                    "id" => $product_category->subcategories_id,
                    "name" => self::loc($product_category->subcategories_name, $product_category->subcategories_name_ky ?? null),
                    "slug" => $subSlug,
                    "url" => '/catalog/' . rawurlencode($categorySlug) . '/' . rawurlencode($subSlug),
                    "sub_category_id" => $product_category->id, // id категории
                ];
            }

            if (!in_array($product_category->product_type_id, $product_type_ids, true)) {
                $product_type_ids[] = $product_category->product_type_id;
                $subSlug = $product_category->subcategory_slug ?? '';
                $typeSlug = $product_category->product_type_slug ?? '';
                $product_types[] = [
                    "id" => $product_category->product_type_id,
                    "name" => self::loc($product_category->product_type_name, $product_category->product_type_name_ky ?? null),
                    "slug" => $typeSlug,
                    "url" => '/catalog/' . rawurlencode($categorySlug) . '/' . rawurlencode($subSlug) . '/' . rawurlencode($typeSlug),
                    "sub_category_id" => $product_category->subcategories_id, // id подкатегории
                ];
            }
        }

        foreach ($categories as $key => $category) {
            foreach ($subcategories as $subcategory) {
                if ($category['id'] == $subcategory['sub_category_id']) {
                    $categories[$key]['subcategories'][] = [
                        'id' => $subcategory['id'],
                        'name' => $subcategory['name'],
                        'slug' => $subcategory['slug'],
                        'url' => $subcategory['url'],
                        'types' => []
                    ];
                }
            }
        }

        foreach ($categories as $key => $category) {
            foreach ($category["subcategories"] as $key_sup => $subcategory) {
                foreach ($product_types as $type) {
                    if ($subcategory['id'] == $type['sub_category_id']) {
                        $categories[$key]["subcategories"][$key_sup]["types"][] = [
                            "id" => $type["id"],
                            "name" => $type['name'],
                            "slug" => $type['slug'],
                            "url" => $type['url'],
                        ];
                    }
                }
            }
        }

        return $categories;
    }

    public static function getAllCategories()
    {
        $build = ProductCategories::newQueryBuilder()->select();
        $rows = PdoConnector::execute($build) ?? [];
        if (Translator::isKyrgyz()) {
            foreach ($rows as $row) {
                $ky = trim((string) ($row->name_ky ?? ''));
                if ($ky !== '') {
                    $row->name = $ky;
                }
            }
        }
        return $rows;
    }

    public static function getCategoriesName($product_categories_id, $subcategories_id, $type_id)
    {
        $build = ProductCategories::newQueryBuilder();

        if ($type_id && $subcategories_id) {
            $build->select([
                '*',
                'pt.name as type_name',
                'pt.name_ky as type_name_ky',
                'pt.id as type_id',
                'pt.slug as type_slug',
                's.name as sub_name',
                's.name_ky as sub_name_ky',
                's.id as sub_id',
                's.slug as sub_slug',
            ]);
        }

        if ($subcategories_id && !$type_id) {
            $build->select([
                '*',
                's.name as sub_name',
                's.name_ky as sub_name_ky',
                's.id as sub_id',
                's.slug as sub_slug',
            ]);
        }

        if (!$subcategories_id) {
            $build->select([
                '*'
            ]);
        }

        if ($type_id) {
            $build
                ->leftJoin('product_types pt')
                ->on([
                    'pt.id = ?' => $type_id
                ]);
        }

        if ($subcategories_id) {
            $build
                ->leftJoin('subcategories s')
                ->on([
                    's.id = ?' => $subcategories_id
                ]);
        }

        $build
            ->where([
                'id = ?' => $product_categories_id,
            ]);

        $categories = PdoConnector::execute($build)[0] ?? null;

        if (!$categories) {
            return [];
        }

        $categorySlug = $categories->slug ?? '';
        $link_id = "category=$categories->id";
        $link_sub_id = ($categories->sub_id ?? false) ? "&subcategory=$categories->sub_id" : "";

        $categories_array = [
            [
                'id' => $categories->id,
                'name' => self::loc($categories->name_ru ?: $categories->name, $categories->name_ky ?? null),
                'link' => $link_id,
                'slug' => $categorySlug,
                'url' => $categorySlug ? '/catalog/' . rawurlencode($categorySlug) : '/products/catalog?' . $link_id,
            ]
        ];

        if ($categories->sub_id ?? false) {
            $subSlug = $categories->sub_slug ?? '';
            $categories_array[] = [
                'id' => $categories->sub_id ?? false,
                'name' => self::loc($categories->sub_name ?? '', $categories->sub_name_ky ?? null),
                'link' => $link_id . $link_sub_id,
                'slug' => $subSlug,
                'url' => $categorySlug
                    ? '/catalog/' . rawurlencode($categorySlug) . '/' . rawurlencode($subSlug)
                    : '/products/catalog?' . $link_id . $link_sub_id,
            ];
        }

        if ($categories->type_id ?? false) {
            $subSlug = $categories->sub_slug ?? '';
            $typeSlug = $categories->type_slug ?? '';
            $categories_array[] = [
                'id' => $categories->type_id ?? false,
                'name' => self::loc($categories->type_name ?? '', $categories->type_name_ky ?? null),
                'link' => $link_id . $link_sub_id,
                'slug' => $typeSlug,
                'url' => $categorySlug
                    ? '/catalog/' . rawurlencode($categorySlug) . '/' . rawurlencode($subSlug) . '/' . rawurlencode($typeSlug)
                    : '/products/catalog?' . $link_id . $link_sub_id,
            ];
        }

        return $categories_array;
    }
}
