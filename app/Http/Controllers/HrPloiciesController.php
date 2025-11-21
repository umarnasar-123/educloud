<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HrPloiciesController extends Controller
{
    public  function policiesList()
    {

        return view("hr_policies.hr_policies");
    }
}
