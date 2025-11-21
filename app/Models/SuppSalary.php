<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuppSalary extends Model
{
    use HasFactory;

    protected $table = 'supp_sal';
   public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'EMP_CODE',
        'SAL_FOR',
        'SAL_PAID_MNTH',
        'FRDATE',
        'TODATE',
        'GRSAL',
        'SUPAMT',
        'REMARKS',
        'TYPE'
    ];
}
