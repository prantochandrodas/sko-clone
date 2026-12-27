<?php

namespace App\Models;

use App\Helpers\FontAwesomeIcons;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteItem extends Model
{
    public const array TYPES = ['banner' => 'Homepage banners', 'shortcut' => 'Service shortcuts', 'video' => 'Featured videos', 'event' => 'Events', 'statistic' => 'Statistics', 'service' => 'Member services', 'leader' => 'Central leadership', 'campaign' => 'Campaign videos', 'footer' => 'Footer content', 'footer-link' => 'Footer links', 'social-link' => 'Social links', 'about' => 'About page', 'contact' => 'Contact page', 'history' => 'History page', 'org-structure' => 'Organization structure', 'constitution' => 'Constitution page', 'chairman' => "Chairman's message", 'associate-orgs' => 'Associate organizations', 'edu-resources' => 'Educational resources', 'central-inst' => 'Central instructions page', 'committee-dir' => 'Committee directory page'];

    public const array COMMITTEE_DIRECTORY_SECTIONS = ['hero' => 'Page banner'];

    public const array CENTRAL_INSTRUCTION_SECTIONS = ['hero' => 'Page banner', 'package' => 'Guideline package'];

    public const array EDUCATIONAL_RESOURCE_SECTIONS = ['hero' => 'Page banner', 'resource' => 'Featured resources', 'category' => 'Categories', 'quick-link' => 'Quick links', 'document' => 'Required documents', 'stat' => 'Statistics'];

    public const array RESOURCE_CATEGORIES = ['student' => 'Student services', 'teacher' => 'Teacher services', 'curriculum' => 'Curriculum and books', 'online' => 'Online education', 'research' => 'Research and statistics', 'training' => 'Training', 'institution' => 'Educational institutions', 'law' => 'Laws and policies', 'scholarship' => 'Scholarships and aid', 'international' => 'International education'];

    public const array RESOURCE_LEVELS = ['school' => 'School', 'college' => 'College', 'university' => 'University'];

    public const array ASSOCIATE_ORG_SECTIONS = ['hero' => 'Page banner', 'join' => 'Join application card', 'cta' => 'Call to action', 'details-hero' => 'Details page banner', 'objective' => 'Organization objectives', 'document' => 'Important documents', 'quick-link' => 'Quick links'];

    public const array CHAIRMAN_SECTIONS = ['hero' => 'Page banner', 'profile' => 'Chairman profile', 'highlight' => 'Profile highlights', 'message' => 'Message content', 'next' => 'Next message link'];

    public const array CONSTITUTION_SECTIONS = ['hero' => 'Page banner', 'chapter' => 'Chapters', 'document' => 'PDF document', 'info' => 'Constitution information', 'highlight' => 'Highlights'];

    public const array CHAPTER_KINDS = ['preface' => 'Preface', 'chapter' => 'Chapter', 'appendix' => 'Appendix'];

    public const array STRUCTURE_SECTIONS = ['hero' => 'Page banner', 'root' => 'Central organization', 'level' => 'Structure levels', 'map' => 'Coverage map', 'policy-intro' => 'Policy introduction', 'policy-step' => 'Formation steps', 'principle' => 'Formation principles', 'role' => 'Roles and responsibilities', 'term-intro' => 'Terms introduction', 'lifecycle' => 'Committee lifecycle', 'rule' => 'Committee rules', 'cta' => 'Call to action', 'document' => 'Documents'];

    public const array STRUCTURE_LEVELS = ['central' => 'Central committees', 'organizations' => 'Associate organizations', 'division' => 'Division committees', 'district' => 'District committees', 'metropolitan' => 'Metropolitan committees', 'upazila' => 'Upazila and thana committees', 'thana' => 'Thana committees', 'unit' => 'Local units'];

    public const array HISTORY_SECTIONS = ['hero' => 'Page banner', 'timeline' => 'History timeline', 'achievement' => 'Achievements', 'special' => 'Special achievements', 'photo' => 'History photos'];

    public const array CONTACT_SECTIONS = ['hero' => 'Page banner', 'address' => 'Office address', 'phone' => 'Contact numbers', 'email' => 'Email addresses', 'hours' => 'Office hours', 'form' => 'Message form', 'subject' => 'Message subjects', 'map' => 'Office map', 'website' => 'Website address'];

    public const array ABOUT_SECTIONS = ['hero' => 'Page banner', 'intro' => 'Introduction', 'goal' => 'Our goal', 'purpose' => 'Our purpose', 'objective' => 'Main objectives', 'vision' => 'Our vision', 'mission' => 'Our mission', 'sidebar' => 'Sidebar links', 'document' => 'Documents', 'photo' => 'Sidebar photos', 'milestone' => 'Journey milestones'];

    public const array STATISTIC_SOURCES = ['custom' => 'Custom number', 'members' => 'Total members', 'organizations' => 'Published organizations', 'district-units' => 'District committees', 'upazila-units' => 'Upazila and thana committees', 'division-units' => 'Division committees'];

    use HasFactory;

    /** Each website submenu has its own view permission. */
    public static function viewPermission(string $type): string
    {
        return 'website-'.$type.'.view';
    }

    /** @return array<string, string> The website submenus the signed-in user may open. */
    public static function viewableTypes(): array
    {
        return array_filter(self::TYPES, fn (string $type): bool => (bool) auth()->user()?->can(self::viewPermission($type)), ARRAY_FILTER_USE_KEY);
    }

    protected $fillable = ['type', 'title_bn', 'title_en', 'subtitle_bn', 'subtitle_en', 'image_path', 'icon', 'link', 'settings', 'sort_order', 'is_active'];

    public function scopeEducationalResources($query)
    {
        return $query->where('type', 'edu-resources')
            ->where('is_active', true)
            ->where('settings->group', 'resource')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    protected function casts(): array
    {
        return ['settings' => 'array', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function iconClass(string $fallback = 'fa-link'): string
    {
        $name = $this->icon ?: $fallback;
        $style = FontAwesomeIcons::styleFor($name, $this->settings['icon_style'] ?? null, $this->type === 'social-link' ? 'brands' : 'solid');

        return 'fa-'.$style.' '.$name;
    }

    public function formattedDuration(): string
    {
        $duration = (string) ($this->settings['duration'] ?? '');

        return app()->getLocale() === 'bn' ? strtr($duration, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯']) : $duration;
    }

    public function localizedSetting(string $field): string
    {
        return (string) ($this->settings[$field.'_'.app()->getLocale()] ?? $this->settings[$field.'_bn'] ?? '');
    }

    public function localized(string $field): string
    {
        return (string) ($this->{$field.'_'.app()->getLocale()} ?: $this->{$field.'_bn'});
    }

    public function leaderOrganizationId(): ?int
    {
        $id = $this->settings['organization_id'] ?? null;

        return $id !== null && $id !== '' ? (int) $id : null;
    }

    public function leaderOrganizationSlug(): ?string
    {
        $slug = $this->settings['organization_slug'] ?? null;

        if (is_string($slug) && $slug !== '') {
            return $slug;
        }

        $organizationId = $this->leaderOrganizationId();

        return $organizationId !== null
            ? Organization::withoutGlobalScope('user-access')->whereKey($organizationId)->value('slug')
            : null;
    }
}
