<?php

namespace App\Http\Controllers;

use App\Project\Services\ProductApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SellerPanelController extends Controller
{
    public function __construct(private readonly ProductApiService $products)
    {
    }

    public function index(Request $request): View
    {
        $shop = $this->shop($request);
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'in:all,active,blocked,archived'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);
        $status = $filters['status'] ?? 'all';
        $result = $this->products->list((int) $shop->id, [
            'q' => $filters['q'] ?? '',
            'status' => $status,
            'include_deleted' => $status === 'archived',
            'per_page' => 15,
            'page' => $filters['page'] ?? 1,
        ]);
        $base = DB::table('products')->where('shop_id', (int) $shop->id);
        $stats = [
            'all' => (clone $base)->where('deleted_at', 0)->count(),
            'active' => (clone $base)->where('deleted_at', 0)->where('status', 1)->count(),
            'blocked' => (clone $base)->where('deleted_at', 0)->where('status', 0)->count(),
            'archived' => (clone $base)->where('deleted_at', '>', 0)->count(),
            'low_stock' => (clone $base)->where('deleted_at', 0)->where('status', 1)->where('quantity', '<=', 5)->count(),
        ];

        return view('Seller.products.index', [
            'shop' => $shop,
            'products' => $result['items'],
            'meta' => $result['meta'],
            'stats' => $stats,
            'status' => $status,
            'search' => trim((string) ($filters['q'] ?? '')),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->formView($request, null);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedProductInput($request, true);
        $imageUrls = $this->imageUrls($request);
        $this->products->create(
            (int) $this->shop($request)->id,
            $data + ['image_urls' => $imageUrls],
            $request
        );

        return redirect()->route('seller.products.index')->with('seller_success', 'Товар добавлен в каталог.');
    }

    public function edit(Request $request, int $product): View
    {
        $item = $this->products->findOwn((int) $this->shop($request)->id, $product);
        abort_unless($item, 404);

        return $this->formView($request, $item);
    }

    public function update(Request $request, int $product): RedirectResponse
    {
        $shopId = (int) $this->shop($request)->id;
        abort_unless($this->products->findOwn($shopId, $product), 404);

        $data = $this->validatedProductInput($request, false);
        $this->products->update($shopId, $product, $data);

        $imageUrls = $this->imageUrls($request);
        if ($request->hasFile('images') || $imageUrls !== []) {
            $this->products->addImages($shopId, $product, $request->merge(['image_urls' => $imageUrls]));
        }

        return redirect()->route('seller.products.index')->with('seller_success', 'Изменения сохранены.');
    }

    public function toggleStatus(Request $request, int $product): RedirectResponse
    {
        $data = $request->validate(['active' => ['required', 'boolean']]);
        $item = $this->products->setStatus(
            (int) $this->shop($request)->id,
            $product,
            (bool) $data['active']
        );
        abort_unless($item, 404);

        return redirect()->route('seller.products.index', $this->returnFilters($request))
            ->with('seller_success', $data['active'] ? 'Товар снова доступен покупателям.' : 'Товар снят с продажи.');
    }

    public function archive(Request $request, int $product): RedirectResponse
    {
        $item = $this->products->softDelete((int) $this->shop($request)->id, $product);
        abort_unless($item, 404);

        return redirect()->route('seller.products.index', ['status' => 'archived'])
            ->with('seller_success', 'Товар перемещён в архив. Его можно восстановить.');
    }

    public function restore(Request $request, int $product): RedirectResponse
    {
        $item = $this->products->restore((int) $this->shop($request)->id, $product);
        abort_unless($item, 404);

        return redirect()->route('seller.products.index')
            ->with('seller_success', 'Товар восстановлен и снова доступен покупателям.');
    }

    private function formView(Request $request, ?array $product): View
    {
        return view('Seller.products.form', [
            'shop' => $this->shop($request),
            'product' => $product,
            'sellerCategories' => DB::table('product_categories')->where('status', 1)->orderBy('name_ru')->get(),
            'subcategories' => DB::table('subcategories')->orderBy('name')->get(),
            'productTypes' => DB::table('product_types')->orderBy('name')->get(),
        ]);
    }

    private function validatedProductInput(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:20000'],
            'description_ky' => ['nullable', 'string', 'max:20000'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'processing_days' => ['nullable', 'integer', 'between:1,30'],
            'delivery_min_days' => ['required', 'integer', 'between:1,60'],
            'delivery_max_days' => ['required', 'integer', 'between:1,60', 'gte:delivery_min_days'],
            'sale_price' => ['nullable', 'numeric', 'min:0.01', 'lt:price'],
            'sale_starts_at' => ['nullable', 'date'],
            'sale_ends_at' => ['nullable', 'date', 'after_or_equal:sale_starts_at'],
            'category_id' => [
                'required',
                'integer',
                'min:1',
                Rule::exists('product_categories', 'id')->where(fn ($query) => $query->where('status', 1)),
            ],
            'subcategory_id' => ['required', 'integer', 'min:1', 'exists:subcategories,id'],
            'type_id' => ['nullable', 'integer', 'min:0'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['file', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ], [
            'name.required' => 'Укажите название товара.',
            'description.required' => 'Добавьте описание товара.',
            'price.required' => 'Укажите цену товара.',
            'price.min' => 'Цена должна быть больше нуля.',
            'quantity.required' => 'Укажите остаток товара.',
            'delivery_min_days.required' => 'Укажите минимальный срок доставки.',
            'delivery_min_days.between' => 'Минимальный срок доставки должен быть от 1 до 60 дней.',
            'delivery_max_days.required' => 'Укажите максимальный срок доставки.',
            'delivery_max_days.between' => 'Максимальный срок доставки должен быть от 1 до 60 дней.',
            'delivery_max_days.gte' => 'Максимальный срок доставки не может быть меньше минимального.',
            'category_id.required' => 'Выберите категорию.',
            'subcategory_id.required' => 'Выберите подкатегорию.',
            'images.*.mimes' => 'Загрузите изображение JPG, PNG, WEBP или GIF.',
            'images.*.max' => 'Размер одного изображения не должен превышать 5 МБ.',
            'image_url.url' => 'Введите полную ссылку, начиная с https://.',
        ]);
        $subcategory = DB::table('subcategories')->where('id', (int) $data['subcategory_id'])->first();
        if (!$subcategory || (int) $subcategory->category_id !== (int) $data['category_id']) {
            throw ValidationException::withMessages([
                'subcategory_id' => 'Выберите подкатегорию из выбранной категории.',
            ]);
        }

        $typeId = (int) ($data['type_id'] ?? 0);
        if ($typeId > 0) {
            $type = DB::table('product_types')->where('id', $typeId)->first();
            if (!$type || (int) $type->subcategory_id !== (int) $data['subcategory_id']) {
                throw ValidationException::withMessages([
                    'type_id' => 'Выберите тип товара из выбранной подкатегории.',
                ]);
            }
        }
        $data['type_id'] = $typeId;

        if ($creating && !$request->hasFile('images') && trim((string) ($data['image_url'] ?? '')) === '') {
            throw ValidationException::withMessages([
                'images' => 'Добавьте хотя бы одно фото товара.',
            ]);
        }

        if (isset($data['sale_price']) && (float) $data['sale_price'] >= (float) $data['price']) {
            throw ValidationException::withMessages([
                'sale_price' => 'Акционная цена должна быть ниже обычной цены.',
            ]);
        }

        foreach (['sale_starts_at', 'sale_ends_at'] as $dateField) {
            $data[$dateField] = !empty($data[$dateField]) ? Carbon::parse($data[$dateField])->timestamp : null;
        }
        $data['processing_days'] = !empty($data['processing_days']) ? (int) $data['processing_days'] : null;
        $data['delivery_min_days'] = (int) $data['delivery_min_days'];
        $data['delivery_max_days'] = (int) $data['delivery_max_days'];
        $data['sale_price'] = !empty($data['sale_price']) ? (float) $data['sale_price'] : null;

        unset($data['image_url']);
        return $data;
    }

    private function imageUrls(Request $request): array
    {
        $url = trim((string) $request->input('image_url', ''));
        if ($url !== '') {
            Validator::make(['image_url' => $url], [
                'image_url' => ['url', 'max:500'],
            ], [
                'image_url.url' => 'Введите полную ссылку, начиная с https://.',
            ])->validate();
        }

        return $url === '' ? [] : [$url];
    }

    private function returnFilters(Request $request): array
    {
        return array_filter([
            'status' => $request->input('status'),
            'q' => $request->input('q'),
            'page' => $request->input('page'),
        ], static fn ($value) => $value !== null && $value !== '');
    }

    private function shop(Request $request): object
    {
        return $request->attributes->get('seller_shop');
    }
}
