<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function Login(Request $request){

        $input = $request->only('email', 'password');
        $user = $input['email'];
        $pass = md5($input['password']);
        //dd($pass);

        $data = DB::select("select * from employees a where a.emp_id='".$user."' and a.web_password = '".$pass. "' and a.web_access ='Y'  ");


                $code = 200;
                     $output = ['response' => [
                         'code' => $code,
                             'messages' => 'Logged in',
                                'data' => $data,
                    ],
                ];

        $login  =Auth::loginUsingId($data[0]->emp_id, TRUE);
        $credentials=[ 'email'=> $user, 'password'=>$input['password']
        ];
        AuthController::login();
        

                $code = 406;
                     $output = ['error' => [
                        'code' => $code,
                            'messages' => "User not found",
                    ],
                ];

                return response()->json($output, $code);
//        return response()->json();
    }


//    public function user_profile(Request $request){
//        $data = DB::select("select * from employees a where a.emp_id='".$user."' and a.web_access ='Y'  ");
//        echo $data;die;
//        $input = $request->only('email');
//        $user = $input['email'];
////        $pass = md5($input['password']);
//        dd($user);
//
//
//
//        $code = 200;
//        $output = ['response' => [
//            'code' => $code,
//            'messages' => 'Success',
//            'data' => $data,
//        ],
//        ];
//
////        $login  =Auth::loginUsingId($data[0]->emp_id, TRUE);
////        $credentials=[ 'email'=> $user, 'password'=>$input['password']];
////        AuthController::login();
////        dd($login);
//
////                $code = 406;
////                     $output = ['error' => [
////                        'code' => $code,
////                            'messages' => "User not found",
////                    ],
////                ];
//
//        return response()->json($output, $code);
//
//    }


}
