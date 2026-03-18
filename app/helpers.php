<?php
use App\Models\Setting;

if (!function_exists('get_setting')) {
    function get_setting($key, $default = null) {
        $setting = \App\Models\Setting::where('key', $key)->first();

        if (!$setting) return $default;

        $value = $setting->value;

        // Attempt to decode if it's a valid JSON string
        $jsonDecoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $jsonDecoded;
        }

        return $value;
    }
}

if (!function_exists('set_setting')) {
    function set_setting($key, $value) {
        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}

?>