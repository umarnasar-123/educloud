<?php

function in_array_r($needle, $haystack, $strict = false) {
foreach ($haystack as $item) {
if (($strict ? $item === $needle : $item == $needle) || (is_array($item) && in_array_r($needle, $item, $strict))) {
return true;
}
}

return false;
}

if (!function_exists('formatToTwoDecimalsWithoutRounding')) {
    function formatToTwoDecimalsWithoutRounding($number) {
        // Check if the number is an integer
        if (floor($number) == $number) {
            return $number; // Return the number without decimals
        }

        // Convert number to string with enough decimals
        $numberStr = number_format($number, 10, '.', '');

        // Find the position of the decimal point
        $decimalPos = strpos($numberStr, '.');

        // Extract the substring up to two digits after the decimal point
        $result = substr($numberStr, 0, $decimalPos + 3);

        return $result;
    }
}
?>
