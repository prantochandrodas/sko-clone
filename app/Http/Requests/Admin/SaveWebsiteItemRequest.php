<?php

namespace App\Http\Requests\Admin;

use App\Helpers\FontAwesomeIcons;
use App\Models\WebsiteItem;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveWebsiteItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Both the submenu the item is in now and the one it is being saved to must be allowed
        foreach ([$this->route('website_item')?->type, $this->input('type')] as $type) {
            if (is_string($type) && array_key_exists($type, WebsiteItem::TYPES) && ! $this->user()?->can(WebsiteItem::viewPermission($type))) {
                return false;
            }
        }

        return true;
    }

    protected function prepareForValidation(): void
    {
        $icon = $this->input('icon');
        $settings = $this->input('settings', []);
        if (is_string($icon) && is_array($settings) && preg_match('/\A(solid|regular|brands):(fa-[a-z0-9-]+)\z/', $icon, $matches) && FontAwesomeIcons::contains($matches[2], $matches[1])) {
            $this->merge(['icon' => $matches[2], 'settings' => [...$settings, 'icon_style' => $matches[1]]]);
        }
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($this->input('type') === 'constitution' && $this->input('settings.group') === 'chapter' && ! $this->filled('settings.body_bn') && ! $this->filled('settings.body_en') && ! $this->filled('settings.page_start')) {
                $validator->errors()->add('settings.page_start', ui('Enter chapter text or a PDF page number'));
            }
            if ($this->input('type') === 'chairman' && $this->input('settings.group') === 'message' && ! $this->filled('settings.body_bn') && ! $this->filled('settings.body_en')) {
                $validator->errors()->add('settings.body_bn', ui('Enter message content'));
            }
        }];
    }

    public function rules(): array
    {
        $link = ['nullable', 'bail', 'string', 'max:2000', function (string $attribute, mixed $value, Closure $fail): void {
            if (! preg_match('~\A(?:/(?!/|\\\\)[^\s\\\\]*|https?://[^\s]+)\z~i', $value)) {
                $fail(ui('Use a local path or an HTTP or HTTPS link'));
            }
        }];
        $rules = [
            'type' => ['required', Rule::in(array_keys(WebsiteItem::TYPES))],
            'title_bn' => ['required', 'string', 'max:255'], 'title_en' => ['required', 'string', 'max:255'],
            'subtitle_bn' => ['nullable', 'string', 'max:1000'], 'subtitle_en' => ['nullable', 'string', 'max:1000'],
            'image' => [Rule::requiredIf(fn (): bool => (in_array($this->input('type'), ['banner', 'video', 'leader', 'campaign'], true) || ($this->input('type') === 'history' && $this->input('settings.group') === 'photo')) && ! $this->route('website_item')?->image_path), 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'signature' => [Rule::prohibitedIf(fn (): bool => ! ($this->input('type') === 'chairman' && $this->input('settings.group') === 'profile')), 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_signature' => ['sometimes', 'boolean'],
            'icon' => ['nullable', 'string', 'regex:/\Afa-[a-z0-9-]+\z/', 'max:80'],
            'link' => $link, 'sort_order' => ['required', 'integer', 'min:0', 'max:100000'], 'is_active' => ['required', 'boolean'],
            'settings' => ['nullable', 'array:button_bn,button_en,secondary_bn,secondary_en,secondary_link,benefit_1_bn,benefit_1_en,benefit_2_bn,benefit_2_en,benefit_3_bn,benefit_3_en,date,time,location_bn,location_en,body_bn,body_en,source,value,suffix,color,organization_id,organization_bn,organization_en,duration,phone,email,website,address_bn,address_en,copyright_bn,copyright_en,group,map_embed,icon_style,level,parent_bn,parent_en,kind,page_start,page_end,category,categories,levels,signature_path'],
            'settings.organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'settings.secondary_link' => $link,
            'settings.date' => [Rule::requiredIf(fn (): bool => $this->input('type') === 'event'), 'nullable', 'date_format:Y-m-d'],
            'settings.time' => ['nullable', 'date_format:H:i'],
            'settings.source' => [Rule::requiredIf(fn (): bool => $this->input('type') === 'statistic'), 'nullable', Rule::in(array_keys(WebsiteItem::STATISTIC_SOURCES))],
            'settings.value' => [Rule::requiredIf(fn (): bool => $this->input('type') === 'statistic' && $this->input('settings.source') === 'custom'), 'nullable', 'integer', 'min:0', 'max:1000000000'],
            'settings.suffix' => ['nullable', Rule::in(['+'])],
            'settings.location_bn' => ['nullable', 'string', 'max:255'], 'settings.location_en' => ['nullable', 'string', 'max:255'],
            'settings.body_bn' => ['nullable', 'string', 'max:20000'], 'settings.body_en' => ['nullable', 'string', 'max:20000'],
        ];
        $rules['settings.icon_style'] = ['nullable', Rule::in(['solid', 'regular', 'brands'])];
        $rules['settings.level'] = [Rule::requiredIf(fn (): bool => $this->input('type') === 'org-structure' && $this->input('settings.group') === 'level'), 'nullable', Rule::in(array_keys(WebsiteItem::STRUCTURE_LEVELS))];
        $rules['settings.color'] = ['nullable', Rule::in(['green', 'pink', 'cyan', 'purple', 'indigo', 'mint', 'blue', 'orange', 'teal', 'red', 'yellow'])];
        $rules['settings.category'] = [Rule::requiredIf(fn (): bool => $this->input('type') === 'edu-resources' && $this->input('settings.group') === 'category'), 'nullable', Rule::in(array_keys(WebsiteItem::RESOURCE_CATEGORIES))];
        $rules['settings.categories'] = ['nullable', 'array'];
        $rules['settings.categories.*'] = [Rule::in(array_keys(WebsiteItem::RESOURCE_CATEGORIES))];
        $rules['settings.levels'] = ['nullable', 'array'];
        $rules['settings.levels.*'] = [Rule::in(array_keys(WebsiteItem::RESOURCE_LEVELS))];
        $rules['settings.duration'] = ['nullable', 'regex:/\A[0-9]{1,3}:[0-5][0-9]\z/'];
        $rules['settings.phone'] = ['nullable', 'string', 'max:40', 'regex:/\A[+0-9 ()-]+\z/'];
        $rules['settings.email'] = ['nullable', 'email', 'max:255'];
        $rules['settings.website'] = $link;
        $rules['settings.group'] = [Rule::requiredIf(fn (): bool => in_array($this->input('type'), ['footer-link', 'about', 'contact', 'history', 'org-structure', 'constitution', 'chairman', 'associate-orgs', 'edu-resources', 'central-inst', 'committee-dir'], true)), 'nullable', Rule::in(match ($this->input('type')) {
            'committee-dir' => array_keys(WebsiteItem::COMMITTEE_DIRECTORY_SECTIONS), 'central-inst' => array_keys(WebsiteItem::CENTRAL_INSTRUCTION_SECTIONS), 'edu-resources' => array_keys(WebsiteItem::EDUCATIONAL_RESOURCE_SECTIONS), 'associate-orgs' => array_keys(WebsiteItem::ASSOCIATE_ORG_SECTIONS), 'chairman' => array_keys(WebsiteItem::CHAIRMAN_SECTIONS), 'constitution' => array_keys(WebsiteItem::CONSTITUTION_SECTIONS), 'org-structure' => array_keys(WebsiteItem::STRUCTURE_SECTIONS), 'history' => array_keys(WebsiteItem::HISTORY_SECTIONS), 'about' => array_keys(WebsiteItem::ABOUT_SECTIONS), 'contact' => array_keys(WebsiteItem::CONTACT_SECTIONS), default => ['quick', 'important', 'legal']
        })];
        foreach (['organization', 'address', 'copyright', 'parent'] as $field) {
            foreach (['bn', 'en'] as $locale) {
                $rules['settings.'.$field.'_'.$locale] = ['nullable', 'string', 'max:1000'];
            }
        }
        foreach (['button', 'secondary', 'benefit_1', 'benefit_2', 'benefit_3'] as $field) {
            foreach (['bn', 'en'] as $locale) {
                $rules['settings.'.$field.'_'.$locale] = ['nullable', 'string', 'max:255'];
            }
        }

        if (in_array($this->input('type'), ['video', 'campaign', 'footer-link', 'social-link'], true) || ($this->input('type') === 'chairman' && $this->input('settings.group') === 'next')) {
            array_unshift($rules['link'], 'required');
        }

        $rules['settings.map_embed'] = ['nullable', 'bail', 'string', 'url:https', 'max:3000', function (string $attribute, mixed $value, Closure $fail): void {
            $host = parse_url($value, PHP_URL_HOST);
            $path = parse_url($value, PHP_URL_PATH);
            parse_str((string) parse_url($value, PHP_URL_QUERY), $query);
            $isEmbedPath = is_string($path) && ($path === '/maps/embed' || str_starts_with($path, '/maps/embed/') || ($path === '/maps' && ($query['output'] ?? '') === 'embed'));
            if (! in_array($host, ['www.google.com', 'www.google.com.bd', 'maps.google.com'], true) || ! $isEmbedPath) {
                $fail(ui('Use a Google Maps embed URL'));
            }
        }];
        $isCentralPackage = $this->input('type') === 'central-inst' && $this->input('settings.group') === 'package';
        $isDocumentSection = in_array($this->input('type'), ['about', 'org-structure', 'constitution', 'associate-orgs', 'edu-resources'], true) && $this->input('settings.group') === 'document';
        $rules['document'] = ['nullable', 'file', 'mimes:pdf', 'extensions:pdf', 'max:10240', Rule::prohibitedIf(fn (): bool => ! ($isCentralPackage || $isDocumentSection))];
        if (($isCentralPackage || (in_array($this->input('type'), ['about', 'org-structure', 'constitution', 'associate-orgs', 'edu-resources'], true) && in_array($this->input('settings.group'), match ($this->input('type')) {
            'about' => ['sidebar', 'document'],
            'associate-orgs' => ['join', 'cta', 'document', 'quick-link'],
            'edu-resources' => ['resource', 'quick-link', 'document'],
            default => ['document'],
        }, true))) && ! $this->hasFile('document')) {
            array_unshift($rules['link'], 'required');
        }

        $rules['settings.kind'] = [Rule::requiredIf(fn (): bool => $this->input('type') === 'constitution' && $this->input('settings.group') === 'chapter'), 'nullable', Rule::in(array_keys(WebsiteItem::CHAPTER_KINDS))];
        $rules['settings.page_start'] = ['nullable', 'required_with:settings.page_end', 'integer', 'min:1', 'max:5000'];
        $rules['settings.page_end'] = ['nullable', 'integer', 'min:1', 'max:5000', 'gte:settings.page_start'];

        return $rules;
    }
}
