<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hostel extends Model
{
//    use HasFactory;
    public $incrementing = true;
    protected $table = "hostel";
    protected $primaryKey = "hostel_id";
    protected $fillable = ['hostel_id','hostel_name'];
    public $timestamps = false;
//    protected $guarded = [];
}
