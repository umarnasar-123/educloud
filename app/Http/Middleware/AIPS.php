<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UacControl;
use App\Models\UacControlLog;
use Carbon\Carbon;

class AIPS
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


        $user = Auth::user();
        $clientIp = trim(session('fingerprint', null));
        // dd( $clientIp);
        $today = Carbon::today();

        if (!$user) {
            abort(403, 'User not authenticated.');
        }





        $accessList = UacControl::where('emp_id', $user->emp_id)
            ->where('status', '<>', '1')
            ->where('u_count', '1')
            ->get();

        $accessGranted = false;
        $reason = 'Access denied.';

        $now = Carbon::now();

        if ($accessList) {
            foreach ($accessList as $access) {

                if ($access->status == 3) {
                    $accessGranted = true;
                    $reason = 'Bypass access';
                    break;
                }

                if ($access->status == 2) {

                    // Current time check
                    $currentTime = $now->format('H:i');

                    // Parse start_time and end_time (e.g. '08:45AM') into 24-hour format
                    $startTime = Carbon::createFromFormat('h:ia', strtolower($access->start_time))->format('H:i');
                    $endTime = Carbon::createFromFormat('h:ia', strtolower($access->end_time))->format('H:i');

                    // Convert currentTime, startTime, endTime into Carbon instances on today’s date
                    $todayDate = $now->format('Y-m-d');

                    $currentTimeCarbon = Carbon::parse("$todayDate $currentTime");
                    $startTimeCarbon = Carbon::parse("$todayDate $startTime");
                    $endTimeCarbon = Carbon::parse("$todayDate $endTime");

                    $timeInRange = $currentTimeCarbon->between($startTimeCarbon, $endTimeCarbon);

                    // Date range check: current date must be within start_date and (start_date + access_days)
                    $startDate = Carbon::parse($access->start_date)->startOfDay();
                    $endDateExclusive = $startDate->copy()->addDays($access->access_days)->subSecond();

                    $dateInRange = $now->between($startDate, $endDateExclusive);

                    // Final check
                    if ($timeInRange && $dateInRange) {
                        $accessGranted = true;
                        $reason = 'Access granted: current time and date valid';
                        break;
                    } else {
                        $accessGranted = false;
                        if (! $timeInRange) {
                            $reason = 'Access denied: outside allowed time range';
                        } elseif (! $dateInRange) {
                            $reason = 'Access denied: outside allowed access days';
                        }
                    }
                }
            }
        }





        $insert = [
            'emp_id' => $user->emp_id,
            'ip_address' => $clientIp ?? '',
            'access_granted' => $accessGranted,
            'reason' => $reason,
        ];
        // dd( $insert);
        // Log the access attempt
        UacControlLog::create($insert);

        if (!$accessGranted && isset($accessList)) {
            abort(403, $reason);
        }

        return $next($request);
    }
}
