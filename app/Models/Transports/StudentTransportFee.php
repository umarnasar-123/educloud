<?php

namespace App\Models\Transports;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentTransportFee extends Model
{
    use HasFactory;
    protected $table='Student_Transport_Fee';
//    protected $primaryKey = "transport_station_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['student_id','semester_id','for_month','installment_no','month','detail_account_id',
'amount','entry_date','entry_user','update_date','update_user','remarks','transaction_id'];
}
