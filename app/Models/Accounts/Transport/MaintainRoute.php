<?php

namespace App\Models\Accounts\Transport;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintainRoute extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'tr_maintain_route';

    protected $fillable = [
        'assign_company',
        'assign_head_of_transport',
        'route_address',
        'route_distance_km',
        'status',
        'created_by',
        'updated_by'
    ];
}
