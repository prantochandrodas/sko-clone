<?php

namespace App\Http\Controllers\Frontend;

use App\Helpers\MemberRegistrationOptions;
use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Member\MemberPortalController;
use App\Http\Requests\Frontend\CorrectMemberRequest;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class MemberProfileController extends Controller
{
    public function show(Request $request): View
    {
        $relations = ['profession', 'designation', 'organizations'];
        foreach (['organization', 'division', 'district', 'upazila', 'metropolitan', 'permanentDivision', 'permanentDistrict', 'permanentUpazila', 'permanentMetropolitan'] as $relation) {
            $relations[$relation] = function (Relation $query): void {
                $query->getQuery()->withoutGlobalScope('user-access');
            };
        }
        $member = $request->user('member')->member()->firstOrFail();
        $canCorrect = $member->canCorrectInformation();
        if ($member->status !== 'active' || $canCorrect) {
            $applications = MembershipApplication::where('member_id', $member->id)->with(['organization' => function (Relation $relation): void {
                $relation->getQuery()->withoutGlobalScope('user-access');
            }])->get();

            return view('frontend.member-status', compact('member', 'applications', 'canCorrect') + ['statusOnly' => true]);
        }

        return view('frontend.profile', MemberPortalController::dashboardData($member));
    }

    public function edit(Request $request): View
    {
        $member = $request->user('member')->member()->with('organizations')->firstOrFail();
        abort_unless($member->canCorrectInformation(), 403);
        $draft = $member->attributesToArray();
        $draft['birth_date'] = $member->birth_date?->toDateString();
        $draft['memberships'] = $member->organizations->map(fn (Organization $organization): array => ['organization_id' => $organization->id, 'member_type' => $organization->pivot->member_type])->all();
        $correctionRequests = MembershipApplication::where('member_id', $member->id)->where('application_status', 'correction')->pluck('review_note');

        return view('frontend.registration', [...MemberRegistrationOptions::all(), 'correctingMember' => $member, 'correctionRequests' => $correctionRequests, 'registrationDraft' => $draft, 'statusOnly' => true]);
    }

    public function update(CorrectMemberRequest $request): RedirectResponse
    {
        $uploads = [];
        $oldUploads = [];
        try {
            foreach (['photo' => 'photos', 'nid_softcopy' => 'nid'] as $field => $folder) {
                if ($request->hasFile($field)) {
                    $uploads[$field.'_path'] = UploadHelper::upload($request->file($field), 'members/'.$folder);
                }
            }
            DB::transaction(function () use ($request, $uploads, &$oldUploads): void {
                $member = $request->user('member')->member()->lockForUpdate()->firstOrFail();
                abort_unless($member->canCorrectInformation(), 403);
                $corrections = MembershipApplication::where('member_id', $member->id)->where('application_status', 'correction')->orderBy('organization_id')->lockForUpdate()->get();
                $oldUploads = $member->only(['photo_path', 'nid_softcopy_path']);
                $fields = array_diff(Member::FORM_FIELDS, ['organization_id', 'member_type', 'status']);
                $member->fill($request->safe()->only($fields));
                foreach ($uploads as $field => $path) {
                    $member->$field = $path;
                }
                $member->declaration_accepted_at = now();
                $member->save();
                foreach ($corrections as $application) {
                    $history = $application->review_history ?? [];
                    $history[] = ['from' => 'correction', 'status' => 'pending', 'reviewer_id' => $request->user('member')->id, 'reviewer' => $member->displayName(), 'actor_type' => 'member', 'remarks' => ui('Member submitted corrected information'), 'at' => now()->toIso8601String()];
                    DB::table('member_organization')->where('member_id', $member->id)->where('organization_id', $application->organization_id)->update(['application_status' => 'pending', 'review_note' => null, 'reviewed_at' => null, 'reviewed_by' => null, 'review_history' => json_encode($history, JSON_THROW_ON_ERROR), 'updated_at' => now()]);
                }
                $member->syncApplicationStatus();
                $request->user('member')->update(['name' => $member->name_en, 'name_bn' => $member->name_bn, 'email' => $member->email, 'phone' => $member->phone, 'photo_path' => $member->photo_path]);
            });
        } catch (Throwable $exception) {
            foreach ($uploads as $path) {
                Storage::disk('uploads')->delete(substr($path, 8));
            }
            throw $exception;
        }
        foreach ($uploads as $field => $path) {
            $oldPath = $oldUploads[$field] ?? null;
            if ($oldPath && $oldPath !== $path && str_starts_with($oldPath, 'uploads/members/')) {
                Storage::disk('uploads')->delete(substr($oldPath, 8));
            }
        }

        return to_route('frontend.profile')->with('success', ui('Corrections submitted for review'));
    }
}
