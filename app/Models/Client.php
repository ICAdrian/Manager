<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
  protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'taxid',
        'status',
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
}
