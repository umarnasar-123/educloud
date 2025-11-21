<?php

namespace App\Http\Controllers\MainDashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class main_dashboardController extends Controller
{
    public function mainDashboard(){
            $main_menu=DB::select("select * from all_rights where description='Module'");
            //dd($main_menu);

        return view('main_dashboard.main_dashboard', compact('main_menu'));
    }

    public function mainSubModule(Request $request){

        return view('main_dashboard.sub_module');
    }
}
