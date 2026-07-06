<?php

if (!function_exists('format_phone')) {
    function format_phone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($phone) === 10) {
            return substr($phone, 0, 3) . ' ' . substr($phone, 3, 3) . ' ' . substr($phone, 6);
        }
        return $phone;
    }
}

if (!function_exists('company_name')) {
    function company_name(): string
    {
        return 'TARSEGUIMIENTOGPS';
    }
}

if (!function_exists('company_email')) {
    function company_email(): string
    {
        return 'tarseguimientogps@gmail.com';
    }
}

if (!function_exists('company_phone')) {
    function company_phone(): string
    {
        return '3004360732';
    }
}
