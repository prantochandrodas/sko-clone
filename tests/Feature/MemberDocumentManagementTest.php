<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\MemberDocument;
use App\Models\MemberDocumentLog;
use App\Models\User;
use Database\Seeders\MembershipTypeSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MemberDocumentManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function admin(): User
    {
        $this->seed([PermissionSeeder::class, MembershipTypeSeeder::class]);
        $user = User::factory()->create(['access_scope' => 'all']);
        $user->assignRole('superadmin');

        return $user;
    }

    public function test_page_needs_the_view_permission_and_lists_only_this_members_documents(): void
    {
        $this->seed(PermissionSeeder::class);
        $member = Member::factory()->create();
        $other = Member::factory()->create();
        MemberDocument::create(['member_id' => $member->id, 'document_type' => 'nid', 'title' => 'Own NID file', 'file_path' => 'uploads/member-documents/1/a.pdf', 'original_name' => 'a.pdf', 'file_size' => 1000]);
        MemberDocument::create(['member_id' => $other->id, 'document_type' => 'nid', 'title' => 'Other member file', 'file_path' => 'uploads/member-documents/2/b.pdf', 'original_name' => 'b.pdf', 'file_size' => 1000]);
        $url = route('admin.memberships.documents', $member->id);

        $this->get($url)->assertRedirect(route('login'));
        $user = User::factory()->create();
        $this->actingAs($user)->get($url)->assertForbidden();

        $user->givePermissionTo('member-documents.view');
        $this->get($url)->assertOk()->assertSee('Own NID file')->assertDontSee('Other member file');
    }

    public function test_upload_verify_edit_and_delete_a_document_with_history(): void
    {
        Storage::fake('uploads');
        $admin = $this->admin();
        $member = Member::factory()->create();
        $file = UploadedFile::fake()->create('nid.pdf', 100, 'application/pdf');

        $this->actingAs($admin)->post(route('admin.memberships.documents.store', $member->id), [
            'document_type' => 'nid', 'title' => 'NID Card', 'description' => 'front and back', 'file' => $file,
        ])->assertSessionHasNoErrors();

        $document = MemberDocument::firstOrFail();
        $this->assertSame($member->id, $document->member_id);
        $this->assertSame('pending', $document->status);
        Storage::disk('uploads')->assertExists(substr($document->file_path, 8));

        $this->patch(route('admin.memberships.documents.status', [$member->id, $document->id]), ['status' => 'verified'])->assertSessionHasNoErrors();
        $this->assertSame('verified', $document->fresh()->status);
        $this->assertSame($admin->id, $document->fresh()->verified_by);

        $this->put(route('admin.memberships.documents.update', [$member->id, $document->id]), ['document_type' => 'passport', 'title' => 'Passport copy'])->assertSessionHasNoErrors();
        $this->assertSame('Passport copy', $document->fresh()->title);

        $this->get(route('admin.memberships.documents', ['person' => $member->id, 'doc' => $document->id]))->assertOk()->assertSee('Passport copy');

        $this->delete(route('admin.memberships.documents.destroy', [$member->id, $document->id]))->assertRedirect();
        $this->assertDatabaseMissing('member_documents', ['id' => $document->id]);
        Storage::disk('uploads')->assertMissing(substr($document->file_path, 8));
        $this->assertSame(['deleted', 'updated', 'verified', 'uploaded'], MemberDocumentLog::latest('id')->pluck('action')->all());
    }

    public function test_upload_rejects_unsupported_files_and_other_members_documents_cannot_be_changed(): void
    {
        Storage::fake('uploads');
        $admin = $this->admin();
        $member = Member::factory()->create();
        $other = Member::factory()->create();
        $document = MemberDocument::create(['member_id' => $other->id, 'document_type' => 'nid', 'title' => 'Not yours', 'file_path' => 'uploads/member-documents/x.pdf', 'original_name' => 'x.pdf', 'file_size' => 1]);

        $this->actingAs($admin)->post(route('admin.memberships.documents.store', $member->id), [
            'document_type' => 'nid', 'title' => 'Bad file', 'file' => UploadedFile::fake()->create('virus.exe', 10),
        ])->assertSessionHasErrors('file');
        $this->assertDatabaseCount('member_documents', 1);

        $this->delete(route('admin.memberships.documents.destroy', [$member->id, $document->id]))->assertNotFound();
        $this->assertDatabaseHas('member_documents', ['id' => $document->id]);
    }
}
