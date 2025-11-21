<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UmsLogRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if the user is authenticated
        if (Auth::check()) {

$upperUser = Auth::user();

// $userDataArray = $upperUser->toArray(); 
// $lowercaseUser = array_change_key_case($userDataArray, CASE_LOWER); 

// $userDataArray = $upperUser->toArray(); 

// $user = array_change_key_case($userDataArray, CASE_LOWER); 
            
// dd( $upperUser);

            $sessionData = Session::all();
// dd( $sessionData);
            // Log request data
            $fullUrl = $request->url(); // Gets the full URL
            $host = parse_url($fullUrl, PHP_URL_HOST);

            // Prepare log data
            $ipAddress = $request->ip();
            if ($ipAddress === '::1' || $ipAddress === '127.0.0.1') {
                // Get the local machine's IP address if running on localhost
                $localIp = getHostByName(getHostName());
                $ipAddress = $localIp; // Replace with the local machine's IP
            }

            $logData = [
                'emp_id' => $upperUser->emp_id, // Add emp_id
                'route' => $request->path(), // or $request->fullUrl() for more details
                'ip_address' => $ipAddress, // Log IP address
                'created_at' => now(), // Current timestamp
                'updated_at' => now(), // Current timestamp
                'desktop_name' => gethostbyaddr($request->ip()), // Resolve hostname
                'url' => $host == 'localhost' ? 'local' : 'live', // Localhost or live URL
            ];
    //  dd($request->path() !== 'my/profile');
            // Insert log data into ums_logs table
            DB::table('ums_logs')->insert($logData);
            if ($request->path() !== 'my/profile' && $request->path() !== 'logout'  && $request->path() !==  'my/update/password') {
                // Check if the session has the 'new_password' set to true
                if (isset($sessionData['new_password']) && $sessionData['new_password'] === 1) {
                    // Redirect to 'my.profile' route if 'new_password' is true in session
                    return redirect()->route('my-profile');
                }
            }
        }

        // Proceed to the next middleware or request
        return $next($request);
    }
}