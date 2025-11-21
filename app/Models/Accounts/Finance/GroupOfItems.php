<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupOfItems extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_group_of_items';


    protected $fillable = [
        'assign_company',
        'head_of_item_code',
        'head_of_item_type_code',
        'group_of_item_code',
        'group_of_item',
        'status',
        'created_by',
        'updated_by'
    ];

}
