<?php

namespace App\Models\Transports;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transport extends Model
{
    use HasFactory;
    protected $primaryKey = "transport_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['transport_id','transport_name','capacity'];
}
