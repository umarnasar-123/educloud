<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Models\Transports\Faculty;
use App\Models\Transports\Transport;

class TransportOutstandingController extends Controller
{
    //
    public function index()
    {
        $transports = Transport::all();
        $faculties = Faculty::all();
        return view('transport_work.transport_outstanding.transport_outstanding', ['transports' => $transports, 'faculties' => $faculties]);
    }
}
