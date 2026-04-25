<?php

if (!function_exists('cek_admin_akses')) {
    function cek_admin_akses()
    {
        $session = session();
        
        // Memastikan session 'logged_in' ada DAN 'role' bernilai 'admin'
        if ($session->get('logged_in') == true && $session->get('role') === 'admin') {
            return true;
        }
        
        return false;
    }
}