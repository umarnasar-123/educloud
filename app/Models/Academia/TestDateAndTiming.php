<?php

namespace App\Models\Academia;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestDateAndTiming extends Model
{
    use HasFactory;
    protected $table='TEST_DATE_AND_TIMINGS';
    public $incrementing = False;
    public $timestamps = False;
    protected $fillable=['rowid','project_id','faculty_id','test_date','test_time','test_venue','test_center','capacity','groups_hrs_diff','program_type'];
}
