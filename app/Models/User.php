<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'job_title',
        'country',
        'city',
        'address_line',
        'password',
        'plan',
        'is_admin',
        'total_saved_codes',
        'billing_type',
        'billing_full_name',
        'billing_company_name',
        'billing_tax_id',
        'billing_email',
        'billing_phone',
        'billing_country',
        'billing_city',
        'billing_address',
        'billing_postal_code',
        'security_login_alerts',
        'security_new_device_alerts',
        'security_auto_logout_minutes',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'plan_changed_at' => 'datetime',
            'plan_expires_at' => 'datetime',
            'security_login_alerts' => 'boolean',
            'security_new_device_alerts' => 'boolean',
            'security_auto_logout_minutes' => 'integer',
        ];
    }
}
