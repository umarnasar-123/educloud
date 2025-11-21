<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignConsumerNoCost extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'um_consumer_no_to_cost_center';

    protected $fillable = [
        'assign_company',
        'assign_project',
        'assign_faculty',
        'assign_institute',
        'assign_department',
        'assign_head_utility',
        'assign_utility_group',
        'assign_utility_type',
        'assign_consumer',
        'account_id',
        'status',
        'created_by',
        'updated_by'
    ];
}
