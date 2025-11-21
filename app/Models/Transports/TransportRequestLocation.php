<?php

namespace App\Models\Transports;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportRequestLocation extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'student_transport_request_amount';

    protected $fillable = [
        'location_name',
        'amount',
        'status',
        'created_by',
        'updated_by'
    ];
}
