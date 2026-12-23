<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\AssociateOrganizationController;
use App\Http\Controllers\Frontend\CentralInstructionController;
use App\Http\Controllers\Frontend\ChairmanController;
use App\Http\Controllers\Frontend\CommitteeDirectoryController;
use App\Http\Controllers\Frontend\ConstitutionController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\EducationalResourceController;
use App\Http\Controllers\Frontend\EventController;
use App\Http\Controllers\Frontend\HistoryController;
use App\Http\Controllers\Frontend\MemberProfileController;
use App\Http\Controllers\Frontend\MemberRegistrationController;
use App\Http\Controllers\Frontend\MembershipGuidelineController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\NoticeController;
use App\Http\Controllers\Frontend\OathController;
use App\Http\Controllers\Frontend\OrganizationStructureController;
use App\Http\Controllers\Frontend\PratyusherAloController;
use App\Http\Controllers\Frontend\PublicationController;
use App\Http\Controllers\Frontend\VerifyMemberController;
use App\Http\Controllers\Frontend\WebsiteContentController;
use App\Http\Controllers\Member\MemberPaymentController;
use App\Http\Controllers\Member\MemberPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/about', AboutController::class)->name('frontend.about');
Route::get('/pratyusher-alo', PratyusherAloController::class)->name('frontend.pratyusher-alo');
Route::get('/associate-orgs', [AssociateOrganizationController::class, 'index'])->name('frontend.associate-orgs');
Route::get('/central-instructions', [CentralInstructionController::class, 'index'])->name('frontend.central-instructions');
Route::get('/central-instructions/{centralInstruction}', [CentralInstructionController::class, 'show'])->whereNumber('centralInstruction')->name('frontend.central-instructions.show');
Route::get('/chairman', ChairmanController::class)->name('frontend.chairman');
Route::get('/committee-details/{committee?}', [CommitteeDirectoryController::class, 'show'])->whereNumber('committee')->name('frontend.committee-details');
Route::get('/committee-details/{committee}/documents/{document}/download', [CommitteeDirectoryController::class, 'downloadDocument'])->whereNumber(['committee', 'document'])->name('frontend.committee-documents.download');
Route::get('/committee-directory', [CommitteeDirectoryController::class, 'index'])->name('frontend.committee-directory');
Route::get('/constitution', ConstitutionController::class)->name('frontend.constitution');
Route::get('/contact', [ContactController::class, 'index'])->name('frontend.contact');

Route::redirect('/event-details', '/events')->name('frontend.event-details');
Route::get('/events', [EventController::class, 'index'])->name('frontend.events');
Route::get('/educational-resources', EducationalResourceController::class)->name('frontend.educational-resources');
Route::get('/educational-resources/more', [EducationalResourceController::class, 'more'])->name('frontend.educational-resources.more');

Route::get('/former-committees', [CommitteeDirectoryController::class, 'former'])->name('frontend.former-committees');
Route::view('/guidelines', 'frontend.guidelines')->name('frontend.guidelines');
Route::get('/history', HistoryController::class)->name('frontend.history');
Route::get('/leadership', [WebsiteContentController::class, 'index'])->defaults('content_type', 'leader')->name('frontend.leadership');
Route::view('/member-login', 'frontend.login')->name('frontend.login');
Route::post('/member-login', [LoginController::class, 'memberStore'])->middleware(['guest:member', 'throttle:login'])->name('frontend.login.store');
Route::post('/member-logout', [LoginController::class, 'memberDestroy'])->middleware('auth:member')->name('frontend.logout');
Route::get('/member-profile/correction', [MemberProfileController::class, 'edit'])->middleware(['auth:member', 'active'])->name('frontend.profile.edit');
Route::put('/member-profile/correction', [MemberProfileController::class, 'update'])->middleware(['auth:member', 'active'])->name('frontend.profile.update');
Route::get('/member-profile', [MemberProfileController::class, 'show'])->middleware(['auth:member', 'active'])->name('frontend.profile');

