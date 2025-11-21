<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeadOfItems extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_head_of_items';


    protected $fillable = [
        'assign_company',
        'head_of_item_code',
        'head_of_item',
        'status',
        'created_by',
        'updated_by'
    ];

}
