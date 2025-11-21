<?php

namespace App\Models\Accounts\Transport;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignRouteNumberTo extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'tr_assign_route_number_to';

    protected $fillable = [
        'assign_company',
        'assign_head_of_transport',
        'assign_route_number',
        'assign_transport_type',
        'assign_transport_nature',
        'route_details',
        'route_distance_km',
        'status',
        'created_by',
        'updated_by'
    ];
}
