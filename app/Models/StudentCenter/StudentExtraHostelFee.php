

<?php

namespace App\Models\StudentCenter;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentExtraHostelFee extends Model
{
    use HasFactory;
    protected $table='Student_Extra_Hostel_Fee';
//    protected $primaryKey = "transport_station_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['student_id','semester_id','narration','dr','cr','entry_date','entry_user','detail_account_id'
        ,'transaction_date','update_date','update_user','transaction_id'];
}
