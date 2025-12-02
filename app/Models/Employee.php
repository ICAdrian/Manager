<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'position',
        'hourly_wage',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'hourly_wage' => 'decimal:2',
        'status' => 'integer',
    ];

    protected function casts(): array
    {
        return [
            'hourly_wage' => 'decimal:2',
            'status' => 'integer',
        ];
    }

    /**
     * Set the password attribute with automatic hashing.
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }
}
