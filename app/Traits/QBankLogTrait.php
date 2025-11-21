<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

trait QBankLogTrait
{
    public function logInsert($description, $action)
    {
        $hostname = gethostname();
        $ip = gethostbyname($hostname);
        $currentUrl=url()->current();
        $emp_id = Auth::user()->emp_id;

        DB::table('view_qb_log')->insert([
            'emp_id' => $emp_id,
            'description' => $description,
            'page_name' => $currentUrl,
            'ip' => $ip,
            'sys_name' => $hostname,
            'action' => $action,
            'uploaded_date' => date('y-M-d H:i:s'),
            'created_at' => date('y-M-d H:i:s'),
            'updated_at' => date('y-M-d H:i:s'),
        ]);
    }
}