Route::prefix('member')->name('member.')->middleware(['auth:member', 'active'])->group(function (): void {
    Route::get('/dashboard', [MemberPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [MemberPortalController::class, 'profile'])->name('profile');
    Route::get('/edit-profile', [MemberPortalController::class, 'editProfile'])->name('edit-profile');
    Route::put('/edit-profile', [MemberPortalController::class, 'updateProfile'])->name('edit-profile.update');
    Route::get('/membership', [MemberPortalController::class, 'membership'])->name('membership');
    Route::get('/tracking', [MemberPortalController::class, 'tracking'])->name('tracking');
    Route::get('/committee', [MemberPortalController::class, 'committee'])->name('committee');
    Route::get('/events', [MemberPortalController::class, 'events'])->name('events');
    Route::get('/id-card', [MemberPortalController::class, 'idCard'])->name('id-card');
    Route::get('/notifications', [MemberPortalController::class, 'notifications'])->name('notifications');
    Route::get('/renewal', [MemberPortalController::class, 'renewal'])->name('renewal');
    Route::get('/application', [MemberPortalController::class, 'application'])->name('application');
    Route::get('/services', [MemberPortalController::class, 'services'])->name('services');
    Route::get('/requests', [MemberPortalController::class, 'requests'])->name('requests');
    Route::post('/requests', [MemberPortalController::class, 'storeRequest'])->name('requests.store');
    Route::get('/security', [MemberPortalController::class, 'security'])->name('security');
    Route::put('/security/password', [MemberPortalController::class, 'updatePassword'])->name('security.password');
    Route::get('/payment', [MemberPaymentController::class, 'create'])->name('payment');
    Route::post('/payment', [MemberPaymentController::class, 'store'])->name('payment.store');
    Route::get('/payment-history', [MemberPaymentController::class, 'history'])->name('payment-history');
});
Route::get('/member-services', [WebsiteContentController::class, 'index'])->defaults('content_type', 'service')->name('frontend.member-services');
Route::get('/membership-guidelines', [MembershipGuidelineController::class, 'index'])
    ->name('frontend.membership-guidelines');
Route::view('/membership-renewal-service-details', 'frontend.membership-renewal-service-details')->name('frontend.membership-renewal-service-details');
Route::get('/news', [NewsController::class, 'index'])->name('frontend.news');
Route::view('/news-details', 'frontend.news-details')->name('frontend.news-details');
Route::get('/notices', [NoticeController::class, 'index'])->name('frontend.notices');
Route::get('/notices/{notice}', [NoticeController::class, 'show'])->whereNumber('notice')->name('frontend.notices.show');
Route::get('/oath', OathController::class)->name('frontend.oath');
Route::get('/org-details/{organization:slug?}', [AssociateOrganizationController::class, 'show'])->name('frontend.org-details');
Route::get('/org-structure', OrganizationStructureController::class)->name('frontend.org-structure');
Route::get('/publications', [PublicationController::class, 'index'])->name('frontend.publications');
Route::post('/publications/subscribe', [PublicationController::class, 'subscribe'])->middleware('throttle:5,1')->name('frontend.publications.subscribe');
Route::get('/publications/{publication}', [PublicationController::class, 'show'])->whereNumber('publication')->name('frontend.publications.show');
Route::get('/publications/{publication}/download', [PublicationController::class, 'download'])->whereNumber('publication')->name('frontend.publications.download');
Route::get('/registration', [MemberRegistrationController::class, 'create'])->name('frontend.registration');
Route::post('/registration/draft', [MemberRegistrationController::class, 'saveDraft'])->middleware('throttle:20,1')->name('frontend.registration.draft');
Route::delete('/registration/draft', [MemberRegistrationController::class, 'discardDraft'])->name('frontend.registration.draft.discard');
Route::post('/registration', [MemberRegistrationController::class, 'store'])->middleware('throttle:5,1')->name('frontend.registration.store');
Route::view('/secretary-general', 'frontend.secretary-general')->name('frontend.secretary-general');
Route::view('/service-details', 'frontend.service-details')->name('frontend.service-details');
Route::view('/verify-cert', 'frontend.verify-cert')->name('frontend.verify-cert');
Route::get('/verify-member', [VerifyMemberController::class, 'index'])->name('frontend.verify-member');
Route::post('/verify-member/check', [VerifyMemberController::class, 'verify'])->name('frontend.verify-member.check');
Route::get('/verify-member/print', [VerifyMemberController::class, 'print'])->name('frontend.verify-member.print');
Route::get('/verify-member/profile/{code}', [VerifyMemberController::class, 'profile'])
    ->name('frontend.verify-member.profile');
Route::get('/verify-member/pdf', [VerifyMemberController::class, 'pdf'])->name('frontend.verify-member.pdf');
Route::view('/verify-qr', 'frontend.verify-qr')->name('frontend.verify-qr');

Route::get('/news/{news}', [NewsController::class, 'show'])->whereNumber('news')->name('frontend.news.show');
Route::get('/events/{event}', [EventController::class, 'show'])->whereNumber('event')->name('frontend.events.show');

Route::get('/services/{websiteItem}', [WebsiteContentController::class, 'show'])->whereNumber('websiteItem')->defaults('content_type', 'service')->name('frontend.services.show');
Route::get('/leadership/{websiteItem}', [WebsiteContentController::class, 'show'])->whereNumber('websiteItem')->defaults('content_type', 'leader')->name('frontend.leadership.show');

Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('frontend.contact.store');
