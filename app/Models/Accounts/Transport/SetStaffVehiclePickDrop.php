<?php

namespace App\Models\Accounts\Transport;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SetStaffVehiclePickDrop extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'tr_set_staff_vehicle_pick_and_drop';

    protected $fillable = [
        'assign_company',
        'assign_transport_type',
        'assign_transport_nature',
        'assign_route_number',
        'assign_employee_number',
        'grade',
        'status',
        'created_by',
        'updated_by'
    ];
}
