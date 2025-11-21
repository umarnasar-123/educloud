<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParticularsForReportClass extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_particulars_for_report_class';

    protected $fillable = [
        'company',
        'particulars_code',
        'particulars_class',
        'status',
        'created_by',
        'updated_by'
    ];

}
