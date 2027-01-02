<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\CentralInstructionCategoryController;
use App\Http\Controllers\Admin\CentralInstructionController;
use App\Http\Controllers\Admin\CommitteeController;
use App\Http\Controllers\Admin\CommitteeDesignationController;
use App\Http\Controllers\Admin\CommitteeLevelController;
use App\Http\Controllers\Admin\CommitteeMemberApplicationController;
use App\Http\Controllers\Admin\CommitteeTypeController;
use App\Http\Controllers\Admin\ContactBannerController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DesignationController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GeographicAreaController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MemberDocumentManagementController;
use App\Http\Controllers\Admin\MemberServiceRequestController;
use App\Http\Controllers\Admin\MembershipApplicationController;
use App\Http\Controllers\Admin\MembershipDocumentController;
use App\Http\Controllers\Admin\MembershipEligibilityController;
use App\Http\Controllers\Admin\MembershipFeeController;
use App\Http\Controllers\Admin\MembershipGuidelineBannerController;
use App\Http\Controllers\Admin\MembershipGuidelineController;
use App\Http\Controllers\Admin\MembershipInstructionController;
use App\Http\Controllers\Admin\MembershipPaymentController;
use App\Http\Controllers\Admin\MembershipResponsibilityController;
use App\Http\Controllers\Admin\MembershipStepController;
use App\Http\Controllers\Admin\MembershipTypeController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\NoticeBannerController;
use App\Http\Controllers\Admin\NoticeCategoryController;
use App\Http\Controllers\Admin\NoticeController;
use App\Http\Controllers\Admin\OathContentController;
use App\Http\Controllers\Admin\OrganizationBannerController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\OrganizationObjectiveController;
use App\Http\Controllers\Admin\OrganizationStatController;
use App\Http\Controllers\Admin\OrganizationTypeController;
use App\Http\Controllers\Admin\OrganizationUnitController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PratyusherAloController;
use App\Http\Controllers\Admin\ProfessionController;
use App\Http\Controllers\Admin\PublicationBannerController;
use App\Http\Controllers\Admin\PublicationCategoryController;
use App\Http\Controllers\Admin\PublicationController;
use App\Http\Controllers\Admin\PublicationLinkController;
use App\Http\Controllers\Admin\PublicationSubscriberController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SystemSettingController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\Admin\VerificationImportanceController;
use App\Http\Controllers\Admin\VerificationWayController;
use App\Http\Controllers\Admin\VerifyMemberBannerController;
use App\Http\Controllers\Admin\VerifyStepController;
use App\Http\Controllers\Admin\WebsiteItemController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Frontend\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
require __DIR__.'/frontend.php';
Route::post('/locale', [TranslationController::class, 'locale'])->name('locale.update');

