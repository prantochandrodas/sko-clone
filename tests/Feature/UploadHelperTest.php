<?php

namespace Tests\Feature;

use App\Helpers\UploadHelper;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class UploadHelperTest extends TestCase
{
    public function test_uploads_a_photo_to_the_requested_public_subdirectory(): void
    {
        Storage::fake('uploads');
        $photo = UploadedFile::fake()->createWithContent(
            'portrait.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII='),
        );

        $path = UploadHelper::upload($photo, 'users/photos');

        $this->assertStringStartsWith('uploads/users/photos/', $path);
        $this->assertStringEndsWith('.png', $path);
        Storage::disk('uploads')->assertExists(substr($path, strlen('uploads/')));
    }

    public function test_uploads_documents_with_unique_generated_filenames(): void
    {
        Storage::fake('uploads');

        $first = UploadHelper::upload(UploadedFile::fake()->createWithContent('report.txt', 'First report'), 'documents/reports');
        $second = UploadHelper::upload(UploadedFile::fake()->createWithContent('report.txt', 'Second report'), 'documents/reports');

        $this->assertNotSame($first, $second);
        $this->assertStringStartsWith('uploads/documents/reports/', $first);
        Storage::disk('uploads')->assertExists([
            substr($first, strlen('uploads/')),
            substr($second, strlen('uploads/')),
        ]);
    }

    #[TestWith(['../outside'])]
    #[TestWith(['/absolute'])]
    #[TestWith(['users/../../outside'])]
    #[TestWith(['users\\photos'])]
    #[TestWith(['C:/outside'])]
    #[TestWith(['users//photos'])]
    public function test_rejects_paths_outside_the_upload_subdirectory(string $path): void
    {
        $file = UploadedFile::fake()->createWithContent('report.txt', 'Report');

        $this->expectException(InvalidArgumentException::class);

        UploadHelper::upload($file, $path);
    }

    #[TestWith(['shell.php', '<?php echo "bad";'])]
    #[TestWith(['portrait.jpg', '<?php echo "bad";'])]
    #[TestWith(['image.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'])]
    public function test_rejects_executable_and_active_files(string $name, string $content): void
    {
        Storage::fake('uploads');

        try {
            $file = UploadedFile::fake()->createWithContent($name, $content);
            $file->mimeType((new \finfo(FILEINFO_MIME_TYPE))->file($file->getRealPath()));
            UploadHelper::upload($file, 'users/photos');
            $this->fail('An unsafe file was accepted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('file', $exception->errors());
            $this->assertSame([], Storage::disk('uploads')->allFiles());
        }
    }

    public function test_rejects_files_larger_than_the_configured_limit(): void
    {
        Storage::fake('uploads');
        config(['uploads.max_size' => 1]);
        $file = UploadedFile::fake()->createWithContent('report.txt', str_repeat('Report ', 400));

        $this->expectException(ValidationException::class);

        UploadHelper::upload($file);
    }
}
