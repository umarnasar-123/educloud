<?php

namespace App\Models\Accounts\Transport;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintainVehicle extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'tr_maintain_vehicle';

    protected $fillable = [
        'assign_company',
        'assign_head_of_transport',
        'assign_transport_type',
        'assign_transport_nature',
        'route_details',
        'route_distance_km',
        'title_of_vehicle',
        'no_of_seats',
        'make',
        'model',
        'chasis_no',
        'engine_no',
        'vehicle_no',
        'assign_route_number',
        'seat_no_range_from',
        'seat_no_range_to',
        'status',
        'created_by',
        'updated_by'
    ];
}
