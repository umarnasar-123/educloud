<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecurityPass extends Model
{
    use HasFactory;
    protected $table = "security_pass";
    //"NAME" VARCHAR2(255 BYTE) NOT NULL ENABLE,
    //	"CONTACT_NO" VARCHAR2(255 BYTE) NOT NULL ENABLE,
    //	"EMAIL" VARCHAR2(255 BYTE) NOT NULL ENABLE,
    //	"PIC_PATH" VARCHAR2(255 BYTE),
    //	"NIC" VARCHAR2(255 BYTE) NOT NULL ENABLE,
    //	"DEPART_ID" NUMBER(10,0),
    //	"STD_CMS_ID" VARCHAR2(255 BYTE),
    //	"STD_ID_EXPIRY" VARCHAR2(255 BYTE),
    //	"EMP_ID" VARCHAR2(255 BYTE),
    //	"EMP_DESIGNATION" VARCHAR2(255 BYTE),
    //	"ENGINE_NO" VARCHAR2(255 BYTE),
    //	"VEHICLE_NO" VARCHAR2(255 BYTE),
    //	"MAKE" VARCHAR2(255 BYTE),
    //	"CHASIS_NO" VARCHAR2(255 BYTE),
    //	"MODEL" VARCHAR2(255 BYTE),
    //	"TYPE" VARCHAR2(255 BYTE),
    //	"COLOR" VARCHAR2(255 BYTE),
    //	"PREVIOUS_VEHICLE_NO" VARCHAR2(255 BYTE),
    protected $fillable = ['id','name','contact_no','email','pic_path','nic','depart_id','std_cms_id','std_id_expiry'
        ,'emp_id','emp_designation','engine_no','vehicle_no','make','chasis_no','model','type','color','previous_vehicle_no','pass_no'
    ];
}
