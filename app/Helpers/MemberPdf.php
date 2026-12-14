<?php

namespace App\Helpers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

class MemberPdf
{
    public static function imageData(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        $root = str_replace('\\', '/', realpath(public_path()));
        $resolved = realpath(public_path($path));
        if ($resolved === false || ! str_starts_with(strtolower(str_replace('\\', '/', $resolved)), strtolower($root . '/')) || ! is_file($resolved)) {
            return null;
        }
        $mime = mime_content_type($resolved);
        if (! in_array($mime, ['image/png', 'image/jpeg', 'image/webp', 'image/gif'], true)) {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($resolved));
    }

    public function render(string $html): string
    {
        $binary = config('members.pdf_binary');
        if (! is_file($binary)) {
            throw new RuntimeException('Set MEMBER_PDF_BINARY to an installed Chrome or Chromium executable.');
        }
        $directory = storage_path('app/private/member-pdf/' . Str::uuid());
        File::ensureDirectoryExists($directory, 0700);
        try {
            File::put($directory . '/document.html', $html);
            $process = new Process([
                $binary,
                '--headless',
                '--disable-gpu',
                '--no-first-run',
                '--no-default-browser-check',
                '--disable-background-networking',
                '--no-pdf-header-footer',
                '--user-data-dir=' . $directory . '/profile',
                '--print-to-pdf=' . $directory . '/document.pdf',
                'file:///' . str_replace('\\', '/', $directory . '/document.html'),
            ]);
            $process->setTimeout(45);
            $process->mustRun();
            if (! is_file($directory . '/document.pdf')) {
                throw new RuntimeException('The member PDF could not be generated.');
            }

            return File::get($directory . '/document.pdf');
        } finally {
            File::deleteDirectory($directory);
        }
    }
}
