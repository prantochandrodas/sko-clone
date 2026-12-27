<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Member;
use App\Models\User;
use App\Models\WebsiteItem;
use Database\Seeders\ContactPageSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function subject(): WebsiteItem
    {
        return WebsiteItem::where('type', 'contact')->where('settings->group', 'subject')->firstOrFail();
    }

    private function payload(): array
    {
        return ['name' => 'Farhana Akter', 'phone' => '01700000001', 'email' => 'teacher@example.test', 'subject_id' => $this->subject()->id, 'message' => 'I would like information about teacher membership and welfare support.'];
    }

    private function editor(array $permissions): User
    {
        $user = User::factory()->create();
        foreach ($permissions as $permission) {
            $user->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        }

        return $user;
    }

    public function test_contact_page_renders_saved_bilingual_details_map_and_live_form(): void
    {
        $this->seed(ContactPageSeeder::class);
        $this->withSession(['locale' => 'en'])->get(route('frontend.contact'))->assertOk()
            ->assertSee('Head office')->assertSee('Lake Circus Road')->assertSee('Office hours')->assertSee('General inquiry')
            ->assertSee('info@sko.org.bd')->assertSee('www.google.com/maps', false)->assertSee('method="POST"', false)
            ->assertSee(route('frontend.contact.store'), false)->assertSee('name="subject_id"', false)->assertSee('name="_token"', false)
            ->assertDontSee('data-design-preview', false)->assertDontSee('/js/contact.js', false);
        $this->withSession(['locale' => 'bn'])->get(route('frontend.contact'))->assertOk()->assertSee('প্রধান কার্যালয়')->assertSee('সাধারণ জিজ্ঞাসা')->assertDontSee('Head office');
    }

    #[TestWith([null])]
    #[TestWith(['TEACHER@EXAMPLE.TEST'])]
    public function test_public_form_stores_valid_messages_and_normalizes_bangla_phone_numbers(?string $email): void
    {
        $this->seed(ContactPageSeeder::class);
        $this->post(route('frontend.contact.store'), [...$this->payload(), 'phone' => '০১৭০০০০০০০১', 'email' => $email, 'status' => 'read', 'subject_en' => 'Untrusted subject'])
            ->assertRedirect(route('frontend.contact'))->assertSessionHasNoErrors()->assertSessionHas('success');
        $message = ContactMessage::firstOrFail();
        $this->assertSame('01700000001', $message->phone);
        $this->assertSame($email === null ? null : strtolower($email), $message->email);
        $this->assertSame($this->subject()->title_en, $message->subject_en);
        $this->assertSame('new', $message->status);
    }

    public function test_invalid_submissions_and_inactive_subjects_are_rejected(): void
    {
        $this->seed(ContactPageSeeder::class);
        $this->post(route('frontend.contact.store'), [...$this->payload(), 'name' => '', 'phone' => '123', 'email' => 'invalid', 'message' => 'short'])->assertSessionHasErrors(['name', 'phone', 'email', 'message']);
        $subject = $this->subject();
        $subject->update(['is_active' => false]);
        $this->post(route('frontend.contact.store'), ['name' => 'Farhana Akter', 'phone' => '01700000001', 'subject_id' => $subject->id, 'message' => 'Teacher membership support request'])->assertSessionHasErrors('subject_id');
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_disabling_contact_form_prevents_submissions(): void
    {
        $this->seed(ContactPageSeeder::class);
        $payload = $this->payload();
        WebsiteItem::where('type', 'contact')->where('settings->group', 'form')->update(['is_active' => false]);
        $this->get(route('frontend.contact'))->assertOk()->assertDontSee('id="contactForm"', false);
        $this->post(route('frontend.contact.store'), $payload)->assertForbidden();
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_form_is_rate_limited(): void
    {
        $this->seed(ContactPageSeeder::class);
        for ($index = 0; $index < 5; $index++) {
            $this->post(route('frontend.contact.store'), $this->payload())->assertRedirect();
        }
        $this->post(route('frontend.contact.store'), $this->payload())->assertStatus(429);
        $this->assertDatabaseCount('contact_messages', 5);
    }

    public function test_authorized_staff_can_read_filter_update_and_delete_messages(): void
    {
        $message = ContactMessage::factory()->create(['message' => 'Teacher assistance <script>alert(1)</script>']);
        $this->actingAs($this->editor(['contact-messages.view', 'contact-messages.edit', 'contact-messages.delete']))
            ->get(route('admin.contact-messages.index', ['search' => 'Farhana', 'status' => 'new', 'per_page' => 10]))->assertOk()->assertSee($message->name)->assertSee('data-pagination-size', false);
        $this->get(route('admin.contact-messages.show', $message))->assertOk()->assertSee('Teacher assistance')->assertDontSee('<script>alert(1)</script>', false);
        $this->assertSame('new', $message->fresh()->status);
        $this->patch(route('admin.contact-messages.update', $message), ['status' => 'read'])->assertSessionHasNoErrors();
        $this->assertSame('read', $message->fresh()->status);
        $this->patch(route('admin.contact-messages.update', $message), ['status' => 'unknown'])->assertSessionHasErrors('status');
        $this->delete(route('admin.contact-messages.destroy', $message))->assertRedirect(route('admin.contact-messages.index'));
        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }

    public function test_guests_members_and_staff_without_permissions_cannot_open_inbox(): void
    {
        $message = ContactMessage::factory()->create();
        $this->get(route('admin.contact-messages.index'))->assertRedirect(route('login'));
        $account = User::factory()->create();
        Member::factory()->create(['user_id' => $account->id, 'status' => 'active']);
        $this->actingAs($account, 'member')->get(route('admin.contact-messages.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(), 'web')->get(route('admin.contact-messages.show', $message))->assertForbidden();
        $this->actingAs($this->editor(['contact-messages.view']), 'web')->get(route('admin.contact-messages.index'))->assertOk();
        $this->patch(route('admin.contact-messages.update', $message), ['status' => 'read'])->assertForbidden();
        $this->delete(route('admin.contact-messages.destroy', $message))->assertForbidden();
    }

    public function test_website_editor_can_change_contact_content_and_only_google_embed_urls_are_accepted(): void
    {
        $this->seed(ContactPageSeeder::class);
        $item = WebsiteItem::where('type', 'contact')->where('settings->group', 'map')->firstOrFail();
        $payload = ['type' => 'contact', 'title_bn' => 'ঢাকা কার্যালয়', 'title_en' => 'Dhaka teachers office', 'sort_order' => 1, 'is_active' => 1, 'settings' => ['group' => 'map', 'map_embed' => 'https://untrusted.example.test/maps/embed']];
        $this->actingAs($this->editor(['website-contact.view', 'website.edit']))->put(route('admin.website-items.update', $item), $payload)->assertSessionHasErrors('settings.map_embed');
        $payload['settings']['map_embed'] = 'https://www.google.com/maps/embed?pb=dhaka';
        $this->put(route('admin.website-items.update', $item), $payload)->assertSessionHasNoErrors();
        $this->withSession(['locale' => 'en'])->get(route('frontend.contact'))->assertOk()->assertSee('Dhaka teachers office');
        $this->get(route('admin.website-items.create', ['type' => 'contact']))->assertForbidden();
    }

    public function test_deleted_subject_preserves_received_message_subject_snapshot(): void
    {
        $this->seed(ContactPageSeeder::class);
        $this->post(route('frontend.contact.store'), $this->payload())->assertSessionHasNoErrors();
        $subject = $this->subject();
        $title = $subject->title_en;
        $subject->delete();
        $message = ContactMessage::firstOrFail();
        $this->assertNull($message->subject_id);
        $this->assertSame($title, $message->subject_en);
    }

    public function test_contact_seeder_preserves_edited_records(): void
    {
        $this->seed(ContactPageSeeder::class);
        $this->assertDatabaseCount('website_items', 14);
        $item = WebsiteItem::where('type', 'contact')->firstOrFail();
        $item->update(['title_en' => 'Edited teacher contact']);
        $this->seed(ContactPageSeeder::class);
        $this->assertDatabaseCount('website_items', 14);
        $this->assertSame('Edited teacher contact', $item->fresh()->title_en);
    }
}
