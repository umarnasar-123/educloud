<?php

namespace App\Http\Controllers\Academia;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ACLCheckController extends Controller
{
    public function index(){
        return view('academia.acl-check');
    }

}
