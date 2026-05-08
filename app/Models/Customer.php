<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'photo_profile',
        'full_name',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'zip_code',
        'country',
        'id_card_number',
        'id_card_image',
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