Route::middleware('guest:web')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth:web')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth:web', 'active'])->group(function (): void {
    Route::resource('contacts', ContactController::class)
        ->except('show')
        ->middlewareFor('index', 'can:contacts.view')
        ->middlewareFor(['create', 'store'], 'can:contacts.create')
        ->middlewareFor(['edit', 'update'], 'can:contacts.edit')
        ->middlewareFor('destroy', 'can:contacts.delete');
    Route::resource('contact-banners', ContactBannerController::class)
        ->except('show')
        ->middlewareFor('index', 'can:contact-banners.view')
        ->middlewareFor(['create', 'store'], 'can:contact-banners.create')
        ->middlewareFor(['edit', 'update'], 'can:contact-banners.edit')
        ->middlewareFor('destroy', 'can:contact-banners.delete');
    Route::resource('contact-messages', ContactMessageController::class)->only(['index', 'show', 'update', 'destroy'])
        ->middlewareFor(['index', 'show'], 'can:contact-messages.view')
        ->middlewareFor('update', 'can:contact-messages.edit')
        ->middlewareFor('destroy', 'can:contact-messages.delete');
    Route::resource('events', EventController::class)->except('show')
        ->middlewareFor('index', 'can:events.view')
        ->middlewareFor(['create', 'store'], 'can:events.create')
        ->middlewareFor(['edit', 'update'], 'can:events.edit')
        ->middlewareFor('destroy', 'can:events.delete');
    Route::resource('guideline-types', MembershipTypeController::class)->except('show')
        ->middlewareFor('index', 'can:news.view')
        ->middlewareFor(['create', 'store'], 'can:news.create')
        ->middlewareFor(['edit', 'update'], 'can:news.edit')
        ->middlewareFor('destroy', 'can:news.delete');
    Route::resource('news', NewsController::class)->except('show')
        ->middlewareFor('index', 'can:news.view')
        ->middlewareFor(['create', 'store'], 'can:news.create')
        ->middlewareFor(['edit', 'update'], 'can:news.edit')
        ->middlewareFor('destroy', 'can:news.delete');
    Route::resource('notice-categories', NoticeCategoryController::class)->except('show')
        ->middlewareFor('index', 'can:notice-categories.view')
        ->middlewareFor(['create', 'store'], 'can:notice-categories.create')
        ->middlewareFor(['edit', 'update'], 'can:notice-categories.edit')
        ->middlewareFor('destroy', 'can:notice-categories.delete');
    Route::resource('notices', NoticeController::class)->except('show')
        ->middlewareFor('index', 'can:notices.view')
        ->middlewareFor(['create', 'store'], 'can:notices.create')
        ->middlewareFor(['edit', 'update'], 'can:notices.edit')
        ->middlewareFor('destroy', 'can:notices.delete');
    Route::resource('notice-banners', NoticeBannerController::class)
        ->except('show')
        ->middlewareFor('index', 'can:notice-banners.view')
        ->middlewareFor(['create', 'store'], 'can:notice-banners.create')
        ->middlewareFor(['edit', 'update'], 'can:notice-banners.edit')
        ->middlewareFor('destroy', 'can:notice-banners.delete');
    Route::resource('central-instruction-categories', CentralInstructionCategoryController::class)->except('show')
        ->middlewareFor('index', 'can:central-instruction-categories.view')
        ->middlewareFor(['create', 'store'], 'can:central-instruction-categories.create')
        ->middlewareFor(['edit', 'update'], 'can:central-instruction-categories.edit')
        ->middlewareFor('destroy', 'can:central-instruction-categories.delete');
    Route::resource('central-instructions', CentralInstructionController::class)->except('show')
        ->middlewareFor('index', 'can:central-instructions.view')
        ->middlewareFor(['create', 'store'], 'can:central-instructions.create')
        ->middlewareFor(['edit', 'update'], 'can:central-instructions.edit')
        ->middlewareFor('destroy', 'can:central-instructions.delete');
    Route::resource('oath-contents', OathContentController::class)->except('show')
        ->middlewareFor('index', 'can:oath-contents.view')
        ->middlewareFor(['create', 'store'], 'can:oath-contents.create')
        ->middlewareFor(['edit', 'update'], 'can:oath-contents.edit')
        ->middlewareFor('destroy', 'can:oath-contents.delete');
    Route::resource('pratyusher-alo', PratyusherAloController::class)->except('show')
        ->parameters(['pratyusher-alo' => 'document'])
        ->middlewareFor('index', 'can:pratyusher-alo.view')
        ->middlewareFor(['create', 'store'], 'can:pratyusher-alo.create')
        ->middlewareFor(['edit', 'update'], 'can:pratyusher-alo.edit')
        ->middlewareFor('destroy', 'can:pratyusher-alo.delete');
    Route::resource('publication-categories', PublicationCategoryController::class)->except('show')
        ->middlewareFor('index', 'can:publication-categories.view')
        ->middlewareFor(['create', 'store'], 'can:publication-categories.create')
        ->middlewareFor(['edit', 'update'], 'can:publication-categories.edit')
        ->middlewareFor('destroy', 'can:publication-categories.delete');
    Route::resource('publication-banners', PublicationBannerController::class)
        ->except('show')
        ->middlewareFor('index', 'can:publication-banners.view')
        ->middlewareFor(['create', 'store'], 'can:publication-banners.create')
        ->middlewareFor(['edit', 'update'], 'can:publication-banners.edit')
        ->middlewareFor('destroy', 'can:publication-banners.delete');
    Route::resource('membership-guideline-banners', MembershipGuidelineBannerController::class)
        ->except('show')
        ->middlewareFor('index', 'can:membership-guideline-banners.view')
        ->middlewareFor(['create', 'store'], 'can:membership-guideline-banners.create')
        ->middlewareFor(['edit', 'update'], 'can:membership-guideline-banners.edit')
        ->middlewareFor('destroy', 'can:membership-guideline-banners.delete');
    Route::resource('publications', PublicationController::class)->except('show')
        ->middlewareFor('index', 'can:publications.view')
        ->middlewareFor(['create', 'store'], 'can:publications.create')
        ->middlewareFor(['edit', 'update'], 'can:publications.edit')
        ->middlewareFor('destroy', 'can:publications.delete');
    Route::get('publications-link', [PublicationLinkController::class, 'index'])
        ->name('publications-link.index')
        ->middleware('can:publications-link.view');

    Route::put('publications-link/{id}', [PublicationLinkController::class, 'update'])
        ->name('publications-link.update')
        ->middleware('can:publications-link.edit');
    Route::resource('publication-subscribers', PublicationSubscriberController::class)->only(['index', 'destroy'])
        ->middlewareFor('index', 'can:publication-subscribers.view')
        ->middlewareFor('destroy', 'can:publication-subscribers.delete');
    Route::resource('membership-guidelines', MembershipGuidelineController::class)->except('show')
        ->middlewareFor('index', 'can:membership-guidelines.view')
        ->middlewareFor(['create', 'store'], 'can:membership-guidelines.create')
        ->middlewareFor(['edit', 'update'], 'can:membership-guidelines.edit')
        ->middlewareFor('destroy', 'can:membership-guidelines.delete');
    Route::resource('website-items', WebsiteItemController::class)->except('show')
        ->middlewareFor(['create', 'store'], 'can:website.create')
        ->middlewareFor(['edit', 'update'], 'can:website.edit')
        ->middlewareFor('destroy', 'can:website.delete');
    Route::resource('membership-types', MembershipTypeController::class)->except('show')
        ->middlewareFor('index', 'can:membership-types.view')
        ->middlewareFor(['create', 'store'], 'can:membership-types.create')
        ->middlewareFor(['edit', 'update'], 'can:membership-types.edit')
        ->middlewareFor('destroy', 'can:membership-types.delete');
    Route::resource('guideline-steps', MembershipStepController::class)->except('show')
        ->middlewareFor('index', 'can:membership-steps.view')
        ->middlewareFor(['create', 'store'], 'can:membership-steps.create')
        ->middlewareFor(['edit', 'update'], 'can:membership-steps.edit')
        ->middlewareFor('destroy', 'can:membership-steps.delete');
    Route::resource('guideline-eligibilities', MembershipEligibilityController::class)->except('show')
        ->middlewareFor('index', 'can:membership-eligibilities.view')
        ->middlewareFor(['create', 'store'], 'can:membership-eligibilities.create')
        ->middlewareFor(['edit', 'update'], 'can:membership-eligibilities.edit')
        ->middlewareFor('destroy', 'can:membership-eligibilities.delete');
    Route::resource('guideline-documents', MembershipDocumentController::class)->except('show')
        ->middlewareFor('index', 'can:membership-documents.view')
        ->middlewareFor(['create', 'store'], 'can:membership-documents.create')
        ->middlewareFor(['edit', 'update'], 'can:membership-documents.edit')
        ->middlewareFor('destroy', 'can:membership-documents.delete');
    Route::resource('guideline-fees', MembershipFeeController::class)->except('show')
        ->middlewareFor('index', 'can:membership-fees.view')
        ->middlewareFor(['create', 'store'], 'can:membership-fees.create')
        ->middlewareFor(['edit', 'update'], 'can:membership-fees.edit')
        ->middlewareFor('destroy', 'can:membership-fees.delete');
    Route::resource('guideline-responsibilities', MembershipResponsibilityController::class)->except('show')
        ->middlewareFor('index', 'can:membership-responsibilities.view')
        ->middlewareFor(['create', 'store'], 'can:membership-responsibilities.create')
        ->middlewareFor(['edit', 'update'], 'can:membership-responsibilities.edit')
        ->middlewareFor('destroy', 'can:membership-responsibilities.delete');
    Route::resource('guideline-instructions', MembershipInstructionController::class)->except('show')
        ->middlewareFor('index', 'can:membership-instructions.view')
        ->middlewareFor(['create', 'store'], 'can:membership-instructions.create')
        ->middlewareFor(['edit', 'update'], 'can:membership-instructions.edit')
        ->middlewareFor('destroy', 'can:membership-instructions.delete');
    Route::resource('professions', ProfessionController::class)->except('show')
        ->middlewareFor('index', 'can:professions.view')
        ->middlewareFor(['create', 'store'], 'can:professions.create')
        ->middlewareFor(['edit', 'update'], 'can:professions.edit')
        ->middlewareFor('destroy', 'can:professions.delete');
    Route::resource('designations', DesignationController::class)->except('show')
        ->middlewareFor('index', 'can:designations.view')
        ->middlewareFor(['create', 'store'], 'can:designations.create')
        ->middlewareFor(['edit', 'update'], 'can:designations.edit')
        ->middlewareFor('destroy', 'can:designations.delete');
    Route::resource('organization-types', OrganizationTypeController::class)->except('show')
        ->middlewareFor('index', 'can:organization-types.view')
        ->middlewareFor(['create', 'store'], 'can:organization-types.create')
        ->middlewareFor(['edit', 'update'], 'can:organization-types.edit')
        ->middlewareFor('destroy', 'can:organization-types.delete');
    Route::resource('verification-ways', VerificationWayController::class)->except('show')
        ->middlewareFor('index', 'can:verification-ways.view')
        ->middlewareFor(['create', 'store'], 'can:verification-ways.create')
        ->middlewareFor(['edit', 'update'], 'can:verification-ways.edit')
        ->middlewareFor('destroy', 'can:verification-ways.delete');
    Route::resource('verify-steps', VerifyStepController::class)->except('show')
        ->middlewareFor('index', 'can:verify-steps.view')
        ->middlewareFor(['create', 'store'], 'can:verify-steps.create')
        ->middlewareFor(['edit', 'update'], 'can:verify-steps.edit')
        ->middlewareFor('destroy', 'can:verify-steps.delete');
    Route::resource('verification-importances', VerificationImportanceController::class)->except('show')
        ->middlewareFor('index', 'can:verification-importances.view')
        ->middlewareFor(['create', 'store'], 'can:verification-importances.create')
        ->middlewareFor(['edit', 'update'], 'can:verification-importances.edit')
        ->middlewareFor('destroy', 'can:verification-importances.delete');
    Route::resource('organization-banners', OrganizationBannerController::class)
        ->except('show')
        ->middlewareFor('index', 'can:organization-banners.view')
        ->middlewareFor(['create', 'store'], 'can:organization-banners.create')
        ->middlewareFor(['edit', 'update'], 'can:organization-banners.edit')
        ->middlewareFor('destroy', 'can:organization-banners.delete');
    Route::resource('organization-stats', OrganizationStatController::class)
        ->except('show')
        ->middlewareFor('index', 'can:organization-stats.view')
        ->middlewareFor(['create', 'store'], 'can:organization-stats.create')
        ->middlewareFor(['edit', 'update'], 'can:organization-stats.edit')
        ->middlewareFor('destroy', 'can:organization-stats.delete');
    Route::resource('organization-objectives', OrganizationObjectiveController::class)
        ->except('show')
        ->middlewareFor('index', 'can:organization-objectives.view')
        ->middlewareFor(['create', 'store'], 'can:organization-objectives.create')
        ->middlewareFor(['edit', 'update'], 'can:organization-objectives.edit')
        ->middlewareFor('destroy', 'can:organization-objectives.delete');

    Route::resource('committee-types', CommitteeTypeController::class)
        ->except('show')
        ->middlewareFor('index', 'can:committee-types.view')
        ->middlewareFor(['create', 'store'], 'can:committee-types.create')
        ->middlewareFor(['edit', 'update'], 'can:committee-types.edit')
        ->middlewareFor('destroy', 'can:committee-types.delete');
    Route::resource('committee-levels', CommitteeLevelController::class)
        ->except('show')
        ->middlewareFor('index', 'can:committee-levels.view')
        ->middlewareFor(['create', 'store'], 'can:committee-levels.create')
        ->middlewareFor(['edit', 'update'], 'can:committee-levels.edit')
        ->middlewareFor('destroy', 'can:committee-levels.delete');
    Route::resource('committee-designations', CommitteeDesignationController::class)
        ->except('show')
        ->middlewareFor('index', 'can:committee-designations.view')
        ->middlewareFor(['create', 'store'], 'can:committee-designations.create')
        ->middlewareFor(['edit', 'update'], 'can:committee-designations.edit')
        ->middlewareFor('destroy', 'can:committee-designations.delete');
    Route::get('committees/approvals', [CommitteeController::class, 'approvals'])
        ->middleware('can:committees.view')
        ->name('committees.approvals');
    Route::post('committees/approvals/bulk-decide', [CommitteeController::class, 'bulkDecideApproval'])
        ->middleware('can:committees.approve')
        ->name('committees.approval.bulk-decide');
    Route::post('committees/{committee}/approval', [CommitteeController::class, 'decideApproval'])
        ->middleware('can:committees.approve')
        ->name('committees.approval.decide');
    Route::get('committees/member-applications', [CommitteeMemberApplicationController::class, 'index'])
        ->middleware('can:committee-applications.view')
        ->name('committees.member-applications.index');
    Route::get('committees/member-applications/create', [CommitteeMemberApplicationController::class, 'create'])
        ->middleware('can:committee-applications.create')
        ->name('committees.member-applications.create');
    Route::post('committees/member-applications', [CommitteeMemberApplicationController::class, 'store'])
        ->middleware('can:committee-applications.create')
        ->name('committees.member-applications.store');
    Route::get('committees/member-applications/{application}', [CommitteeMemberApplicationController::class, 'show'])
        ->middleware('can:committee-applications.view')
        ->name('committees.member-applications.show');
    Route::get('committees/member-applications/{application}/document', [CommitteeMemberApplicationController::class, 'document'])
        ->middleware('can:committee-applications.view')
        ->name('committees.member-applications.document');
    Route::post('committees/member-applications/{application}/decide', [CommitteeMemberApplicationController::class, 'decide'])
        ->middleware('can:committee-applications.approve')
        ->name('committees.member-applications.decide');
    Route::get('committees/members', [CommitteeController::class, 'membersIndex'])
        ->middleware('can:committee-members.view')
        ->name('committees.members.index');
    Route::get('committees/members/print', [CommitteeController::class, 'printMembers'])
        ->middleware('can:committee-members.view')
        ->name('committees.members.print');
    Route::post('committees/members', [CommitteeController::class, 'storeAnyMember'])
        ->middleware('can:committees.edit')
        ->name('committees.members.quick-store');
    Route::get('committees/import-template/{format}', [CommitteeController::class, 'downloadImportTemplate'])
        ->whereIn('format', ['xlsx', 'csv'])
        ->middleware('can:committees.create')
        ->name('committees.import-template');
    Route::post('committees/import', [CommitteeController::class, 'importCommittees'])
        ->middleware('can:committees.create')
        ->name('committees.import');
    Route::get('committees/export', [CommitteeController::class, 'exportCsv'])
        ->middleware('can:committees.view')
        ->name('committees.export');
    Route::get('committees/print', [CommitteeController::class, 'printList'])
        ->middleware('can:committees.view')
        ->name('committees.print');
    Route::get('committees/pdf', [CommitteeController::class, 'listPdf'])
        ->middleware('can:committees.view')
        ->name('committees.pdf');
    Route::get('committees/member-search', [CommitteeController::class, 'memberSearch'])
        ->name('committees.member-search');
    Route::resource('committees', CommitteeController::class)
        ->middlewareFor(['index', 'show'], 'can:committees.view')
        ->middlewareFor(['create', 'store'], 'can:committees.create')
        ->middlewareFor(['edit', 'update'], 'can:committees.edit')
        ->middlewareFor('destroy', 'can:committees.delete');
    Route::get('committees/{committee}/print', [CommitteeController::class, 'printCommittee'])
        ->middleware('can:committees.view')
        ->name('committees.show.print');
    Route::get('committees/{committee}/pdf', [CommitteeController::class, 'committeePdf'])
        ->middleware('can:committees.view')
        ->name('committees.show.pdf');
    Route::post('committees/{committee}/members', [CommitteeController::class, 'storeMember'])
        ->middleware('can:committees.edit')
        ->name('committees.members.store');
    Route::put('committees/{committee}/members/{committeeMember}', [CommitteeController::class, 'updateMember'])
        ->middleware('can:committees.edit')
        ->name('committees.members.update');
    Route::delete('committees/{committee}/members/{committeeMember}', [CommitteeController::class, 'destroyMember'])
        ->middleware('can:committees.edit')
        ->name('committees.members.destroy');
    Route::post('committees/{committee}/members/import', [CommitteeController::class, 'importMembers'])
        ->middleware('can:committees.edit')
        ->name('committees.members.import');
    Route::post('committees/{committee}/documents', [CommitteeController::class, 'storeDocument'])
        ->middleware('can:committees.edit')
        ->name('committees.documents.store');
    Route::get('committees/{committee}/documents/{document}/download', [CommitteeController::class, 'downloadDocument'])
        ->middleware('can:committees.view')
        ->name('committees.documents.download');
    Route::delete('committees/{committee}/documents/{document}', [CommitteeController::class, 'destroyDocument'])
        ->middleware('can:committees.edit')
        ->name('committees.documents.destroy');
    Route::get('/translations', [TranslationController::class, 'index'])->middleware('can:translations.view')->name('translations.index');
    Route::put('/translations/{translation}', [TranslationController::class, 'update'])->middleware('can:translations.edit')->name('translations.update');
    Route::get('/dashboard/central', [AnalyticsController::class, 'index'])->middleware('can:dashboard.central')->name('dashboard.central');
    Route::get('/dashboard/organization', [AnalyticsController::class, 'index'])->middleware('can:dashboard.organization')->name('dashboard.organization');
    Route::get('/dashboard/analytics', [AnalyticsController::class, 'index'])->middleware('can:dashboard.analytics')->name('dashboard.analytics');
    Route::get('/organizations/activation', [OrganizationController::class, 'index'])->middleware('can:organizations.status')->name('organizations.activation');
    Route::resource('organizations', OrganizationController::class)->middlewareFor(['index', 'show'], 'can:organizations.view')->middlewareFor(['create', 'store'], 'can:organizations.create')->middlewareFor(['edit', 'update'], 'can:organizations.edit')->middlewareFor('destroy', 'can:organizations.delete');
    Route::patch('/organizations/{organization}/status', [OrganizationController::class, 'status'])->middleware('can:organizations.status')->name('organizations.status');
    Route::post('/organizations/{organization}/generate-committees', [OrganizationController::class, 'generateCommittees'])->middleware('can:committees.create')->name('organizations.generate-committees');
    Route::get('/geography/{type}', [GeographicAreaController::class, 'index'])->whereIn('type', ['division', 'district', 'upazila', 'metropolitan'])->name('geography.index');
    Route::post('/geography/{type}', [GeographicAreaController::class, 'store'])->whereIn('type', ['division', 'district', 'upazila', 'metropolitan'])->name('geography.store');
    Route::put('/geography/{type}/{area}', [GeographicAreaController::class, 'update'])->whereIn('type', ['division', 'district', 'upazila', 'metropolitan'])->name('geography.update');
    Route::delete('/geography/{type}/{area}', [GeographicAreaController::class, 'destroy'])->whereIn('type', ['division', 'district', 'upazila', 'metropolitan'])->name('geography.destroy');
    Route::get('/units/hierarchy', [OrganizationUnitController::class, 'index'])->middleware('can:units.view')->name('units.hierarchy');
    Route::resource('units', OrganizationUnitController::class)->only(['index', 'store', 'update', 'destroy'])->middlewareFor('index', 'can:units.view')->middlewareFor('store', 'can:units.create')->middlewareFor('update', 'can:units.edit')->middlewareFor('destroy', 'can:units.delete');
    Route::get('/settings', [SystemSettingController::class, 'index'])->middleware('can:settings.view')->name('settings.index');
    Route::get('/settings/edit', [SystemSettingController::class, 'edit'])->middleware('can:settings.edit')->name('settings.edit');
    Route::match(['put', 'patch'], '/settings', [SystemSettingController::class, 'update'])->middleware('can:settings.edit')->name('settings.update');

    Route::resource('verify-member-banners', VerifyMemberBannerController::class)
        ->except('show')
        ->middlewareFor('index', 'can:verify-member-banners.view')
        ->middlewareFor(['create', 'store'], 'can:verify-member-banners.create')
        ->middlewareFor(['edit', 'update'], 'can:verify-member-banners.edit')
        ->middlewareFor('destroy', 'can:verify-member-banners.delete');
    Route::post('/member', [MemberController::class, 'store'])->middleware('can:persons.create')->name('member.store');
    Route::get('/member/{person}', [MemberController::class, 'personProfile'])->whereNumber('person')->name('member.show');
    Route::get('/members', [MemberController::class, 'index'])->middleware('can:members.view')->name('members.index');
    Route::post('/member/{person}/organizations', [MemberController::class, 'addOrganization'])->whereNumber('person')->middleware('can:persons.edit')->name('member.organizations.store');
    Route::post('/member/{person}/payments', [MembershipPaymentController::class, 'store'])->whereNumber('person')->middleware(['can:membership-payments.view', 'can:membership-applications.decide'])->name('member.payments.store');
    Route::get('/members/print', [MemberController::class, 'printList'])->middleware('can:members.print')->name('members.print');
    Route::get('/members/pdf', [MemberController::class, 'listPdf'])->middleware('can:members.pdf')->name('members.pdf');
    Route::get('/members/{member}/edit', [MemberController::class, 'edit'])->whereNumber('member')->middleware('can:persons.edit')->name('members.edit');
    Route::put('/members/status', [MemberController::class, 'bulkStatus'])->middleware(['can:members.view', 'can:persons.edit'])->name('members.status.bulk');
    Route::put('/members/{member}/status', [MemberController::class, 'updateStatus'])->whereNumber('member')->middleware('can:persons.edit')->name('members.status.update');
    Route::put('/members/{member}', [MemberController::class, 'update'])->whereNumber('member')->middleware('can:persons.edit')->name('members.update');
    Route::get('/members/{member}', [MemberController::class, 'detail'])->whereNumber('member')->middleware('can:members.view')->name('members.show');
    Route::get('/members/{member}/print', [MemberController::class, 'printMember'])->whereNumber('member')->middleware('can:members.print')->name('members.show.print');
    Route::get('/members/{member}/id-card', [MemberController::class, 'printIdCard'])->whereNumber('member')->middleware('can:members.print')->name('members.id-card');
    Route::get('/members/{member}/pdf', [MemberController::class, 'memberPdf'])->whereNumber('member')->middleware('can:members.pdf')->name('members.show.pdf');

    Route::post('/membership-applications/bulk-decision', [MembershipApplicationController::class, 'bulk'])->middleware(['can:membership-applications.view', 'can:membership-applications.decide'])->name('membership-applications.bulk');
    Route::get('/membership-applications', [MembershipApplicationController::class, 'index'])->middleware('can:membership-applications.view')->name('membership-applications.index');
    Route::get('/membership-applications/print', [MembershipApplicationController::class, 'printList'])->middleware('can:membership-applications.view')->name('membership-applications.print');
    Route::get('/member-requests', [MemberServiceRequestController::class, 'index'])->middleware('can:member-requests.view')->name('member-requests.index');
    Route::put('/member-requests/{memberRequest}', [MemberServiceRequestController::class, 'update'])->middleware('can:member-requests.update')->name('member-requests.update');
    Route::get('/membership-applications/{person}/review', [MembershipApplicationController::class, 'show'])->whereNumber('person')->middleware('can:membership-applications.review')->name('membership-applications.show');
    Route::get('/membership-applications/{person}/decision', [MembershipApplicationController::class, 'show'])->whereNumber('person')->middleware('can:membership-applications.review')->name('membership-applications.decision');
    Route::post('/membership-applications/{person}/{organization}/decision', [MembershipApplicationController::class, 'decide'])->whereNumber(['person', 'organization'])->middleware('can:membership-applications.decide')->name('membership-applications.update');

    Route::get('/membership-payments', [MembershipPaymentController::class, 'index'])->middleware('can:membership-payments.view')->name('membership-payments.index');
    Route::post('/membership-payments/{payment}/decision', [MembershipPaymentController::class, 'decide'])->whereNumber('payment')->middleware(['can:membership-payments.view', 'can:membership-applications.decide'])->name('membership-payments.decide');
    Route::post('/membership-preview/payments', [MembershipPaymentController::class, 'preview'])->defaults('screen', 'payments')->middleware('can:membership-payments.view')->name('member-design.payments.preview');

    Route::get('/member', [MemberController::class, 'directory'])->middleware('can:persons.view')->name('member.index');
    Route::get('/memberships', [MemberController::class, 'memberships'])->middleware('can:memberships.view')->name('memberships.index');
    Route::get('/memberships/print', [MemberController::class, 'printMemberships'])->middleware(['can:memberships.view', 'can:members.print'])->name('memberships.print');
    Route::get('/memberships/pdf', [MemberController::class, 'membershipsPdf'])->middleware(['can:memberships.view', 'can:members.pdf'])->name('memberships.pdf');
    Route::get('/memberships/{person}/details', [MemberController::class, 'membershipDetails'])->whereNumber('person')->middleware('can:memberships.view')->name('memberships.show');

    // Member Search & Verification (real data; the sample-data "verification" screen is skipped in the loop below)
    Route::get('/membership-status', [MemberController::class, 'membershipStatus'])->middleware('can:memberships.status')->name('memberships.status');
    Route::post('/memberships/{membership}/status', [MemberController::class, 'updateMembershipStatus'])->whereNumber('membership')->middleware('can:memberships.status')->name('memberships.status.update');
    Route::get('/member-verification', [MemberController::class, 'verification'])->middleware('can:memberships.verify')->name('memberships.verification');
    Route::get('/member-verification/members', [MemberController::class, 'verificationMembers'])->middleware('can:memberships.verify')->name('memberships.verification.members');

    // Member Document Management (real data: the files saved with the member, no separate table)
    Route::get('/memberships/{person}/documents', [MemberController::class, 'documents'])->whereNumber('person')->middleware('can:member-documents.view')->name('memberships.documents');
    Route::get('/memberships/{person}/documents/download-all', [MemberDocumentManagementController::class, 'downloadAll'])->whereNumber('person')->middleware('can:member-documents.view')->name('memberships.documents.download-all');
    Route::get('/memberships/{person}/documents/{document}/download', [MemberDocumentManagementController::class, 'download'])->whereNumber('person')->whereIn('document', ['nid', 'photo'])->middleware('can:member-documents.view')->name('memberships.documents.download');

    foreach (MemberController::SCREENS as $screen => $definition) {
        if (in_array($screen, ['directory', 'memberships', 'member-details', 'documents', 'verification', 'membership-status', 'person-profile', 'payments', 'applications', 'application-review', 'approval'], true)) {
            continue;
        }
        Route::get('/'.$definition['path'], [MemberController::class, 'show'])->defaults('screen', $screen)->whereNumber('person')->middleware('can:'.$definition['permission'])->name($definition['route']);
        Route::post('/membership-preview/'.$screen, [MemberController::class, 'preview'])->defaults('screen', $screen)->middleware('can:'.$definition['permission'])->name('member-design.'.$screen.'.preview');
    }

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [UserController::class, 'index'])->middleware('can:users.view')->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->middleware('can:users.create')->name('users.create');
    Route::post('/users/access-units', [UserController::class, 'unitOptionsView'])->middleware('can:users.assign-roles')->name('users.access-units');
    Route::post('/users', [UserController::class, 'store'])->middleware('can:users.create')->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('can:users.edit')->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('can:users.edit')->name('users.update');

    Route::get('/roles', [RoleController::class, 'index'])->middleware('can:roles.view')->name('roles.index');
    Route::get('/roles/create', [RoleController::class, 'create'])->middleware('can:roles.create')->name('roles.create');
    Route::post('/roles', [RoleController::class, 'store'])->middleware('can:roles.create')->name('roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->middleware('can:roles.edit')->name('roles.edit');
    Route::match(['put', 'patch'], '/roles/{role}', [RoleController::class, 'update'])->middleware('can:roles.edit')->name('roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->middleware('can:roles.delete')->name('roles.destroy');
    Route::get('/permissions', [PermissionController::class, 'index'])->middleware('can:permissions.view')->name('permissions.index');
    Route::get('/permissions/{permission}/edit', [PermissionController::class, 'edit'])->middleware('can:permissions.edit')->name('permissions.edit');
    Route::match(['put', 'patch'], '/permissions/{permission}', [PermissionController::class, 'update'])->middleware('can:permissions.edit')->name('permissions.update');
    Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])->middleware('can:permissions.delete')->name('permissions.destroy');
    Route::get('/user-roles', [UserRoleController::class, 'index'])->middleware('can:users.assign-roles')->name('user-roles.index');
    Route::put('/user-roles/{user}', [UserRoleController::class, 'update'])->middleware('can:users.assign-roles')->name('user-roles.update');
});
