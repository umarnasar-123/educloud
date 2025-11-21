<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaculityInstitute extends Model
{
    use HasFactory;


    protected $guarded = [];

    public $timestamps = false;

    protected $primaryKey = 'faculty_id';

    protected $table = 'faculty_institutes';

    public function faculty()
    {
        return $this->belongsTo(Faculties::class,'faculty_id','faculty_id');
    }
}
