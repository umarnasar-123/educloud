<?php

namespace App\Models\Academia;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionInquiryContact extends Model
{
    use HasFactory;
    protected $table='ADMISSION_INQUIRY_CONTACTS';
    public $incrementing=False;
    public $timestamps=False;
    protected $fillable=['address','campus','email','telephone','whatsapp'];
}
