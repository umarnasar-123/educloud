<?php

namespace App\Models\Accounts\Transport;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteNumber extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'tr_route_number';

    protected $fillable = [
        'assign_company',
        'assign_head_of_transport',
        'assign_transport_type',
        'route_code',
        'route_title',
        'status',
        'created_by',
        'updated_by'
    ];
}
