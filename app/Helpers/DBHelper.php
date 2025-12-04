<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

// if (!function_exists('fetchLowercaseResults')) {
//     /**
//      * Convert any DB query result keys to lowercase (works for raw, query builder, or collections)
//      *
//      * @param  mixed  $data
//      * @return mixed
//      */
//     function fetchLowercaseResults($data)
//     {
//         // Handle null or empty values
//         if (empty($data)) {
//             return $data;
//         }

//         // Handle Laravel Collections (from ->get())
//         if ($data instanceof Collection) {
//             return $data->map(function ($item) {
//                 return (object) array_change_key_case((array) $item, CASE_LOWER);
//             });
//         }

//         // Handle single object (from ->first())
//         if (is_object($data)) {
//             return (object) array_change_key_case((array) $data, CASE_LOWER);
//         }

//         // Handle array of objects (from DB::select)
//         if (is_array($data)) {
//             return array_map(function ($item) {
//                 return (object) array_change_key_case((array) $item, CASE_LOWER);
//             }, $data);
//         }

//         // Default return
//         return $data;
//     }
// }


if (!function_exists('fetchLowercaseResults')) {
    /**
     * Convert only the top-level keys of DB results to lowercase.
     * Values remain exactly as returned (objects stay objects, etc.)
     *
     * @param  mixed  $data
     * @return mixed
     */
    function fetchLowercaseResults($data)
    {
        if (empty($data)) {
            return $data;
        }

        $convert = function ($item) {
            if (is_object($item) || is_array($item)) {
                return (object) array_change_key_case((array) $item, CASE_LOWER);
            }
            return $item;
        };

        if ($data instanceof \Illuminate\Support\Collection) {
            return $data->map($convert);
        }

        if (is_array($data)) {
            return array_map($convert, $data);
        }

        return $convert($data);
    }
}

