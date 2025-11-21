<?php

namespace App\Models\Accounts\Transport;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignEmployeesGradeVehicle extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'tr_assign_employees_grade_vehicle';

    protected $fillable = [
        'assign_company',
        'assign_head_of_transport',
        'assign_transport_type',
        'assign_transport_nature',
        'start_date_agreement',
        'expiry_date_agreement',
        'assign_sub_gl_expense',
        'assign_vendor_account',
        'upload_agreement',
        'status',
        'created_by',
        'updated_by'
    ];
}
