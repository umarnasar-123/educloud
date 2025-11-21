<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChartOfAccount extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_chart_of_account';

    protected $fillable = [
        'acc_id',
        'acc_title',
        'status',
        'created_by',
        'updated_by'
    ];

}
