<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeadChartOfAccount extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_head_chart_of_accounts';


    protected $fillable = [
        'acc_id',
        'acc_title',
        'status',
        'created_by',
        'updated_by'
    ];

}
