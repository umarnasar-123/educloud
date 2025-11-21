<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostelRoom extends Model
{
    protected $primaryKey = "hostel_id";
    protected $table = 'hostel_rooms';
    protected $fillable = [
        'hostel_id',
        'room_no',
        'capacity',
    ];
    public $timestamps = false;
}
