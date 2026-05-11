<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavLink extends Model
{
    protected $fillable = [
        'label',
        'url',
        'sort_order',
        'is_active',
        'requires_auth',
        'open_in_new_tab',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'requires_auth' => 'boolean',
        'open_in_new_tab' => 'boolean',
    ];
}
