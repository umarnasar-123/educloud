<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UacControl extends Model
{
    use HasFactory;
     protected $table = 'uac_controls_178x';
    protected $fillable = ['emp_id', 'ip_address', 'access_days', 'start_date', 'status','u_count'];
    public $timestamps = true;

}
