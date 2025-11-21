<?php

namespace App\Models\Transports;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportStation extends Model
{
    use HasFactory;
    protected $table='Transport_Station';
    protected $primaryKey = "transport_station_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['transport_station_id','transport_station','fee_amount'];
}
