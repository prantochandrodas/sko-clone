<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            // Website & homepage
            WebsiteItemSeeder::class,
            HomepageSectionSeeder::class,
            HomepageFooterSeeder::class,

            // News, notices & publications
            NewsSeeder::class,
            NoticeCategorySeeder::class,
            NoticeSeeder::class,
            CentralInstructionCategorySeeder::class,
            CentralInstructionSeeder::class,
            PublicationCategorySeeder::class,
            PublicationSeeder::class,

            // Static pages
            AboutPageSeeder::class,
            ContactPageSeeder::class,
            HistoryPageSeeder::class,
            OrganizationStructurePageSeeder::class,
            ConstitutionPageSeeder::class,
            ChairmanPageSeeder::class,
            AssociateOrganizationsPageSeeder::class,
            EducationalResourcesPageSeeder::class,
            EventSeeder::class,

            // Membership setup
            MembershipTypeSeeder::class,
            ProfessionSeeder::class,
            DesignationSeeder::class,
            OrganizationUnitSeeder::class,

            // Users & members
            SuperAdminSeeder::class,
            UserDemoSeeder::class,
            FactoryUserSeeder::class,
            MemberSeeder::class,
            MembershipApplicationSeeder::class,

            // System
            SystemSettingSeeder::class,
            TranslationSeeder::class,

            // Membership eligibility, responsibilities, and instructions
            MembershipTypeSeeder::class,
            MembershipEligibilitySeeder::class,
            MembershipDocumentSeeder::class,
            MembershipFeeSeeder::class,
            MembershipResponsibilitySeeder::class,
            MembershipInstructionSeeder::class,
            OathContentSeeder::class,
            MembershipStepSeeder::class,

            MembershipGuidelineBannerSeeder::class,
            ContactBannerSeeder::class,
            NoticeBannerSeeder::class,
            PublicationBannerSeeder::class,
            ContactSeeder::class,
            VerifyMemberBannerSeeder::class,
            VerificationWaySeeder::class,
            VerificationImportanceSeeder::class,
            OrganizationObjectiveSeeder::class,
            OrganizationStatSeeder::class,
            OrganizationBannerSeeder::class,
            CommitteeTypeSeeder::class,
            CommitteeLevelSeeder::class,
            CommitteeDesignationSeeder::class,
            CommitteeSeeder::class,
            CommitteeDetailsSeeder::class,
        ]);
    }
}
