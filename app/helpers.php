<?php

function pdf_path($path) {
    return 'file://'.public_path($path);
}
