<?php

namespace App\Http\Controllers;

use App\Base\Core\Logger;
use App\Project\LogicPdoModel\ProductCategoriesLM;
use App\Project\LogicPdoModel\ProductsLM;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function products(Request $request)
    {
        if ($request->ajax()) {
            $limit = 30;

            $page = $request->input('page');
            $next_page_url = '/products/scroll?page=' . ($page + 1);
            $offset = $page * $limit;
            $products = ProductsLM::getOffsetProducts($offset, $limit);

            if ($products) {
                return response()->json([
                    'html' => view('Products.products_next_list',
                        [
                            'products' => $products
                        ]
                    )->render(),
                    'nextPageUrl' => $next_page_url,
                ]);
            }
            return response()->json();
        }

        ProductsLM::updateRandSortProducts();
        $products = ProductsLM::getOffsetProducts();


        return view('home_page', [
            'products' => $products,
            'product_categories' => ProductCategoriesLM::getAllCategories()
        ]);
    }


    public function productOrderPage(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $product_id = $request->input('product_id');
        $basket_id = $_COOKIE['basket'] ?? null;
        $basket = false;

        // Логика работы с $basket_id
        if ($basket_id) {
            $product = ProductsLM::getProductBasketsId($product_id, $basket_id);
            if ($product->cart_items ?? false) {
                $basket = true;
            }
        } else {
            $product = ProductsLM::getProductId($product_id);
        }


        if (!$product) {
            return response()->json([
                'error' => 'product_not_found'
            ], 404);
        }

        ProductsLM::updateRandSortProducts();
        $products = ProductsLM::getOffsetProductType(
            $product->id,
            $product->type_id,
        );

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
            'categories_breadcrumbs' => $categories_name,
        ]);

    }

    public function scrollProductsType(Request $request)
    {
        $request->validate([
            'page' => 'required|integer',
            'product_id' => 'required|integer',
            'type_id' => 'required|integer',
        ]);

        $page = $request->input('page');
        $product_id = $request->input('product_id');
        $type_id = $request->input('type_id');
        $next_page_url = '/products/scroll?page=' . ($page + 1);
        $offset = $page * 8;

        $products = ProductsLM::getOffsetProductType(
            $product_id,
            $type_id,
            $offset,
        );

        if (!$products) {
            return response()->json();
        }

        return response()->json([
            'html' => view('Products.products_next_list',
                [
                    'products' => $products
                ]
            )->render(),
            'nextPageUrl' => $next_page_url,
        ]);

    }

    public function productsSearch(Request $request)
    {
        $request->validate([
            'query' => 'required|string',
        ]);

        $query= $request->input('query');
        $products = ProductsLM::getSearchProducts($query);

        $products_arr = [];
        foreach ($products as $product) {
            $products_arr[] = [
                'name' => $product->name,
                'url' => '/product/productOrderPage?product_id=' . $product->id,
            ];
        }


        if (!$products_arr){
            return response()->json([
                'error' => 'product_not_found'
            ]);
        }

        //Log:
        //info('Webhook:', [$request]);

        return response()->json($products_arr);
    }

    public function searchResult(Request $request)
    {
        $request->validate([
            'query' => 'required|string',
        ]);

        $query = $request->input('query');
        $category = 'убрать патом!';

        $products = ProductsLM::getSearchProducts($query);

        //Log:
        //info('Email:', [$query, $category]);

        return view('Search.result_search', [
            'products' => $products,
            'query' => $query,
            'category' => $category,
        ]);
    }

    public function scrollSearch(Request $request)
    {
        $request->validate([
            'query' => 'required|string',
            'page' => 'required|integer',
        ]);

        $query = $request->input('query');
        $page = $request->input('page');

        $next_page_url = '/products/scroll?page=' . ($page + 1);
        $offset = $page * 8;

        $products = ProductsLM::getSearchProductsOffset($query, $offset);

        if (!$products) {
            return response()->json();
        }

        return response()->json([
            'html' => view('Products.products_next_list',
                [
                    'products' => $products
                ]
            )->render(),
            'nextPageUrl' => $next_page_url,
        ]);
    }


    public function categories(Request $request)
    {
        $product_categories = ProductCategoriesLM::getAllCategoriesJoin();

//        Log:
//        info('Email:', [$product_categories]);


        return response()->json($product_categories);

    }


    public function catalog(Request $request)
    {
        $request->validate([
            'category' => 'required|integer',
            'subcategory' => 'nullable|integer',
            'type' => 'nullable|integer'
        ]);

        $category = $request->input('category');
        $subcategory = $request->input('subcategory') ?? 0;
        $type = $request->input('type') ?? 0;

        $categories_name = ProductCategoriesLM::getCategoriesName($category, $subcategory, $type);
        $products = ProductsLM::getProductsTypeCatalog($category, $subcategory, $type);


        return view('Catalog.catalog_page', [
            'products' => $products,
            'category' => $category,
            'subcategory' => $subcategory,
            'type' => $type,
            'categories' => $categories_name,
            'product_categories' => ProductCategoriesLM::getAllCategories()
        ]);
    }

    public function scrollCatalog(Request $request)
    {
        $request->validate([
            'category' => 'required|integer',
            'subcategory' => 'required|integer',
            'type' => 'required|integer',
            'page' => 'required|integer'
        ]);

        $page = $request->input('page');
        $category = $request->input('category');
        $subcategory = $request->input('subcategory');
        $type = $request->input('type');

        $next_page_url = '/products/scroll?page=' . ($page + 1);
        $offset = $page * 8;


        $products = ProductsLM::getProductsTypeCatalog($category, $subcategory, $type, $offset);

        if (!$products) {
            return response()->json();
        }

        return response()->json([
            'html' => view('Products.products_next_list',
                [
                    'products' => $products
                ]
            )->render(),
            'nextPageUrl' => $next_page_url,
        ]);
    }

    public function productsSearchScroll(Request $request)
    {
        $request->validate([
            'query' => 'required|string',
            'page' => 'required|integer'
        ]);

        $page = $request->input('page');
        $query = $request->input('query');
        $offset = $page * 5;
        $products = ProductsLM::getSearchProducts($query, $offset);

        $products_arr = [];
        foreach ($products as $product) {
            $products_arr[] = [
                'name' => $product->name,
                'url' => '/product/productOrderPage?product_id=' . $product->id,
            ];
        }

        //Log:
        //info('Email:', [$query, $products_arr]);

        if (!$products_arr){
            return response()->json([
                'error' => 'product_not_found'
            ]);
        }

        return response()->json($products_arr);
    }

}
