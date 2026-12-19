<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Database\Seeders\MembershipTypeSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class MemberDocumentManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    private string $folder = 'uploads/testing-member-documents';

    protected function tearDown(): void
    {
        File::deleteDirectory(public_path($this->folder));

        parent::tearDown();
    }

    private function admin(): User
    {
        $this->seed([PermissionSeeder::class, MembershipTypeSeeder::class]);
        $user = User::factory()->create(['access_scope' => 'all']);
        $user->assignRole('superadmin');

        return $user;
    }

    /** Saves a small file in public/uploads like the member form does and returns its path. */
    private function savedFile(string $name, string $content = 'test file'): string
    {
        File::ensureDirectoryExists(public_path($this->folder));
        File::put(public_path($this->folder.'/'.$name), $content);

        return $this->folder.'/'.$name;
    }

    public function test_page_needs_the_view_permission_and_shows_the_files_saved_with_the_member(): void
    {
        $this->seed(PermissionSeeder::class);
        $member = Member::factory()->create([
            'photo_path' => $this->savedFile('photo-file.png'),
            'nid_softcopy_path' => $this->savedFile('nid-file.pdf'),
        ]);
        $url = route('admin.memberships.documents', $member->id);

        $this->get($url)->assertRedirect(route('login'));
        $user = User::factory()->create(['access_scope' => 'all']);
        $this->actingAs($user)->get($url)->assertForbidden();

        $user->givePermissionTo('member-documents.view');
        $this->get($url)
            ->assertOk()
            ->assertSee($member->member_code)
            ->assertSee('photo-file.png')
            ->assertSee('nid-file.pdf')
            ->assertViewHas('documentRows', fn ($rows) => $rows->count() === 2);
    }

    public function test_missing_files_are_shown_as_not_provided(): void
    {
        $admin = $this->admin();
        $member = Member::factory()->create(['photo_path' => null, 'nid_softcopy_path' => null]);

        $this->actingAs($admin)->get(route('admin.memberships.documents', $member->id))
            ->assertOk()
            ->assertViewHas('documentRows', fn ($rows) => $rows->isEmpty())
            ->assertDontSee(route('admin.memberships.documents.download-all', $member->id), false);
    }

    public function test_a_single_file_and_all_files_can_be_downloaded(): void
    {
        $admin = $this->admin();
        $member = Member::factory()->create([
            'photo_path' => $this->savedFile('photo-file.png', 'photo content'),
            'nid_softcopy_path' => $this->savedFile('nid-file.pdf', 'nid content'),
        ]);

        $this->actingAs($admin)->get(route('admin.memberships.documents.download', [$member->id, 'nid']))
            ->assertOk()
            ->assertDownload($member->member_code.'-nid.pdf');
        $this->get(route('admin.memberships.documents.download', [$member->id, 'photo']))
            ->assertOk()
            ->assertDownload($member->member_code.'-photo.png');
        $this->get(route('admin.memberships.documents.download-all', $member->id))
            ->assertOk()
            ->assertDownload($member->member_code.'-documents.zip');
    }

    public function test_download_returns_404_for_unknown_or_missing_files(): void
    {
        $admin = $this->admin();
        $member = Member::factory()->create(['photo_path' => null, 'nid_softcopy_path' => null]);

        $this->actingAs($admin)->get(route('admin.memberships.documents.download', [$member->id, 'nid']))->assertNotFound();
        $this->get('/admin/memberships/'.$member->id.'/documents/other/download')->assertNotFound();
        $this->get(route('admin.memberships.documents.download-all', $member->id))
            ->assertRedirect(route('admin.memberships.documents', $member->id))
            ->assertSessionHasErrors('file');
    }
}
