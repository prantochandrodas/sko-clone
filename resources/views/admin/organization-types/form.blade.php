<div class="modal fade organization-type-modal" id="organizationTypeModal" tabindex="-1"
    aria-labelledby="organizationTypeModalTitle" aria-hidden="true"
    data-auto-open="{{ $openModal ? 'true' : 'false' }}"
    data-create-url="{{ route('admin.organization-types.store') }}"
    data-create-title="{{ ui('Add organization type') }}"
    data-edit-title="{{ ui('Edit organization type') }}">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST" action="{{ $modalType->exists ? route('admin.organization-types.update', $modalType) : route('admin.organization-types.store') }}" id="organizationTypeForm">
                @csrf
                <input type="hidden" name="_method" value="{{ $modalType->exists ? 'PUT' : 'POST' }}">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="organizationTypeModalTitle">{{ ui($modalType->exists ? 'Edit organization type' : 'Add organization type') }}</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ ui('Close') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="design-form design-form-grid">
                        @foreach(['name_bn'=>'Name (Bangla)','name_en'=>'Name (English)','code'=>'Code'] as $field=>$label)
                            <label for="type-{{ $field }}">{{ ui($label) }} <em>*</em>
                                <input id="type-{{ $field }}" name="{{ $field }}" value="{{ old($field, $modalType->$field) }}"
                                    maxlength="{{ $field==='code' ? 50 : 255 }}" required
                                    @if($field==='code') pattern="[a-z0-9][a-z0-9_-]*" @endif
                                    @error($field) aria-invalid="true" @enderror>
                            </label>
                        @endforeach
                        @foreach(['description_bn'=>'Description (Bangla)','description_en'=>'Description (English)'] as $field=>$label)
                            <label class="span-2" for="type-{{ $field }}">{{ ui($label) }}
                                <textarea id="type-{{ $field }}" name="{{ $field }}" maxlength="2000">{{ old($field, $modalType->$field) }}</textarea>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="design-button light" data-bs-dismiss="modal">{{ ui('Cancel') }}</button>
                    <button type="submit" class="design-button">{{ ui('Save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
