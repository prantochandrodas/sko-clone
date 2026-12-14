<?php

namespace App\Http\Controllers\Frontend;

use App\Helpers\MemberRegistrationOptions;
use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\RegisterMemberRequest;
use App\Http\Requests\Frontend\SaveRegistrationDraftRequest;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class MemberRegistrationController extends Controller
{
    public function create(Request $request): View
    {
        return view('frontend.registration', [
            'registrationDraft' => $request->session()->get('member_registration_draft', []),
            ...MemberRegistrationOptions::all(),
        ]);
    }

    public function saveDraft(SaveRegistrationDraftRequest $request): RedirectResponse
    {
        $request->session()->put('member_registration_draft', $request->validated());

        return to_route('frontend.registration')->with('success', ui('Registration draft saved in this session'));
    }

    public function discardDraft(Request $request): RedirectResponse
    {
        $request->session()->forget('member_registration_draft');

        return to_route('frontend.registration')->with('status', ui('Registration draft discarded'));
    }

    public function store(RegisterMemberRequest $request): RedirectResponse
    {
        $uploads = [];
        try {
            foreach (['photo' => 'photos', 'nid_softcopy' => 'nid'] as $field => $folder) {
                if ($request->hasFile($field)) {
                    $uploads[$field.'_path'] = UploadHelper::upload($request->file($field), 'members/'.$folder);
                }
            }
            $member = DB::transaction(function () use ($request, $uploads): Member {
                $memberships = collect($request->validated('memberships', []));
                $primary = $memberships->first();
                $member = new Member($request->safe()->only(Member::FORM_FIELDS));
                $member->organization_id = $primary['organization_id'] ?? null;
                $member->member_type = $primary['member_type'] ?? null;
                $member->status = system_setting('auto_approve_membership', false) ? 'active' : 'pending';
                $member->declaration_accepted_at = now();
                foreach ($uploads as $field => $path) {
                    $member->$field = $path;
                }
                $member->save();
                $user = User::create([
                    'name' => $member->name_en, 'name_bn' => $member->name_bn,
                    'email' => $member->email, 'phone' => $member->phone,
                    'username' => strtolower($member->member_code),
                    'password' => $request->validated('password'),
                    'photo_path' => $member->photo_path, 'status' => 'active',
                    'access_scope' => 'selected', 'change_password' => false,
                ]);
                $member->user_id = $user->id;
                $member->save();
                $member->organizations()->sync($memberships->mapWithKeys(fn (array $row): array => [$row['organization_id'] => ['member_type' => $row['member_type'] ?? null, 'application_status' => MembershipApplication::initialStatus()]])->all());

                return $member;
            });
        } catch (Throwable $exception) {
            foreach ($uploads as $path) {
                Storage::disk('uploads')->delete(substr($path, 8));
            }
            throw $exception;
        }

        $request->session()->forget('member_registration_draft');

        return to_route('frontend.registration')->with('registration_code', $member->member_code)
            ->with('success', ui('সদস্য নিবন্ধন সফলভাবে সম্পন্ন হয়েছে').' '.$member->member_code);
    }
}
