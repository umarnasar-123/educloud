<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UtilityType extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'um_utility_type';

    protected $fillable = [
        'assign_company',
        'assign_utility_head',
        'assign_utility_group',
        'utility_type_code',
        'utility_type_name',
        'status',
        'created_by',
        'updated_by'
    ];
}
