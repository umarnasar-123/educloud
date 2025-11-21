<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignNoRangeGroupDeptACodeC extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_assign_no_range_group_dept_acodec';

    protected $fillable = [
        'company',
        'faculty_functionalarea',
        'range_from',
        'range_to',
        'status',
        'created_by',
        'updated_by'
    ];

}
