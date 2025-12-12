<?php

if (!function_exists('pdf_path')) {
    function pdf_path($path)
    {
        return 'file://' . public_path($path);
    }
}
