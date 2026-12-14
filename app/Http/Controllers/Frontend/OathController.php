<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\OathContent;
use Illuminate\View\View;

class OathController extends Controller
{
    public function __invoke(): View
    {
        $contents = OathContent::active()->get()->keyBy('content_key');

        return view('frontend.oath', compact('contents'));
    }
}
