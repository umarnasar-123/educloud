<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignCodeRangeToFixedAssetsItems extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_assign_no_range_fixed_assets_items';


    protected $fillable = [
        'assign_company',
        'head_of_item_type_code',
        'sub_gl_acc_code',
        'range_from',
        'range_to',
        'status',
        'created_by',
        'updated_by'
    ];

}
