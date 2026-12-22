<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Contracts\View\View;

class BusinessPagesController extends Controller
{
    public function process(): View
    {
        return view('pages.process');
    }

    public function deliveryAreas(): View
    {
        return view('pages.delivery-areas', [
            'companyProfile' => CompanyProfile::query()->firstOrFail(),
        ]);
    }
}
