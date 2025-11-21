<?php

use Illuminate\Support\Facades\DB;

if (!function_exists('tableLowercase')) {
    function tableLowercase($table)
    {
        $results = DB::table($table)->get();
        return collect($results)->map(function ($item) {
            return (object) array_change_key_case((array) $item, CASE_LOWER);
        });
    }
}
