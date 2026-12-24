<?php

namespace Tests\Feature;

use App\Models\PratyusherAloDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PratyusherAloTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_editor_can_upload_and_delete_pdf(): void
    {
        Storage::fake('uploads');
        $user = User::factory()->create();
        foreach (['view', 'create', 'delete'] as $action) {
            $user->givePermissionTo(Permission::findOrCreate('pratyusher-alo.'.$action, 'web'));
        }

        $this->actingAs($user)->post(route('admin.pratyusher-alo.store'), [
            'publish_date' => system_now()->toDateString(),
            'files' => [UploadedFile::fake()->createWithContent('alo.pdf', "%PDF-1.4\n%%EOF")],
        ])->assertRedirect(route('admin.pratyusher-alo.index'));

        $document = PratyusherAloDocument::firstOrFail();
        Storage::disk('uploads')->assertExists(substr($document->file_path, 8));

        $this->actingAs($user)->delete(route('admin.pratyusher-alo.destroy', $document));
        Storage::disk('uploads')->assertMissing(substr($document->file_path, 8));
        $this->assertDatabaseCount('pratyusher_alo_documents', 0);
    }

    public function test_frontend_shows_today_by_default_and_other_dates_on_request(): void
    {
        $today = system_now();
        foreach (['Today issue' => $today, 'Old issue' => $today->subDays(3), 'Future issue' => $today->addDay()] as $title => $date) {
            PratyusherAloDocument::create([
                'title' => $title,
                'publish_date' => $date->toDateString(),
                'file_path' => 'uploads/pratyusher-alo/sample.pdf',
            ]);
        }

        $this->get(route('frontend.pratyusher-alo'))
            ->assertOk()->assertSee('Today issue')->assertDontSee('Old issue');

        $this->get(route('frontend.pratyusher-alo', ['date' => $today->subDays(3)->toDateString()]))
            ->assertOk()->assertSee('Old issue')->assertDontSee('Today issue');

        $this->get(route('frontend.pratyusher-alo', ['date' => $today->addDay()->toDateString()]))
            ->assertOk()->assertDontSee('Future issue');
    }
}
