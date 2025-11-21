<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\ToArray;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
class VendorController extends Controller
{
    public function index()
    {
        $data = DB::table('VENDORS')->get();
        //        dd($data);
        return view('vendors.index', compact('data'));
    }
    public function create()
    {
        dd('create');
    }
    public function store(Request $request)
    {
        dd($request);
    }

    public function upload_fbr_status()
    {
        
        return view('vendors.upload_fbr_list');
    }
    public function add_fbr_status(Request $request)
{
    $validator = Validator::make($request->all(), [
        'ntn_number' => 'required',
        'category' => 'required',
    ], [
        'file.required' => 'The file is required.',
        'file.mimes' => 'The file must be an Excel file (xlsx, xls).',
    ]);

    if (!$request->vendor_id && !$request->emp_id) {
        return response()->json([
            'status' => false,
            'message' => 'Either Vendor ID or Employee ID is required.'
        ]);
    }

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => $validator->errors()->first()
        ]);
    }

    $id = $request->vendor_id ?? $request->emp_id;

    $exists = false;
    if ($request->category === 'WIT') {
        $exists = DB::table('acc_activetaxpayerlist_offbr_incometax')->where('SR_NO', $id)->exists();
    } elseif ($request->category === 'SST') {
        $exists = DB::table('acc_srb_activetaxpayerlist')->where('SR_NO', $id)->exists();
    }

    if ($exists) {
        return response()->json([
            'status' => false,
            'message' => 'The specified vendor or employee already added.'
        ]);
    }

    if ($request->category === 'WIT') {
        DB::table('acc_activetaxpayerlist_offbr_incometax')->updateOrInsert(
            ['ID' => $id],
            ['SR_NO' => $id, 'NTN' => $request->ntn_number, 'created_by' => $request->userinfo->emp_id]
        );

        return response()->json([
            'status' => true,
            'message' => 'Employee or Vendor has been added to FBR filer list successfully.'
        ]);
    } elseif ($request->category === 'SST') {
        DB::table('acc_srb_activetaxpayerlist')->updateOrInsert(
            ['ID' => $id],
            ['SR_NO' => $id, 'NTN' => $request->ntn_number, 'created_by' => $request->userinfo->emp_id, 'created_at' => Carbon::now()]
        );

        return response()->json([
            'status' => true,
            'message' => 'Employee or Vendor has been added to SRB filer list successfully.'
        ]);
    } else {
        return response()->json([
            'status' => false,
            'message' => 'An error occurred while inserting data!'
        ]);
    }
}


 public function fbr_srb_activepayerlist()
    {
        
        $fbrList = DB::table('acc_activetaxpayerlist_offbr_incometax')
        ->leftJoin('acc_vendor_profile', 'acc_activetaxpayerlist_offbr_incometax.id', '=', 'acc_vendor_profile.id')
        ->leftJoin('employees', 'acc_activetaxpayerlist_offbr_incometax.created_by', '=', 'employees.emp_id')
        ->select('acc_activetaxpayerlist_offbr_incometax.*','acc_vendor_profile.vendor_company_name','employees.emp_name')
        ->get()->toArray();

        $srbList = DB::table('acc_srb_activetaxpayerlist')
        ->leftJoin('acc_vendor_profile', 'acc_srb_activetaxpayerlist.id', '=', 'acc_vendor_profile.id')
        ->leftJoin('employees', 'acc_srb_activetaxpayerlist.created_by', '=', 'employees.emp_id')
        ->select('acc_srb_activetaxpayerlist.*','acc_vendor_profile.vendor_company_name','employees.emp_name')
        ->get()->toArray();

        // dd($fbrList);
        return view('vendors.activepayerlist', compact('fbrList','srbList'));

    }
    public function upload_fbr_status_excel(Request $request)
    {
        // Validate the uploaded file
        $validator = Validator::make($request->all(), [
            'file' => 'required'
        ], [
            'file.required' => 'The file is required.',
            'file.mimes' => 'The file must be an Excel file (xlsx, xls).',
        ]);
         
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ]);
        }
// dd($request->file);
        try {
            // Load the Excel file directly from the request
            $file = $request->file('file')->path();
            $data = Excel::toArray(new class implements ToArray {
                public function array(array $array)
                {
                    return $array;
                }
            }, $file);

            // Extract the data from the first sheet
            $rows = $data[0];

            // Prepare to track IDs for deletion
            $uploadedIds = [];
            $errors = [];

            foreach ($rows as $index => $row) {
                // Extract values
                $id = $row[0];
                $vendorCompanyName = $row[1];
                $ownerCnicNumber = $row[2];
                $ntnNumber = $row[3];

                // Define validation rules for each row
                $rules = [
                    'ID' => 'required',
                    'BUSINESS_NAME' => 'required|string',
                    'OWNER_CNIC_NUMBER' => 'nullable|string',
                    'NTN_NUMBER' => 'nullable|string',
                ];

                // Validate the row data
                $validator = Validator::make([
                    'ID' => $id,
                    'BUSINESS_NAME' => $vendorCompanyName,
                    'OWNER_CNIC_NUMBER' => $ownerCnicNumber,
                    'NTN_NUMBER' => $ntnNumber,
                ], $rules);

                if ($validator->fails()) {
                    // Collect validation errors
                    $errors[] = [
                        'row' => $index + 1,
                        'errors' => $validator->errors()->all(),
                    ];
                    continue; // Skip to the next row
                }
                //  dd(is_numeric($id));
                // Check for both NTN and CNIC
                if (isset($ntnNumber) && isset($ownerCnicNumber)) {
                    if(is_numeric($id))
                    {
                        $errors[] = [
                            'row' => $index + 1,
                            'errors' => ["Both NTN and CNIC cannot be present for ID {$id}."]
                        ];
                    }
                   
                    continue; // Skip to the next row
                }
// dd(11;)
                // Determine the NTN value
                $ntn = $ntnNumber ?: str_replace('-', '', $ownerCnicNumber);

                // Update or insert record
                DB::table('acc_activetaxpayerlist_offbr_incometax')->updateOrInsert(
                    ['ID' => $id],
                    ['SR_NO'=> $id ,'BUSINESS_NAME' => $vendorCompanyName, 'NTN' => $ntn]
                );
                // dd(1);

                // Add ID to the list of processed IDs
                $uploadedIds[] = intval($id);
            }
            // dd( $uploadedIds);

            // Remove records that are not in the new file
            DB::table('acc_activetaxpayerlist_offbr_incometax')
                ->whereNotIn('ID', $uploadedIds)
                ->delete();
            // dd($errors);
            if (count($errors) > 0) {
                // Return errors to the user
                return response()->json([
                    'status' => false,
                    'message' => 'Errors found in file. Please correct the following rows: ' . $this->formatErrors($errors)
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => 'File uploaded and processed successfully.'
            ]);
        } catch (ValidationException $e) {
            // Handle validation exceptions
            return response()->json([
                'status' => false,
                'message' => 'Validation failed: ' . implode(', ', $e->errors())
            ]);
        } catch (\Exception $e) {
            // Handle general exceptions
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    private function formatErrors(array $errors)
    {
        $formattedErrors = [];
        foreach ($errors as $error) {
            $formattedErrors[] = "Row {$error['row']}: " . implode('; ', $error['errors']);
        }
        return implode('<br>', $formattedErrors);
    }
}
