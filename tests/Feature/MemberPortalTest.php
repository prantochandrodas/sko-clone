<?php

namespace Tests\Feature;

use App\Models\CentralInstruction;
use App\Models\Committee;
use App\Models\CommitteeType;
use App\Models\Designation;
use App\Models\Event;
use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\MemberServiceRequest;
use App\Models\MembershipApplication;
use App\Models\MembershipFee;
use App\Models\MembershipType;
use App\Models\News;
use App\Models\Notice;
use App\Models\Organization;
use App\Models\Profession;
use App\Models\User;
use App\Models\WebsiteItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class MemberPortalTest extends TestCase
{
    use RefreshDatabase;

    private function createActiveMemberContext(): array
    {
        $division = GeographicArea::factory()->create([
            'name_bn' => 'ঢাকা',
            'name_en' => 'Dhaka',
            'type' => 'division',
        ]);

        $district = GeographicArea::factory()->create([
            'parent_id' => $division->id,
            'name_bn' => 'ঢাকা জেলা',
            'name_en' => 'Dhaka District',
            'type' => 'district',
        ]);

        MembershipType::firstOrCreate(
            ['code' => 'general'],
            ['name_bn' => 'সাধারণ সদস্য', 'name_en' => 'General Member']
        );

        $org = Organization::factory()->create([
            'name_bn' => 'বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি',
            'name_en' => 'Bangladesh Secondary Teachers Association',
            'acronym' => 'BSTA',
            'status' => 'active',
            'show_on_website' => true,
        ]);

        $user = User::factory()->create([
            'status' => 'active',
            'password' => 'old-password-123',
        ]);

        $member = Member::factory()->create([
            'status' => 'active',
            'user_id' => $user->id,
            'organization_id' => $org->id,
            'division_id' => $division->id,
            'district_id' => $district->id,
            'member_code' => 'SKO-2026-9001',
            'member_type' => 'general',
            'name_bn' => 'মোঃ রফিকুল ইসলাম',
            'name_en' => 'Md. Rafiqul Islam',
            'nid' => '1986123405678',
            'phone' => '01712345678',
            'institution' => 'ধানমন্ডি সরকারি উচ্চ বিদ্যালয়',
            'current_organizational_post' => 'জেলা সহ-সভাপতি',
        ]);

        $member->organizations()->sync([
            $org->id => [
                'member_type' => 'general',
                'application_status' => 'approved',
                'starts_at' => now()->subMonth(),
                'expires_at' => now()->addMonths(10),
            ],
        ]);

        $application = MembershipApplication::where('member_id', $member->id)->firstOrFail();

        return compact('user', 'member', 'org', 'division', 'district', 'application');
    }

    public function test_active_member_profile_route_renders_dynamic_dashboard_and_all_portal_pages_return_ok(): void
    {
        $ctx = $this->createActiveMemberContext();

        Profession::factory()->create(['name_bn' => 'শিক্ষকতা', 'name_en' => 'Teaching']);
        Designation::factory()->create(['name_bn' => 'সহকারী শিক্ষক', 'name_en' => 'Assistant Teacher']);

        $committeeType = CommitteeType::create([
            'name_bn' => 'জেলা কমিটি',
            'name_en' => 'District Committee',
            'is_active' => true,
        ]);

        Committee::create([
            'organization_id' => $ctx['org']->id,
            'committee_type_id' => $committeeType->id,
            'division_id' => $ctx['division']->id,
            'district_id' => $ctx['district']->id,
            'name_bn' => 'ঢাকা জেলা নির্বাহী কমিটি',
            'name_en' => 'Dhaka District Executive Committee',
            'committee_status' => 'current',
            'is_active' => true,
        ]);

        Event::create([
            'title_bn' => 'কেন্দ্রীয় শিক্ষক সম্মেলন',
            'title_en' => 'Central Teachers Conference',
            'description_bn' => '<p>সম্মেলন বিবরণ</p>',
            'description_en' => '<p>Conference details</p>',
            'location_bn' => 'ঢাকা',
            'location_en' => 'Dhaka',
            'event_date' => now()->addDays(10)->toDateString(),
            'is_active' => true,
        ]);

        Notice::factory()->create([
            'title_bn' => 'জরুরি সদস্য বিজ্ঞপ্তি',
            'title_en' => 'Urgent Member Notice',
            'is_active' => true,
            'published_date' => now()->subDay()->toDateString(),
        ]);

        News::factory()->create([
            'title_bn' => 'বার্ষিক সাধারণ সভা সংবাদ',
            'title_en' => 'AGM News',
            'is_active' => true,
            'published_date' => now()->subDay()->toDateString(),
        ]);

        CentralInstruction::create([
            'organization_id' => $ctx['org']->id,
            'title_bn' => 'কেন্দ্রীয় নির্দেশনা ২০২৬',
            'title_en' => 'Central Instruction 2026',
            'issued_date' => now()->subDay()->toDateString(),
            'instruction_status' => 'active',
            'is_active' => true,
        ]);

        MembershipFee::create([
            'title_bn' => 'সাধারণ সদস্য বার্ষিক ফি',
            'title_en' => 'General Member Annual Fee',
            'subtitle_bn' => '৫০০ টাকা',
            'subtitle_en' => '500 BDT',
            'is_note' => false,
            'is_active' => true,
        ]);

        WebsiteItem::create([
            'type' => 'service',
            'title_bn' => 'সদস্যপদ সনদপত্র',
            'title_en' => 'Membership Certificate',
            'subtitle_bn' => 'সদস্য সনদ আবেদন',
            'subtitle_en' => 'Membership certificate request',
            'is_active' => true,
        ]);

        WebsiteItem::create([
            'type' => 'chairman',
            'title_bn' => 'অধ্যক্ষ মো: সেলিম ভূইয়া',
            'title_en' => 'Principal Md. Selim Bhuiyan',
            'subtitle_bn' => 'চেয়ারম্যান',
            'subtitle_en' => 'Chairman',
            'image_path' => 'uploads/website/banners/chairman-demo.png',
            'settings' => [
                'group' => 'profile',
                'signature_path' => 'uploads/website/signatures/chairman-sign-demo.png',
                'organization_bn' => 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)',
                'organization_en' => 'Teacher Employee Unity Alliance (SKO)',
            ],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($ctx['user'], 'member');

        // Compatibility requirement: /member-profile keeps view name 'frontend.profile'
        $this->get(route('frontend.profile'))
            ->assertOk()
            ->assertViewIs('frontend.profile')
            ->assertSee($ctx['member']->member_code)
            ->assertSee('ঢাকা');

        $this->get(route('member.id-card'))
            ->assertOk()
            ->assertSee('sko-id-card')
            ->assertSee('uploads/website/signatures/chairman-sign-demo.png', false)
            ->assertSee($ctx['member']->institution);

        foreach ([
            'member.dashboard',
            'member.profile',
            'member.edit-profile',
            'member.membership',
            'member.tracking',
            'member.committee',
            'member.events',
            'member.id-card',
            'member.notifications',
            'member.security',
            'member.payment',
            'member.payment-history',
            'member.renewal',
            'member.application',
            'member.services',
            'member.requests',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_active_member_can_update_safe_profile_fields_only(): void
    {
        $ctx = $this->createActiveMemberContext();

        $this->actingAs($ctx['user'], 'member');

        $response = $this->put(route('member.edit-profile.update'), [
            'phone' => '01811223344',
            'institution' => 'মতিঝিল সরকারি বালক উচ্চ বিদ্যালয়',
            'division_id' => $ctx['division']->id,
            // Attempt to tamper with protected fields:
            'nid' => '9999999999999',
            'name_en' => 'Tampered Name',
            'status' => 'suspended',
        ]);

        $response->assertRedirect(route('member.profile'));

        $ctx['member']->refresh();
        $this->assertSame('01811223344', $ctx['member']->phone);
        $this->assertSame('মতিঝিল সরকারি বালক উচ্চ বিদ্যালয়', $ctx['member']->institution);
        $this->assertSame('1986123405678', $ctx['member']->nid);
        $this->assertSame('Md. Rafiqul Islam', $ctx['member']->name_en);
        $this->assertSame('active', $ctx['member']->status);
    }

    public function test_active_member_can_submit_payment_and_view_it_in_history(): void
    {
        $ctx = $this->createActiveMemberContext();

        $this->actingAs($ctx['user'], 'member');

        $response = $this->post(route('member.payment.store'), [
            'organization_id' => $ctx['org']->id,
            'member_type' => 'general',
            'amount' => 500,
            'payment_method' => 'bKash',
            'transaction_id' => 'TRX-PORTAL-2026-001',
            'date' => now()->toDateString(),
        ]);

        $response->assertRedirect(route('member.payment-history'));

        $this->assertDatabaseHas('membership_payments', [
            'member_id' => $ctx['member']->id,
            'organization_id' => $ctx['org']->id,
            'transaction_id' => 'TRX-PORTAL-2026-001',
            'payment_status' => 'pending',
        ]);

        $this->get(route('member.payment-history', ['search' => 'TRX-PORTAL-2026-001']))
            ->assertOk()
            ->assertSee('TRX-PORTAL-2026-001');
    }

    public function test_active_member_can_change_password_with_valid_current_password(): void
    {
        $ctx = $this->createActiveMemberContext();

        $this->actingAs($ctx['user'], 'member');

        $this->put(route('member.security.password'), [
            'current_password' => 'wrong-password',
            'password' => 'new-secret-999',
            'password_confirmation' => 'new-secret-999',
        ])->assertSessionHasErrors('current_password');

        $this->put(route('member.security.password'), [
            'current_password' => 'old-password-123',
            'password' => 'new-secret-999',
            'password_confirmation' => 'new-secret-999',
        ])->assertRedirect(route('member.security'));

        $ctx['user']->refresh();
        $this->assertTrue(Hash::check('new-secret-999', $ctx['user']->password));
    }

    public function test_pending_member_cannot_access_member_portal_routes(): void
    {
        $user = User::factory()->create([
            'status' => 'active',
        ]);

        Member::factory()->create([
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $this->actingAs($user, 'member');

        $this->get(route('member.dashboard'))
            ->assertRedirect(route('frontend.profile'));
    }

    public function test_member_notifications_shows_only_logged_in_members_organizations_and_central_news(): void
    {
        $ctx = $this->createActiveMemberContext();

        $otherOrg = Organization::factory()->create([
            'name_bn' => 'অন্য সংগঠন',
            'name_en' => 'Other Organization',
            'acronym' => 'OTHER',
            'status' => 'active',
            'show_on_website' => true,
        ]);

        News::factory()->create([
            'organization_id' => $ctx['org']->id,
            'title_bn' => 'নিজ সংগঠনের বিশেষ সংবাদ',
            'title_en' => 'Own Organization Special News',
            'is_active' => true,
            'published_date' => now()->subDay()->toDateString(),
        ]);

        News::factory()->create([
            'organization_id' => $otherOrg->id,
            'title_bn' => 'অন্য সংগঠনের গোপন সংবাদ',
            'title_en' => 'Other Organization Hidden News',
            'is_active' => true,
            'published_date' => now()->subDay()->toDateString(),
        ]);

        News::factory()->create([
            'organization_id' => null,
            'title_bn' => 'কেন্দ্রীয় সাধারণ সংবাদ',
            'title_en' => 'Central General News',
            'is_active' => true,
            'published_date' => now()->subDay()->toDateString(),
        ]);

        $this->actingAs($ctx['user'], 'member');

        $this->get(route('member.notifications'))
            ->assertOk()
            ->assertSee('নিজ সংগঠনের বিশেষ সংবাদ')
            ->assertSee('কেন্দ্রীয় সাধারণ সংবাদ')
            ->assertDontSee('অন্য সংগঠনের গোপন সংবাদ');

        $this->get(route('member.notifications', ['organization' => $ctx['org']->id]))
            ->assertOk()
            ->assertSee('নিজ সংগঠনের বিশেষ সংবাদ')
            ->assertDontSee('কেন্দ্রীয় সাধারণ সংবাদ')
            ->assertDontSee('অন্য সংগঠনের গোপন সংবাদ');
    }

    public function test_member_can_submit_service_request_and_admin_can_filter_and_review_it(): void
    {
        $ctx = $this->createActiveMemberContext();

        $this->actingAs($ctx['user'], 'member');

        $this->post(route('member.requests.store'), [
            'organization_id' => $ctx['org']->id,
            'type' => 'welfare',
            'subject' => 'চিকিৎসা সহায়তা আবেদন',
            'details' => 'সদস্য কল্যাণ তহবিল থেকে চিকিৎসা সহায়তার জন্য আবেদন।',
        ])->assertRedirect(route('member.requests'));

        $requestRecord = MemberServiceRequest::where('member_id', $ctx['member']->id)->firstOrFail();

        $this->get(route('member.requests'))
            ->assertOk()
            ->assertSee('চিকিৎসা সহায়তা আবেদন');

        $this->get(route('member.tracking'))
            ->assertOk()
            ->assertSee('চিকিৎসা সহায়তা আবেদন');

        auth('member')->logout();

        $viewPermission = Permission::firstOrCreate(['name' => 'member-requests.view', 'guard_name' => 'web']);
        $updatePermission = Permission::firstOrCreate(['name' => 'member-requests.update', 'guard_name' => 'web']);

        $admin = User::factory()->create(['status' => 'active']);
        $admin->givePermissionTo([$viewPermission, $updatePermission]);

        $this->actingAs($admin, 'web');

        $this->get(route('admin.member-requests.index', [
            'search' => 'চিকিৎসা সহায়তা',
            'organization_id' => $ctx['org']->id,
            'type' => 'welfare',
            'status' => 'pending',
            'selected' => $requestRecord->id,
        ]))
            ->assertOk()
            ->assertSee('চিকিৎসা সহায়তা আবেদন')
            ->assertSee($ctx['member']->member_code);

        $this->put(route('admin.member-requests.update', $requestRecord), [
            'status' => 'completed',
            'admin_note' => 'অনুদানের আবেদন অনুমোদিত হয়েছে।',
        ])->assertRedirect();

        $requestRecord->refresh();
        $this->assertSame('completed', $requestRecord->status);
        $this->assertSame('অনুদানের আবেদন অনুমোদিত হয়েছে।', $requestRecord->admin_note);
        $this->assertNotNull($requestRecord->reviewed_at);
    }

    public function test_admin_can_view_and_print_member_id_card_with_chairman_signature(): void
    {
        $ctx = $this->createActiveMemberContext();

        WebsiteItem::create([
            'type' => 'chairman',
            'title_bn' => 'অধ্যক্ষ মো: সেলিম ভূইয়া',
            'title_en' => 'Principal Md. Selim Bhuiyan',
            'subtitle_bn' => 'চেয়ারম্যান',
            'subtitle_en' => 'Chairman',
            'settings' => [
                'group' => 'profile',
                'signature_path' => 'uploads/website/signatures/chairman-sign-demo.png',
                'organization_bn' => 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)',
                'organization_en' => 'Teacher Employee Unity Alliance (SKO)',
            ],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $admin = User::factory()->create(['status' => 'active']);
        $admin->givePermissionTo([
            Permission::firstOrCreate(['name' => 'members.view', 'guard_name' => 'web']),
            Permission::firstOrCreate(['name' => 'members.print', 'guard_name' => 'web']),
        ]);

        $this->actingAs($admin, 'web');

        $this->get(route('admin.members.index'))
            ->assertOk()
            ->assertSee(route('admin.members.id-card', $ctx['member']), false);

        $this->get(route('admin.members.id-card', $ctx['member']))
            ->assertOk()
            ->assertSee('id-card-print-actions')
            ->assertSee('sko-id-card')
            ->assertSee($ctx['member']->institution)
            ->assertSee('uploads/website/signatures/chairman-sign-demo.png', false)
            ->assertDontSee('<section class="qid-hero">', false);
    }
}
