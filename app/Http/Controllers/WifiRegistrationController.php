<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;
use App\Models\WifiRegistration;

class WifiRegistrationController extends Controller
{
    public function WifiView(Request $request)
    {
        $userinfo = $request->session()->get('userinfo');
        $check_for_lpc = DB::table('registerd_device')
            ->where('cms_user_id', $userinfo->emp_id)
            ->whereIn('device_id', ['1', '4'])
            ->first();
        $check_for_tsp = DB::table('registerd_device')
            ->where('cms_user_id', $userinfo->emp_id)
            ->whereIn('device_id', ['2', '3'])
            ->first();
        $userinfo = session()->get('userinfo');
        $already_registered_devices_list = DB::select(
            "select
        ROWIDTOCHAR(rowid) as id,rd_id,USER_ID,STD_ACTIVE,mac,SYS_STATUS,USER_TYPE,IP_ID,
        (select device_name from devices where device_id = a.device_id)
        device_name,
        (select brand_name from STANDARD_MAC where upper(mac_add) = upper(substr(replace(A.MAC,':',''),1,6)) ) brand_name,
        'X' as deleterec from REGISTERD_DEVICE a where cms_user_id='" .
                $userinfo->emp_id .
                "'",
        );

        return view("wifi_registration.index", compact('userinfo', 'already_registered_devices_list', 'check_for_lpc', 'check_for_tsp'));
    }

    public function WifiPost(Request $request)

    {
        // dd($request);
        $macAddress = $request->input('mac');

        $existingRecord = DB::table('registerd_device')->where('mac', $macAddress)->exists();
        // dd($existingRecord);

        if ($existingRecord === true) {
            return 0;
        } else {
            $validator = Validator::make(
                $request->all(),
                [
                    'mac' => ['required', 'regex:/^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/'],
                    'device_id' => 'required'
                ],
                [
                    'mac.required' => 'This Field is Required',
                    'device_id.required' => 'This Field is Required'
                ]
            );

            if ($validator->fails()) {

                return Redirect::back()->withErrors($validator);
            }

            $normalizedValue = strtolower(str_replace(':', '', $request->mac));

            $invalidMacAddresses = [

                '000000000000',
                'FFFFFFFFFFFF',
                '0123456789AB',
                '000010000000',
                '0000000000GG',
                'A1B2C3D4E5F6',
                '000200000000',

            ];

            if (in_array($normalizedValue, $invalidMacAddresses, true)) {

                return back()->with('error', 'Invalid MAC address. Please enter a valid MAC address.');
            }

            $userinfo = $request->session()->get('userinfo');

            $check_validation = DB::table('registerd_device')->where('cms_user_id', $userinfo->emp_id)->where('device_id', $request->device_id)->first();
            if ($check_validation != null) {

                return back()->with('error', 'Device Already Added');
            } else {

                $last_row_id_get = DB::table('registerd_device')->max('rd_id');

                $new_row_id = $last_row_id_get + 1;

                $get_ip_id = DB::select("select min(ip_id) as ip_id from ip where active=0");

                if (isset($get_ip_id)) {

                    // NEW CONDITION START
                    $v_condition = null;
                    for ($i = 0; $i < 17; $i++) {

                        $char = substr($request->mac, $i, 1);

                        if (!in_array($char, ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', 'a', 'b', 'c', 'd', 'e', 'f', 'A', 'B', 'C', 'D', 'E', 'F', ':'])) {
                            $v_condition = false;
                        }
                    }

                    if (!empty($request->mac) && preg_match_all('/:/', $request->mac) === 5 && $v_condition === null && strlen($request->mac) === 17) {
                        $ip_status_1 = DB::table('ip')->where('ip_id', $get_ip_id[0]->ip_id)->update(['active' => 1]);
                        $data = DB::table('registerd_device')->insert([
                            'rd_id' => $new_row_id,
                            'device_id' => $request->device_id,
                            'std_active' => 1,
                            'mac' => $request->mac,
                            'sys_status' => 0,
                            'ip_id' => $get_ip_id[0]->ip_id,
                            'cms_user_id' => $userinfo->emp_id

                        ]);

                        return back()->with('success', 'Wifi Registered Successfully');

                        return 1;
                    } else {

                        return back()->with('error', 'Invalid MAC address. Please enter a valid MAC address.');
                    }
                }
            }
        }
    }

    public function deleteSelectedRows(Request $request)
    {
        $selectedRows = $request->input('selectedRows');
        $data = [];
        foreach ($selectedRows as $rowId) {

            $data[] = WifiRegistration::where('rd_id', $rowId)->delete();
        }
        // dd($data);
        return response()->json(['success' => true]);
    }
}
