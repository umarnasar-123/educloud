<?php
namespace App\Traits;

use Illuminate\Http\Request;

trait SearchStudentSessionData
{
    public function SearchStudentRequestSession(Request $request)
    {
        if ($request->has('submitbtn')) {
            session(['submitbtn' => $request->input('submitbtn')]);
        }

        if ($request->has('search_student')) {
            session(['search_student' => $request->input('search_student')]);
        }
    }
}
