<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PhoneBookController extends Controller
{
    public function phoneExt()
    {
        $phone_ext = DB::select("select * from phone_ext");
        return view("phone_book.phone_ext");
    }
}
