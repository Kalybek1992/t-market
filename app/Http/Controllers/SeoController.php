<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class SeoController extends Controller
{
    public function sitemap()
    {
        $today = date('Y-m-d');
        $urls = [
            ['loc' => url('/'), 'lastmod' => $today],
            ['loc' => url('/catalog'), 'lastmod' => $today],
            ['loc' => url('/about'), 'lastmod' => $today],
            ['loc' => url('/support'), 'lastmod' => $today],
            ['loc' => url('/delivery'), 'lastmod' => $today],
            ['loc' => url('/privacy'), 'lastmod' => $today],
            ['loc' => url('/terms'), 'lastmod' => $today],
        ];

        $categories = DB::table('product_categories')->where('status', 1)->orderBy('id')->get();
        foreach ($categories as $category) {
            $categorySlug = $category->slug ?: (string) $category->id;
            $urls[] = ['loc' => url('/catalog/' . rawurlencode($categorySlug)), 'lastmod' => $today];

            $subcategories = DB::table('subcategories')->where('category_id', $category->id)->orderBy('id')->get();
            foreach ($subcategories as $subcategory) {
                $subcategorySlug = $subcategory->slug ?: (string) $subcategory->id;
                $urls[] = [
                    'loc' => url('/catalog/' . rawurlencode($categorySlug) . '/' . rawurlencode($subcategorySlug)),
                    'lastmod' => $today,
                ];

                $types = DB::table('product_types')->where('subcategory_id', $subcategory->id)->orderBy('id')->get();
                foreach ($types as $type) {
                    $typeSlug = $type->slug ?: (string) $type->id;
                    $urls[] = [
                        'loc' => url('/catalog/' . rawurlencode($categorySlug) . '/' . rawurlencode($subcategorySlug) . '/' . rawurlencode($typeSlug)),
                        'lastmod' => $today,
                    ];
                }
            }
        }

        if (config('tmarket.show_shops', false)) {
            $shops = DB::table('user_shop')->orderBy('id')->get();
            foreach ($shops as $shop) {
                $urls[] = ['loc' => url('/shops/' . $shop->id), 'lastmod' => $today];
            }
        }

        foreach (['men', 'women', 'children', 'school', 'construction', 'gadgets', 'auto', 'gifts'] as $collectionSlug) {
            $urls[] = ['loc' => url('/collections/' . $collectionSlug), 'lastmod' => $today];
        }

        $products = DB::table('products')->select(['id', 'slug', 'created_at'])->orderBy('id')->get();
        foreach ($products as $product) {
            $urls[] = [
                'loc' => url(product_path($product)),
                'lastmod' => $product->created_at ? date('Y-m-d', (int) $product->created_at) : $today,
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $item) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            $xml .= '    <lastmod>' . $item['lastmod'] . "</lastmod>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /profile',
            'Disallow: /orders',
            'Disallow: /favorites',
            'Disallow: /user/',
            'Disallow: /registration/',
            'Disallow: /support/supportMessage',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
            '',
        ];

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
