<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentHostelMonthlyPackage extends Model
{
    use HasFactory;
    protected $table='STUDENT_HOSTEL_MONTHLY_PACKAGE';
    //    protected $primaryKey = "transport_station_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['student_id','detail_account_id','amount'];
}
