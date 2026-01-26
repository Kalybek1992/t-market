<?php

namespace App\Http\Controllers;

use App\Project\LogicPdoModel\ProductAttributesLM;
use App\Project\LogicPdoModel\ProductCategoriesLM;
use App\Project\LogicPdoModel\ProductImagesLM;
use App\Project\LogicPdoModel\ProductRatingsLM;
use App\Project\LogicPdoModel\ProductsLM;
use App\Project\LogicPdoModel\ProductVideosLM;
use App\Project\Models\ProductAttributes;
use App\Project\Models\ProductImages;
use App\Project\Models\ProductRatings;
use App\Project\Models\UserShop;
use Illuminate\Http\Request;

class ProductsShopController extends Controller
{
    public function addProductPage(Request $request)
    {
        return view('Shop.add_new_product', [
            'user_shop' => UserShop::$user_shop,
        ]);
    }

    public function addProduct(Request $request)
    {
        $product_name = $request->input('productName');
        $product_description = $request->input('productDescription');
        $product_price = $request->input('productPrice');
        $product_quantity = $request->input('productQuantity');
        $product_rating = $request->input('productRating');
        $category1 = $request->input('category1');
        $category2 = $request->input('category2');
        $category3 = $request->input('category3');
        $attributes = $request->input('attributes') ?? null;
        $images = $request->file('images');
        $video = $request->file('video');
        $created_at = time();
        $saved_images = [];
        $saved_video = null;
        Log:
        info('Email:', [$request->file()]);


        if (!empty($images)) {
            foreach ($images as $image) {
                $path = $image->store('file-products', 'public');
                $saved_images[] = 'https://kosolove.ru/storage/' . $path;
            }
        }

        if (!empty($video)) {
            $extension = $video->getClientOriginalExtension();
            $filename = uniqid() . '.' . $extension;
            $path = $video->storeAs('file-products', $filename, 'public');
            $saved_video = 'https://kosolove.ru/storage/' . $path;
        }

        $products_id_max = ProductsLM::getProductsIdMax();

        if (!$products_id_max){
            return response()->json(['error' => 'add_error'], 404);
        }

        $products_id_max = $products_id_max->id + 1;

        ProductsLM::setNewProduct([
            'id' => $products_id_max,
            'name' => $product_name,
            'description' => $product_description,
            'quantity' => $product_quantity,
            'shop_id' => UserShop::$user_shop->id,
            'type_id' => $category1,
            'subcategories' => $category2,
            'types' => $category3 ?? 0,
            'price' => $product_price,
            'created_at' => $created_at
        ]);


        $transformed_attributes = [];
        if ($attributes){
            $decoded_outer = json_decode($attributes, true);
            foreach ($decoded_outer as $attribute) {
                foreach ($attribute as $key => $value) {
                    if (str_contains($value, '-')) {
                        $value = explode('-', $value);
                    }
                    $transformed_attributes[$key] = $value;
                }
            }
        }

        if ($saved_video){
          ProductVideosLM::setProductVideo([
                'product_id' => $products_id_max,
                'video_url' => $saved_video,
            ]);

        }

        ProductRatingsLM::setNewRatings([
            'product_id' => $products_id_max,
            'rating' => $product_rating,
        ]);

        ProductImagesLM::setNewimages([
            'product_id' => $products_id_max,
            'image_urls' => json_encode($saved_images),
        ]);

        if ($transformed_attributes){
            ProductAttributesLM::setNewAttributes([
                'product_id' => $products_id_max,
                'attributes' => json_encode($transformed_attributes, JSON_UNESCAPED_UNICODE),
            ]);
        }

        return response()->json([
            'success' => 'ок',
            'product_id' => $products_id_max,
        ]);
    }
}
