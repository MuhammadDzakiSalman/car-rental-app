<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'branch_code',
        'name',
        'address',
        'city',
        'state',
        'zip_code',
        'country',
        'phone',
        'email',
    ];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function pickupRentals()
    {
        return $this->hasMany(Rental::class, 'pickup_branch_id');
    }

    public function returnRentals()
    {
        return $this->hasMany(Rental::class, 'return_branch_id');
    }

    public function pickupReservations()
    {
        return $this->hasMany(Reservation::class, 'pickup_branch_id');
    }

    public function returnReservations()
    {
        return $this->hasMany(Reservation::class, 'return_branch_id');
    }
}
