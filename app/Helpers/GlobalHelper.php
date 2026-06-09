<?php

if (!function_exists('is_super_admin')) {
    function is_super_admin(): bool
    {
        $roleIds = auth()->user()->roles->pluck('id')->toArray();
        return in_array(1, $roleIds); // 1 = super admin ID
    }
}



