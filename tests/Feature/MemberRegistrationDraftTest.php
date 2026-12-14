<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MemberRegistrationDraftTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_incomplete_registration_can_be_saved_in_session_and_restored(): void
    {
        $this->post(route('frontend.registration.draft'), ['name_bn' => 'খসড়া সদস্য', 'email' => 'incomplete-email', 'address' => 'মিরপুর, ঢাকা'])
            ->assertRedirect(route('frontend.registration'))
            ->assertSessionHas('member_registration_draft.name_bn', 'খসড়া সদস্য')
            ->assertSessionHas('member_registration_draft.email', 'incomplete-email');

        $this->get(route('frontend.registration'))->assertOk()
            ->assertSee('value="খসড়া সদস্য"', false)->assertSee('value="incomplete-email"', false)
            ->assertSee('মিরপুর, ঢাকা')->assertSee('id="discardRegistrationDraft"', false);
        $this->assertDatabaseCount('members', 0);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_passwords_uploads_declarations_and_privileged_fields_are_never_saved_in_the_draft(): void
    {
        Storage::fake('uploads');

        $this->post(route('frontend.registration.draft'), ['name_en' => 'Teacher draft', 'password' => 'secret-password', 'password_confirmation' => 'secret-password', 'declaration' => '1', 'status' => 'active', 'user_id' => 99, 'created_by' => 99, 'photo' => UploadedFile::fake()->create('photo.png', 1), 'nid_softcopy' => UploadedFile::fake()->create('nid.pdf', 1)])
            ->assertSessionHasNoErrors();

        $draft = session('member_registration_draft');
        $this->assertSame(['name_en' => 'Teacher draft'], $draft);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
        $this->assertDatabaseCount('members', 0);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_draft_restores_membership_rows_and_same_address_selection(): void
    {
        $this->post(route('frontend.registration.draft'), ['present_village' => 'মিরপুর', 'same_as_current' => '1', 'memberships' => [['organization_id' => '1', 'member_type' => 'general'], ['organization_id' => '2', 'member_type' => 'life']]])
            ->assertSessionHasNoErrors()->assertSessionHas('member_registration_draft.permanent_village', 'মিরপুর');

        $this->get(route('frontend.registration'))->assertOk()
            ->assertSee('name="memberships[1][organization_id]"', false)
            ->assertSee('name="same_as_current" value="1" checked', false);
    }

    public function test_saved_draft_can_be_replaced_or_discarded(): void
    {
        $this->withSession(['member_registration_draft' => ['name_bn' => 'আগের খসড়া', 'address' => 'পুরোনো ঠিকানা']])
            ->post(route('frontend.registration.draft'), ['name_bn' => 'নতুন খসড়া'])->assertSessionHasNoErrors();

        $this->assertSame(['name_bn' => 'নতুন খসড়া'], session('member_registration_draft'));
        $this->delete(route('frontend.registration.draft.discard'))->assertRedirect(route('frontend.registration'))
            ->assertSessionMissing('member_registration_draft');
    }

    public function test_invalid_final_registration_keeps_the_saved_draft(): void
    {
        $this->withSession(['member_registration_draft' => ['name_bn' => 'সংরক্ষিত খসড়া']])
            ->post(route('frontend.registration.store'), [])->assertSessionHasErrors('name_en')
            ->assertSessionHas('member_registration_draft.name_bn', 'সংরক্ষিত খসড়া');
    }
}
