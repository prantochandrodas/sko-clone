<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use RuntimeException;

class UploadHelper
{
    public static function upload(UploadedFile $file, string $path = 'files', bool $validateSize = true): string
    {
        if (! preg_match('/\A[a-zA-Z0-9_-]+(?:\/[a-zA-Z0-9_-]+)*\z/', $path)) {
            throw new InvalidArgumentException('Upload paths must be relative folders such as users/photos.');
        }

        $extensions = implode(',', config('uploads.extensions'));

        $rules = ['required', 'file', 'mimes:'.$extensions, 'extensions:'.$extensions];
        if ($validateSize) {
            $rules[] = 'max:'.config('uploads.max_size');
        }
        Validator::make(['file' => $file], ['file' => $rules])->validate();

        $storedPath = Storage::disk('uploads')->putFileAs($path, $file->getPathname(), $file->hashName());

        if ($storedPath === false) {
            throw new RuntimeException('The uploaded file could not be stored.');
        }

        return 'uploads/'.$storedPath;
    }
}
