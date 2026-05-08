<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'category_id',
        'brand_id',
        'model_id',
        'branch_id',
        'plate_number',
        'chassis_number',
        'engine_number',
        'year',
        'color',
        'mileage',
        'daily_rate',
        'transmission',
        'total_seats',
        'has_ac',
        'status',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'daily_rate' => 'decimal:2',
            'has_ac' => 'boolean',
            'mileage' => 'integer',
            'total_seats' => 'integer',
        ];
    }

    public function category()
    {
        return $this->belongsTo(VehicleCategory::class);
    }

    public function brand()
    {
        return $this->belongsTo(VehicleBrand::class);
    }

    public function vehicleModel()
    {
        return $this->belongsTo(VehicleModel::class, 'model_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function images()
    {
        return $this->hasMany(VehicleImage::class);
    }

    public function maintenances()
    {
        return $this->hasMany(VehicleMaintenance::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
