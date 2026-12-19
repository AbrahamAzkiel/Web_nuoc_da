<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Contracts\View\View;

class ContactController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.contact', [
            'companyProfile' => CompanyProfile::query()->firstOrFail(),
        ]);
    }
}
