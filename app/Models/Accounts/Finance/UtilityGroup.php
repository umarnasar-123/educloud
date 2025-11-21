<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UtilityGroup extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'um_utility_group';

    protected $fillable = [
        'assign_company',
        'assign_utility_type',
        'assign_utility_head',
        'utility_group_code',
        'utility_group_name',
        'status',
        'created_by',
        'updated_by'
    ];
}
