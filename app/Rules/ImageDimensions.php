<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

/** Validate image dimensions using the temporary pathname when realpath() is unavailable. */
class ImageDimensions implements ValidationRule
{
    public function __construct(
        public readonly int $maxWidth,
        public readonly int $maxHeight,
        public readonly bool $square = false,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            $fail('validation.dimensions')->translate();

            return;
        }
        $path = $value->getPathname();
        if ($path === '' || ! is_file($path) || ! is_readable($path)) {
            $fail('validation.dimensions')->translate();

            return;
        }
        $dimensions = @getimagesize($path);
        if ($dimensions === false || $dimensions[0] > $this->maxWidth || $dimensions[1] > $this->maxHeight || ($this->square && $dimensions[0] !== $dimensions[1])) {
            $fail('validation.dimensions')->translate();
        }
    }
}
