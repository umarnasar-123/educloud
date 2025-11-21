<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignGroupAccountType extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_assign_group_acc_to_acc_type';

    protected $fillable = [
        'company',
        'report_head_title',
        'report_class',
        'assign_head_acc',
        'head_acc_type',
        'assign_group_acc',
        'status',
        'created_by',
        'updated_by',
    ];

}
