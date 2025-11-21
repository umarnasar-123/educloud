<?php

namespace App\Models\Academia;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionInquiry extends Model
{
    use HasFactory;
    protected $table='admission_inquiry';
    //    protected $primaryKey = "transport_station_id";
        public $incrementing =false;
        public $timestamps = false;
        protected $fillable = ['INQUIRY_DATE','OFFER_TYPE','PROJECT_ID','FACULTY_ID','PROGRAM_ID','PROGRAM_ID2','PROGRAM_ID3'
,'PROGRAM_ID4','PROGRAM_ID5','STUDENT_NAME','FATHER_NAME','HOUSE_PHONE_NO','STUDENT_CELL_NO','FATHER_CELL_NO','STUDENT_EMAIL'
,'FATHER_EMAIL','STUDENT_NIC','FATHER_NIC','DOB','GENDER','RELIGION','PERMANENT_ADDRESS','CURRENT_ADDRESS','HOW_DID_YOU_HAUS'
,'RESULT_AWAITED','ENTRY_USER','REMARKS','INQUIRY_STATUS','PASSWORD','PIC','TEST_CENTER','INQUIRY_ID','TEST_TIME','REFER_BY_STUDENT_ID'
,'RELATION_WITH_STUDENT','LAT','VERIFICATION_CODE','LAST_UPDATED','STUDENT_PROVINCE','WEB_PASSWORD','IS_VERFIED','CITY_NAME'];
}
