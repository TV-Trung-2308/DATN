<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $casts = [
        'header_links' => 'array',
        'social_networks' => 'array',
        'services' => 'array',
        'comments' => 'array',
        'first_footer_links' => 'array',
        'second_footer_links' => 'array',
        'contact_links' => 'array',
        'footer_payment_services' => 'array',
        'footer_links' => 'array',
        'payment_detail' => 'array',
    ];
}
