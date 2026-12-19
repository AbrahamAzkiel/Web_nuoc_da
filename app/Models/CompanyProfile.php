<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'name',
        'tagline',
        'introduction',
        'about',
        'address',
        'phone',
        'email',
        'website',
        'tax_code',
    ];
}
