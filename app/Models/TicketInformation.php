<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketInformation extends Model
{
    //"TICKET_NO" NUMBER(20,0),
    //	"COMPLAINT_TYPE_ID" NUMBER(20,0),
    //	"TICKET_DATE" DATE,
    //	"SUBJECT" VARCHAR2(100 BYTE),
    //	"DESCRIPTION" VARCHAR2(3000 BYTE),
    //	"TICKET_OWNER_TYPE" VARCHAR2(50 BYTE),
    //	"TICKET_OWNER_ID" VARCHAR2(50 BYTE),
    //	"TICKET_PRIORITY" VARCHAR2(50 BYTE),
    //	"CHANNEL" VARCHAR2(50 BYTE),
    //	"TICKET_STATUS" VARCHAR2(50 BYTE),
    //	"TICKET_PROCESS" VARCHAR2(20 BYTE),
    //	"CLOSED_BY_AGENT" NUMBER(20,0),
    //	"CLOSED_ON_DATE" DATE,
    //	"TICKET_TIME" VARCHAR2(10 BYTE),
    //	"EMAIL" VARCHAR2(50 BYTE),
    //	"CELL_NO" VARCHAR2(15 BYTE),
    protected $table = 'ticket_information';
    protected $primaryKey = 'ticket_no';
    public $timestamps = false;
    protected $fillable = ['ticket_no','complaint_type_id','ticket_date','subject',
        'description','ticket_owner_type','ticket_owner_id','ticket_priority','channel',
        'ticket_status','ticket_process','closed_by_agent','closed_on_date','ticket_time','email','cell_no'];
    use HasFactory;
}
