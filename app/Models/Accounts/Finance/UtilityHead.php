<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UtilityHead extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'um_utility_head';


    protected $fillable = [
        'assign_company',
        'hou_code',
        'hou_title',
        'status',
        'created_by',
        'updated_by'
    ];
}
