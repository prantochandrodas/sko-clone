<?php

namespace App\Http\Controllers\Frontend;

use App\Helpers\MemberPdf;
use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\VerificationImportance;
use App\Models\VerificationWay;
use App\Models\VerifyMemberBanner;
use App\Models\VerifyStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerifyMemberController extends Controller
{
    public function index()
    {
        $verifyMemberBanner = VerifyMemberBanner::where('is_active', true)
            ->latest('id')
            ->first();

        $verificationWays = VerificationWay::active()->ordered()->get();
        $verifySteps = VerifyStep::active()->ordered()->get();
        $verificationImportances = VerificationImportance::active()->ordered()->get();

        return view('frontend.verify-member', compact(
            'verifyMemberBanner',
            'verificationWays',
            'verifySteps',
            'verificationImportances'
        ));
    }

    // সদস্য যাচাই (JSON ফলাফল)
    public function verify(Request $request)
    {
        $request->validate([
            'type'  => 'required|in:member_code,nid',
            'value' => 'required|string|max:40',
        ], [
            'value.required' => ui('এই ঘরটি পূরণ করুন'),
        ]);

        $value = $this->cleanValue($request->value);

        // NID শুধু ১০, ১৩ বা ১৭ সংখ্যার হবে
        if ($request->type == 'nid' && !preg_match('/^(\d{10}|\d{13}|\d{17})$/', $value)) {
            return response()->json([
                'errors' => ['value' => [ui('NID নম্বর ১০, ১৩ বা ১৭ সংখ্যার হতে হবে')]],
            ], 422);
        }

        $member = $this->findMember($request->type, $value);

        if (!$member) {
            return response()->json([
                'found'   => false,
                'message' => ui('এই তথ্য দিয়ে কোনো সদস্য পাওয়া যায়নি'),
            ]);
        }

        return response()->json([
            'found'       => true,
            'active'      => $member['active'],
            'member'      => $member,
            'verified_at' => now('Asia/Dhaka')->format('d-m-Y h:i A'),
        ]);
    }

    // পরিচয়পত্র প্রিন্ট পেজ
    public function print(Request $request)
    {
        $member = $this->findMember('member_code', $this->cleanValue($request->code));

        // সক্রিয় সদস্য ছাড়া প্রিন্ট হবে না
        if (!$member || !$member['active']) {
            abort(404);
        }

        $verifiedAt = now('Asia/Dhaka')->format('d-m-Y h:i A');

        return view('frontend.verify-member-print', compact('member', 'verifiedAt'));
    }

    public function profile($code)
    {
        $member = Member::with(['profession', 'designation', 'organization', 'organizations', 'division', 'district', 'upazila', 'metropolitan'])
            ->where('member_code', $code)
            ->firstOrFail();

        return view('frontend.verify-member-profile', compact('member'));
    }
    // পরিচয়পত্র PDF ডাউনলোড
    public function pdf(Request $request, MemberPdf $pdf)
    {
        $member = $this->findMember('member_code', $this->cleanValue($request->code));

        // সক্রিয় সদস্য ছাড়া PDF হবে না
        if (!$member || !$member['active']) {
            abort(404);
        }

        // PDF এ ছবি সরাসরি বসাতে হয়, তাই base64 করা হচ্ছে
        $member['photo'] = MemberPdf::imageData($member['photo_path']);

        $html = view('frontend.verify-member-print', [
            'member'     => $member,
            'verifiedAt' => now('Asia/Dhaka')->format('d-m-Y h:i A'),
            'pdf'        => true,
        ])->render();

        return response($pdf->render($html), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $member['member_code'] . '.pdf"',
            'Cache-Control'       => 'private, no-store',
        ]);
    }
    // বাংলা সংখ্যা ইংরেজি করা, স্পেস বাদ দেওয়া
    private function cleanValue($value)
    {
        $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        $value = str_replace($bn, $en, (string) $value);

        return strtoupper(str_replace(' ', '', $value));
    }

    // সদস্য খোঁজা (পাবলিক পেজ, তাই NID, ফোন, ঠিকানা পাঠানো হয় না)
    private function findMember($type, $value)
    {
        $member = DB::table('members')
            ->leftJoin('designations', 'designations.id', '=', 'members.designation_id')
            ->leftJoin('organizations', 'organizations.id', '=', 'members.organization_id')
            ->where('members.' . $type, $value)
            ->select(
                'members.*',
                'designations.name_bn as designation_bn',
                'designations.name_en as designation_en',
                'organizations.name_bn as organization_bn',
                'organizations.name_en as organization_en'
            )
            ->first();

        if (!$member) {
            return null;
        }

        $en     = app()->getLocale() === 'en';
        $active = $member->status === 'active';

        return [
            'member_code'  => $member->member_code,
            'name'         => $en ? $member->name_en : $member->name_bn,
            'father_name'  => $member->father_name,
            'mother_name'  => $member->mother_name,
            'school'       => $member->workplace ?: $member->institution,
            'designation'  => $en ? $member->designation_en : $member->designation_bn,
            'organization' => $en ? $member->organization_en : $member->organization_bn,
            'index_number' => $member->index_number,
            'org_post'     => $member->current_organizational_post,
            'photo'        => $member->photo_path ? asset($member->photo_path) : null,
            'photo_path'   => $member->photo_path,
            'active'       => $active,
            'status'       => $active ? ui('সক্রিয়') : ui('নিষ্ক্রিয়'),
        ];
    }
}
