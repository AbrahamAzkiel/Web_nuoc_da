<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.about', [
            'companyProfile' => CompanyProfile::query()->firstOrFail(),
        ]);
    }
}
