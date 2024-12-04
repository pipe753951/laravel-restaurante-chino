<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'reservation_date',
        'number_of_people'
    ];

    protected function casts(): array{
        return [
            'reservation_date' => 'datetime'
        ];
    }
}
