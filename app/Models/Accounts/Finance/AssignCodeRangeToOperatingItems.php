<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignCodeRangeToOperatingItems extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_assign_no_range_operating_items';


    protected $fillable = [
        'assign_company',
        'head_of_item_type_code',
        'range_from',
        'range_to',
        'status',
        'created_by',
        'updated_by'
    ];

}
