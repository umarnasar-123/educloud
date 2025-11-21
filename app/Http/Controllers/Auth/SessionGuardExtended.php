<?php

namespace App\Http\Controllers\Auth;

use  Illuminate\Auth;

class SessionGuardExtended extends Auth\SessionGuard
{
    public function abc($credentials)
    {
        $user = $this->provider->retrieveByCredentials($credentials);
        dd($user);
    }
}
