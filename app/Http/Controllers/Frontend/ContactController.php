<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreContactMessageRequest;
use App\Models\Contact;
use App\Models\ContactBanner;
use App\Models\ContactMessage;
use App\Models\WebsiteItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $banner = ContactBanner::where('is_active', true)->latest('id')->first();
        $contact = Contact::where('is_active', true)->latest('id')->first();

        // Form, subject, website — ager moto WebsiteItem theke
        $sections = WebsiteItem::where('type', 'contact')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('settings.group');
        $socials = WebsiteItem::where('type', 'social-link')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

        return view('frontend.contact', compact('banner', 'contact', 'sections', 'socials'));
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $subject = WebsiteItem::where('type', 'contact')->where('is_active', true)->where('settings->group', 'subject')->findOrFail($request->validated('subject_id'));
        ContactMessage::create([...$request->safe()->only(['name', 'phone', 'email', 'subject_id', 'message']), 'subject_bn' => $subject->title_bn, 'subject_en' => $subject->title_en]);

        return to_route('frontend.contact')->with('success', ui('Your message has been received successfully'));
    }
}
