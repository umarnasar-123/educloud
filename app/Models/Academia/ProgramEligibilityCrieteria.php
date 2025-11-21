<?php

namespace App\Models\Academia;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramEligibilityCrieteria extends Model
{
    use HasFactory;
    protected $table='program_eligibility_crieteria';
    public $incrementing=False;
    public $timestamps=False;
    protected $fillable=['sno','program_id','qualification_id','sub_id','minimum_per','minimum_gpa'];
}
