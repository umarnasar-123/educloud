<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UqFLg;
use App\Models\UqrList;

use DB;
use Illuminate\Support\Facades\Session;

class UQ2FAMiddleware
{
    public function handle(Request $request,  Closure $next)
    {

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $sessionData = Session::all();

        // Skip certain routes from redirection
        $excludedRoutes = ['my/profile', 'logout', 'my/update/password'];

        // Determine full URL and host
        $fullUrl = $request->url();
        $host = parse_url($fullUrl, PHP_URL_HOST);

        // Get IP Address
        $ipAddress = $request->ip();
        if ($ipAddress === '::1' || $ipAddress === '127.0.0.1') {
            $ipAddress = getHostByName(getHostName());
        }

        // Resolve desktop/hostname
        $desktopName = $request->ip() === '127.0.0.1' ? gethostname() : gethostbyaddr($request->ip());

        // Prepare log data
        $logData = [
            'emp_id'     => $user->emp_id,
            'route'      => $request->path(),
            'ip_address' => $ipAddress,
            'created_at' => now(),
            'updated_at' => now(),
            'desktop_name' => $desktopName,
            'url'        => $host === 'localhost' ? 'local' : 'live',
        ];

        // Insert into ums_logs table
        // DB::table('ums_logs')->insert($logData);

        // If not on excluded routes, check for forced profile update
        if (!in_array($request->path(), $excludedRoutes)) {
            if (isset($sessionData['new_password']) && $sessionData['new_password'] == 1) {
                return redirect()->route('my-profile');
            }
        }
        $emp_ids =UqrList::where('status', '1')->pluck('emp_id')->toArray();
        // dd($emp_ids );
        // ⬇️ Move 2FA logic outside the else block
        // if (!in_array($request->path(), $excludedRoutes)) {

        //     if ($user->category === 'Non Teaching' && !in_array($user->emp_id, $emp_ids)) {
        //         return $next($request);
        //     }

        //     if ($user->fgq_e == '1') {
        //         return $next($request);
        //     }

        //     $secret = UqFLg::where('emp_id', $user->emp_id)->where('status', '1')->first();

        //     if (!$secret) {
        //         return redirect()->route('uqfg.get.register');
        //     }

        //     if ($secret->status != '1' || !session('2fa_passed')) {
        //         return redirect()->route('uqfg.verify');
        //     }
        // }

        return $next($request);
    }
}
