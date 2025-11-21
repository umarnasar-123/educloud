<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubGLAccountCodeRange extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_sub_gl_acc_coding_range';

    protected $fillable = [
        'company',
        'chart_of_acc_id',
        'head_acc_type',
        'range_from',
        'range_to',
        'status',
        'created_by',
        'updated_by'
    ];

}
