<?php

namespace App\Http\Controllers;

use App\Http\Requests\Api\V1\StoreBannerRequest;
use App\Http\Requests\Api\V1\UpdateBannerRequest;
use App\Project\Services\BannerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerBannerController extends Controller
{
    public function __construct(private readonly BannerService $banners)
    {
    }

    public function index(Request $request): View
    {
        $placement = (string) $request->query('placement', '');
        if (!in_array($placement, BannerService::PLACEMENTS, true)) {
            $placement = '';
        }
        $rows = $this->banners->all($placement);

        $counts = [
            'all' => count($this->banners->all()),
            'main' => count($this->banners->all('main')),
            'inline' => count($this->banners->all('inline')),
        ];

        return view('Seller.banners.index', [
            'shop' => $this->shop($request),
            'banners' => $rows,
            'placement' => $placement,
            'counts' => $counts,
        ]);
    }

    public function create(Request $request): View
    {
        $placement = (string) $request->query('placement', 'main');
        if (!in_array($placement, BannerService::PLACEMENTS, true)) {
            $placement = 'main';
        }

        return $this->formView($request, null, $placement);
    }

    public function store(StoreBannerRequest $request): RedirectResponse
    {
        $data = $this->applyUploads($request, $request->validated());
        $this->banners->create($data);

        return redirect()->route('seller.banners.index')
            ->with('seller_success', 'Баннер добавлен.');
    }

    public function edit(Request $request, int $banner): View
    {
        $item = $this->banners->find($banner);
        abort_unless($item, 404);

        return $this->formView($request, $item, (string) $item['placement']);
    }

    public function update(UpdateBannerRequest $request, int $banner): RedirectResponse
    {
        $existing = $this->banners->find($banner);
        abort_unless($existing, 404);

        $data = $this->applyUploads($request, $request->validated(), $existing);
        if ($data === []) {
            $data['updated_at'] = now();
        }
        $updated = $this->banners->update($banner, $data);
        abort_unless($updated, 404);

        return redirect()->route('seller.banners.index', ['placement' => $updated['placement']])
            ->with('seller_success', 'Баннер обновлён.');
    }

    public function destroy(int $banner): RedirectResponse
    {
        $existing = $this->banners->find($banner);
        abort_unless($existing, 404);
        $this->banners->delete($banner);

        return redirect()->route('seller.banners.index', ['placement' => $existing['placement']])
            ->with('seller_success', 'Баннер удалён.');
    }

    private function formView(Request $request, ?array $banner, string $placement): View
    {
        return view('Seller.banners.form', [
            'shop' => $this->shop($request),
            'banner' => $banner,
            'placement' => $placement,
            'themes' => BannerService::THEMES,
            'templates' => BannerService::MAIN_TEMPLATES,
            'icons' => BannerService::ICONS,
        ]);
    }

    private function applyUploads(Request $request, array $data, ?array $existing = null): array
    {
        foreach (['image_desktop', 'image_mobile'] as $field) {
            $file = $request->file($field . '_file');
            if ($file) {
                $path = $this->banners->storeUploadedImage($file);
                if ($path !== null) {
                    $data[$field] = $path;
                }
            }
            if ($request->boolean('remove_' . $field)) {
                $data[$field] = null;
            }
        }

        return $data;
    }

    private function shop(Request $request): object
    {
        $shop = $request->attributes->get('seller_shop');

        return is_object($shop) ? $shop : (object) ['shop_name' => 'T-MARKET'];
    }
}
