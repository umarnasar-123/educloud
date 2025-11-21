<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    //

    public function getchat($ticket_no)
    {
        // dd();
        $ticket_no = decrypt($ticket_no);
        // $ticket_no = 3788;
        $ticket =  DB::table('ticket_information')->where('ticket_no',$ticket_no)->first();
        $ticket_msg = DB::table('ticket_processing')
        ->leftJoin('complaint_types','complaint_types.complaint_type_id','=','ticket_processing.complaint_type_id')

        ->leftJoin('employees','employees.emp_id','=','ticket_processing.agent_id')
        ->where('ticket_no', $ticket->ticket_no)
        ->orderBy('processing_date', 'asc') // Orders by date first
        ->orderBy('processing_time', 'asc')
        ->select('ticket_processing.*','employees.*','complaint_types.complaint_category as category') // Orders by time within the same date
        ->get();
        return view('ticket.index',compact('ticket','ticket_msg'));
    }
}
