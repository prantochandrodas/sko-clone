<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\MembershipDocument;
use App\Models\MembershipEligibility;
use App\Models\MembershipFee;
use App\Models\MembershipGuidelineBanner;
use App\Models\MembershipInstruction;
use App\Models\MembershipResponsibility;
use App\Models\MembershipStep;
use App\Models\MembershipType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

class MembershipGuidelineController extends Controller
{
    public function index(): View
    {
        // One table holds both the fee rows and the fee notice (is_note = true).
        $fees = $this->active(MembershipFee::class);

        return view('frontend.membership-guidelines', [
            'membershipBanner' => MembershipGuidelineBanner::query()->where('is_active', true)->latest('id')->first(),
            'types' => $this->active(MembershipType::class),
            'eligibilities' => $this->active(MembershipEligibility::class),
            'documents' => $this->active(MembershipDocument::class),
            'fees' => $fees->where('is_note', false)->values(),
            'feeNote' => $fees->firstWhere('is_note', true),
            'responsibilities' => $this->active(MembershipResponsibility::class),
            'steps' => $this->active(MembershipStep::class),
            'instructions' => $this->active(MembershipInstruction::class),
        ]);
    }

    /**
     * Active rows in display order.
     *
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $model
     */
    private function active(string $model): Collection
    {
        return $model::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
    }
}
