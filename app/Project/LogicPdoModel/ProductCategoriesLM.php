<?php


namespace App\Project\LogicPdoModel;

use App\Project\Connectors\PdoConnector;
use App\Project\Models\BuyerUsers;
use App\Project\Models\ProductCategories;

/**
 * @DESC Validates email unique in users table
 */
class ProductCategoriesLM
{
    /**
     * @param string $email
     * @return array|null
     * @throws \Exception
     */
    public static function getAllCategoriesJoin()
    {
        $build = ProductCategories::newQueryBuilder()
            ->select([
                '*',
                'pt.id as product_type_id',
                'pt.subcategory_id as subcategory_id',
                'pt.name as product_type_name',
                's.id as subcategories_id',
                's.category_id as sub_category_id',
                's.name as subcategories_name',
            ])
            ->leftJoin('subcategories s')
            ->on([
                's.category_id = id'
            ])
            ->leftJoin('product_types pt')
            ->on([
                'pt.subcategory_id = s.id'
            ])->where([
                'status =' . 1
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

            if (!in_array($product_category->id, $category_ids, true)) {
                $category_ids[] = $product_category->id;
                $categories[] = [
                    "id" => $product_category->id,
                    "name" => $product_category->name_ru,
                    "svg" => $product_category->svg,
                    'subcategories' => []
                ];
            }

            if (!in_array($product_category->subcategories_id, $subcategory_ids, true)) {
                $subcategory_ids[] = $product_category->subcategories_id;
                $subcategories[] = [
                    "id" => $product_category->subcategories_id,
                    "name" => $product_category->subcategories_name,
                    "sub_category_id" => $product_category->id, // id категории
                ];
            }

            if (!in_array($product_category->product_type_id, $product_type_ids, true)) {
                $product_type_ids[] = $product_category->product_type_id;
                $product_types[] = [
                    "id" => $product_category->product_type_id,
                    "name" => $product_category->product_type_name,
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
                            "name" => $type['name']
                        ];
                    }
                }
            }
        }

//        Log:
//        info('Email:', [$categories]);

        return $categories;
    }

    public static function getAllCategories()
    {
        $build = ProductCategories::newQueryBuilder()->select();

        return PdoConnector::execute($build) ?? [];
    }

    public static function getCategoriesName($product_categories_id, $subcategories_id, $type_id)
    {
        $build = ProductCategories::newQueryBuilder();

        if ($type_id && $subcategories_id) {
            $build->select([
                '*',
                'pt.name as type_name',
                'pt.id as type_id',
                's.name as sub_name',
                's.id as sub_id',
            ]);
        }

        if ($subcategories_id && !$type_id) {
            $build->select([
                '*',
                's.name as sub_name',
                's.id as sub_id',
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
                    'pt.id =' . $type_id
                ]);
        }

        if ($subcategories_id) {
            $build
                ->leftJoin('subcategories s')
                ->on([
                    's.id = ' . $subcategories_id
                ]);
        }

        $build
            ->where([
                'id =' . $product_categories_id,
            ]);

        $categories = PdoConnector::execute($build)[0] ?? [];
        $link_id = $categories->id ? "category=$categories->id" : "";
        $link_sub_id = $categories->sub_id ? "&subcategory=$categories->sub_id" : "";

        $categories_array = [
            [
                'id' => $categories->id,
                'name' => $categories->name,
                'link' => $link_id,
            ]
        ];

        if ($categories->sub_id ?? false){
            $categories_array[] = [
                'id' => $categories->sub_id ?? false,
                'name' => $categories->sub_name ?? false,
                'link' => $link_id . $link_sub_id,
            ];
        }

        if ($categories->type_id ?? false){
            $categories_array[] =  [
                'id' => $categories->type_id ?? false,
                'name' => $categories->type_name ?? false,
                'link' => $link_id . $link_sub_id,
            ];
        }



        return $categories_array;
    }


}
