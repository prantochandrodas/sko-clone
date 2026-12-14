<?php

return [
    'pdf_binary' => env('MEMBER_PDF_BINARY', PHP_OS_FAMILY === 'Windows' ? 'C:/Program Files/Google/Chrome/Application/chrome.exe' : '/usr/bin/chromium'),
];
