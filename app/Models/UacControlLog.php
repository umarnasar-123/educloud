<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UacControlLog extends Model
{
    use HasFactory;
     protected $fillable = ['emp_id', 'ip_address', 'access_granted', 'reason'];
     public $timestamps = true;

}
