<?php

namespace App\Http\Controllers;

use App\Project\Services\CabinetService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CabinetController extends Controller
{
    public function renderCabinet(Request $request, string $activeTab = 'orders'): View
    {
        return view('User.cabinet', CabinetService::build($request, $activeTab));
    }
}
