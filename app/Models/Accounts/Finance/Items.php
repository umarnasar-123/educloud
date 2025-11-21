<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Items extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_items';


    protected $fillable = [
        'assign_company',
        'sub_gl_acc_code',
        'head_of_item_code',
        'head_of_item_type_code',
        'group_of_item_code',
        'item_code',
        'item',
        'measurement_of_unit_code',
        'status',
        'created_by',
        'updated_by',
        'open_qty',
        'qty'
    ];

}
