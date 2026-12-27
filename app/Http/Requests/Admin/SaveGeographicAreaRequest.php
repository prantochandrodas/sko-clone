<?php

namespace App\Http\Requests\Admin;

use App\Models\GeographicArea;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveGeographicAreaRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Area-wise data access is switched off for now; permission alone decides
        // if (UserAccess::restricted($this->user())) {
        //     if ($this->isMethod('post')) {
        //         return false;
        //     }
        //     $area = $this->route('area');
        //     if (($this->route('type') === 'division' && $this->isMethod('post')) || ($this->filled('parent_id') && $this->integer('parent_id') !== $area?->parent_id && ! UserAccess::allows($this->user(), GeographicArea::class, $this->integer('parent_id')))) {
        //         return false;
        //     }
        // }

        return $this->user()?->can('geography-'.$this->route('type').($this->isMethod('post') ? '.create' : '.edit')) ?? false;
    }

    public function rules(): array
    {
        $type = $this->route('type');
        $parentType = ['district' => 'division', 'upazila' => 'district', 'metropolitan' => 'division'][$type] ?? null;

        return ['name_bn' => ['required', 'string', 'max:255'], 'name_en' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', Rule::unique(GeographicArea::class)->ignore($this->route('area'))],
            'parent_id' => $parentType ? ['required', Rule::exists('geographic_areas', 'id')->where('type', $parentType)] : ['prohibited'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:99999'], 'status' => ['required', Rule::in(['active', 'pending', 'suspended', 'inactive'])]];
    }
}
