<?php

namespace App\Models\Academia;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionInquiryOfferType extends Model
{
    use HasFactory;
    protected $table='ADMISSION_INQUIRY_OFFER_TYPE';
    //    protected $primaryKey = "transport_station_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['sno','offer_type'];
}
