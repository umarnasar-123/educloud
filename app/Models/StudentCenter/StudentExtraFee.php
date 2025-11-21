<?php

namespace App\Models\StudentCenter;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentExtraFee extends Model
{
    use HasFactory;
    protected $table='Student_Extra_Fee';
//    protected $primaryKey = "transport_station_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['student_id','transaction_date','semester_id','detail_account_id','narration'
,'dr','cr','entry_date','entry_user','update_date','update_user','transaction_id','status'];
}
