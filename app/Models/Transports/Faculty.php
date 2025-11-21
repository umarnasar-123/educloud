<?php

namespace App\Models\Transports;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $primaryKey = "faculty_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['faculty_id','faculty','faculty_short_name','sno','enable_flag','created_by',
'created_date','updated_by','updated_date','academic_flag','faculty_short_code','company_code','company_name'];
}
