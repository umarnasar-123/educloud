<?php

namespace App\Http\Controllers\Resign;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ResignationRequest;
use App\Models\{
    Employee,
    Resignation
};
use File, Storage, DB;

class ResignationController extends Controller
{
    public function __construct()
    {
        $path = public_path('resignations/document/');
        if (!File::isDirectory($path))  File::makeDirectory($path, 0777, true, true);
    }

    public function index()
    {
        return view('resignation.index');
    }

    public function store(ResignationRequest $request)
    {
        $path = public_path('/resignations/document');
        $filename = '';

        $emp_hry = DB::table('leave_hierarchy')
            ->select('level_no')
            ->where('emp_id', auth()->id())
            ->get();

        if ($request->has('doc_file')) {

            $file     = $request->file('doc_file');
            $filenameExt = $file->getClientOriginalExtension();
            $filename   =   auth()->id() . '458210.' . $filenameExt;

            if (file_exists($path . '/' . $filename)) {
                File::delete($path . '/' . $filename);
                $file->move($path, $filename);
            } else {
                $file->move($path, $filename);
            }
        }

        $res = Resignation::create([

            'emp_id' => auth()->id(),
            'reason' => $request->reason,
            'attachment' => $filename,
        ]);

        if (!empty($res) && count($emp_hry) > 0) {

            for ($i = 1; $i <= count($emp_hry); $i++)

                Resignation::find($res->id)->update(['level' . $i =>  'P']);


            $employee = Employee::findOrFail($res->emp_id)->update(['resign_status' => true]);
            return redirect(route('resign.show'))->with(['success' => 'Resignation submitted successfully']);
        }

        return back()->with(['error' => 'something went wrong']);
    }

    public function show(Request $request)
    {
        $resign_list = Resignation::where('emp_id', auth()->id())->orderBy('id', 'desc')->get();
        return view("resignation.resign_listing", compact('resign_list'));
    }
}
