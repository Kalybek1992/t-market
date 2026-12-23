<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = DB::table('product_categories')
            ->where('status', 1)
            ->orderBy('id')
            ->get();

        $subcategories = DB::table('subcategories')
            ->orderBy('id')
            ->get()
            ->groupBy('category_id');

        $types = DB::table('product_types')
            ->orderBy('id')
            ->get()
            ->groupBy('subcategory_id');

        $data = [];
        foreach ($categories as $category) {
            $categorySubcategories = [];
            foreach (($subcategories[(int) $category->id] ?? collect()) as $subcategory) {
                $categoryTypes = [];
                foreach (($types[(int) $subcategory->id] ?? collect()) as $type) {
                    $categoryTypes[] = [
                        'id' => (int) $type->id,
                        'name' => (string) $type->name,
                        'name_ky' => $type->name_ky ?? null,
                        'slug' => $type->slug ?? null,
                    ];
                }
                $categorySubcategories[] = [
                    'id' => (int) $subcategory->id,
                    'name' => (string) $subcategory->name,
                    'name_ky' => $subcategory->name_ky ?? null,
                    'slug' => $subcategory->slug ?? null,
                    'types' => $categoryTypes,
                ];
            }
            $data[] = [
                'id' => (int) $category->id,
                'name' => (string) $category->name,
                'name_ru' => $category->name_ru ?? null,
                'name_ky' => $category->name_ky ?? null,
                'slug' => $category->slug ?? null,
                'subcategories' => $categorySubcategories,
            ];
        }

        return response()->json(['data' => $data]);
    }
}
