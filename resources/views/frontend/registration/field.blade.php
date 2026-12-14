@php
    $fieldName = $field['name'];
    $fieldId = 'registration-'.preg_replace('/[^a-zA-Z0-9_-]/', '-', $fieldName);
    $fieldType = $field['type'] ?? 'text';
    $fieldValue = old($field['old'] ?? $fieldName, data_get($registrationDraft ?? [], $field['old'] ?? $fieldName, $field['default'] ?? ''));
    $fieldValue = is_scalar($fieldValue) ? $fieldValue : '';
    $fieldIcon = match ($fieldName) {
        'name_bn', 'name_en' => 'fa-regular fa-user',
        'father_name' => 'fa-solid fa-user-tie',
        'mother_name' => 'fa-solid fa-user',
        'birth_date' => 'fa-regular fa-calendar',
        'nid' => 'fa-regular fa-id-card',
        'institution', 'workplace' => 'fa-solid fa-school',
        'qualification' => 'fa-solid fa-graduation-cap',
        'index_number' => 'fa-solid fa-hashtag',
        'current_organizational_post' => 'fa-solid fa-user-tag',
        'previous_organizational_post' => 'fa-solid fa-user-clock',
        'phone' => 'fa-solid fa-mobile-screen',
        'whatsapp' => 'fa-brands fa-whatsapp',
        'email' => 'fa-regular fa-envelope',
        'password', 'password_confirmation' => 'fa-solid fa-lock',
        default => 'fa-solid fa-pen',
    };
@endphp
<div class="{{ $field['column'] ?? 'col-md-6' }}">
    <label class="form-label" for="{{ $fieldId }}">{{ ui($field['label']) }} @if($field['required'] ?? false)<span class="text-danger">*</span>@endif</label>
    @if($fieldType === 'select')
        <select id="{{ $fieldId }}" name="{{ $fieldName }}" class="form-select @error($field['old'] ?? $fieldName) is-invalid @enderror" @required($field['required'] ?? false) @if(isset($field['geo'])) data-geography="{{ $field['geo'] }}" data-prefix="{{ $field['prefix'] ?? '' }}" @endif>
            <option value="">{{ ui('নির্বাচন করুন') }}</option>
            @foreach($field['options'] as $optionValue => $option)
                <option value="{{ $optionValue }}" @selected((string)$fieldValue === (string)$optionValue) @if(is_array($option) && array_key_exists('parent_id', $option)) data-parent-id="{{ $option['parent_id'] }}" @endif>{{ is_array($option) ? $option['label'] : $option }}</option>
            @endforeach
        </select>
    @elseif($fieldType === 'textarea')
        <textarea id="{{ $fieldId }}" name="{{ $fieldName }}" class="form-control @error($field['old'] ?? $fieldName) is-invalid @enderror" rows="3" maxlength="1000">{{ $fieldValue }}</textarea>
    @elseif($fieldType === 'file')
        <div class="input-group"><label class="btn btn-outline-primary" for="{{ $fieldId }}">{{ ui('ফাইল নির্বাচন করুন') }}</label><span class="form-control text-truncate" id="{{ $fieldId }}-filename" data-empty="{{ ui('No file selected') }}">{{ ui('No file selected') }}</span></div>
        <input id="{{ $fieldId }}" name="{{ $fieldName }}" type="file" class="visually-hidden" data-file-input="{{ $fieldId }}-filename" @required($field['required'] ?? false) @if(isset($field['accept'])) accept="{{ $field['accept'] }}" @endif>
    @else
        @if($fieldType !== 'file')<div class="input-group"><span class="input-group-text"><i class="{{ $fieldIcon }}" aria-hidden="true"></i></span>@endif
        <input id="{{ $fieldId }}" name="{{ $fieldName }}" type="{{ $fieldType }}" @if($fieldType === 'password') autocomplete="new-password" minlength="8" @endif class="form-control @error($field['old'] ?? $fieldName) is-invalid @enderror" @if(!in_array($fieldType, ['file', 'password'], true)) value="{{ $fieldValue }}" @endif @required($field['required'] ?? false) @if(isset($field['accept'])) accept="{{ $field['accept'] }}" @endif @if($fieldType === 'date') max="{{ now()->toDateString() }}" @endif @if(!in_array($fieldType,['file','date'],true)) maxlength="{{ $field['max'] ?? 150 }}" @endif>
        @if($fieldType !== 'file')</div>@endif
    @endif
    @if(isset($correctingMember) && $fieldType === 'file' && $correctingMember->nid_softcopy_path)<a class="small d-block mt-2" href="{{ asset($correctingMember->nid_softcopy_path) }}" target="_blank" rel="noopener">{{ ui('View current file') }}</a>@endif
    @if(isset($field['help']))<small class="text-muted d-block mt-1">{{ ui($field['help'], $field['helpReplace'] ?? []) }}</small>@endif
    @error($field['old'] ?? $fieldName)<span class="invalid-feedback d-block" role="alert">{{ $message }}</span>@enderror
</div>
