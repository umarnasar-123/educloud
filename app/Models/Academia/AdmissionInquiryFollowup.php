<?php

namespace App\Models\Academia;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionInquiryFollowup extends Model
{
    use HasFactory;
    protected $table='admission_inquiry_followup';
    //    protected $primaryKey = "transport_station_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['inquiry_id','followup_date','entry_user','followup_remarks'];}
