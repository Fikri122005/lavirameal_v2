<?php
// Shared helpers — defined only if not already defined to avoid redeclarations.

if (!function_exists('flash')) {
    function flash($key, $val = null) {
        if ($val === null) {
            // get and clear
            if (isset($_SESSION[$key])) {
                $v = $_SESSION[$key];
                unset($_SESSION[$key]);
                return $v;
            }
            return null;
        }
        $_SESSION[$key] = $val;
    }
}

if (!function_exists('flash_msg')) {
    function flash_msg($key, $val = null) {
        // alias to flash
        return flash($key, $val);
    }
}

if (!function_exists('render_flashes')) {
    function render_flashes() {
        $out = '';
        if ($m = flash('success')) {
            $out .= '<div class="alert alert-success">' . htmlspecialchars($m) . '</div>';
        }
        if ($e = flash('error')) {
            $out .= '<div class="alert alert-error">' . htmlspecialchars($e) . '</div>';
        }
        if ($m = flash('info')) {
            $out .= '<div class="alert alert-info">' . htmlspecialchars($m) . '</div>';
        }
        return $out;
    }
}

?>