<?php

namespace App\Models\Examination;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemporaryNotShowingResult extends Model
{
    use HasFactory;
    protected $table='temporary_not_showing_result';
    public $incrementing=False;
    public $timestamps=False;
    protected $fillable=['offer_type','project_id','faculty_id'];
}
