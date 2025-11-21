<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeadOfItemsType extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_head_of_items_type';


    protected $fillable = [
        'assign_company',
        'head_of_item_code',
        'head_of_item_type_code',
        'head_of_item_type',
        'status',
        'created_by',
        'updated_by'
    ];

}
