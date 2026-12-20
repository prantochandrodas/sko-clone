@extends('layouts.member')

@section('title', ui('প্রোফাইল সম্পাদনা'))
@section('breadcrumb', ui('প্রোফাইল সম্পাদনা'))
@section('data_page', 'edit-profile')
@section('main_class', 'ep')

@section('content')
    <nav class="ep-crumb" aria-label="{{ ui('Breadcrumb') }}">
        <a href="{{ route('frontend.profile') }}">{{ ui('সদস্য পোর্টাল') }}</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('member.profile') }}">{{ ui('আমার প্রোফাইল') }}</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <span aria-current="page">{{ ui('প্রোফাইল সম্পাদনা') }}</span>
    </nav>

    <section class="ep-head" aria-labelledby="epTitle">
        <div class="ep-title">
            <span class="ep-title__icon" aria-hidden="true"><i class="fa-solid fa-pen-to-square"></i></span>
            <div>
                <h1 id="epTitle">{{ ui('প্রোফাইল সম্পাদনা') }} <span lang="en">({{ ui('Edit profile') }})</span></h1>
                <p>{{ ui('আপনার যোগাযোগ, পেশাগত ও ঠিকানা সংক্রান্ত তথ্য এখান থেকে হালনাগাদ করুন।') }}</p>
            </div>
        </div>

        <details class="ep-guide" open>
            <summary><i class="fa-solid fa-circle-info" aria-hidden="true"></i><span>{{ ui('গুরুত্বপূর্ণ নির্দেশনা') }}</span></summary>
            <ul>
                <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>{{ ui('নাম, জন্ম তারিখ ও জাতীয় পরিচয়পত্র (NID) পরিবর্তনের জন্য প্রশাসনিক অনুমোদন প্রয়োজন।') }}</span></li>
                <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>{{ ui('মোবাইল, হোয়াটসঅ্যাপ, কর্মস্থল, ঠিকানা ও প্রোফাইল ছবি সরাসরি হালনাগাদ করা যাবে।') }}</span></li>
            </ul>
        </details>
    </section>

    <form method="POST" action="{{ route('member.edit-profile.update') }}" enctype="multipart/form-data" class="ep-form">
        @csrf
        @method('PUT')

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <section class="ep-card" style="margin-bottom: 18px;">
            <header class="ep-card__head">
                <span class="ep-card__icon" aria-hidden="true"><i class="fa-regular fa-user"></i></span>
                <div>
                    <h2>{{ ui('Personal information') }}</h2>
                    <p>{{ ui('যাচাইকৃত পরিচয়ের তথ্যসমূহ সংরক্ষিত রয়েছে') }}</p>
                </div>
            </header>
            <div class="ep-cols">
                <div class="ep-col">
                    <div class="ep-field">
                        <label>{{ ui('Name (Bangla)') }}</label>
                        <input class="input" value="{{ $member->name_bn }}" readonly disabled>
                    </div>
                    <div class="ep-field">
                        <label>{{ ui('Name (English)') }}</label>
                        <input class="input" value="{{ $member->name_en }}" readonly disabled>
                    </div>
                    <div class="ep-field">
                        <label>{{ ui('National ID') }}</label>
                        <input class="input" value="{{ $member->nid }}" readonly disabled>
                    </div>
                    <div class="ep-field">
                        <label for="ep-photo">{{ ui('Profile photo') }}</label>
                        @if ($member->photo_path)
                            <div style="margin-bottom:8px;display:flex;align-items:center;gap:10px;">
                                <img src="{{ asset($member->photo_path) }}" alt="{{ $member->displayName() }}" width="56" height="56" style="border-radius:10px;object-fit:cover;border:1px solid #d5e0ec;">
                                <small style="color:#64748b;">{{ ui('Current photo') }}</small>
                            </div>
                        @endif
                        <input id="ep-photo" class="input" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                        @error('photo')<small style="color:#b91c1c;">{{ $message }}</small>@enderror
                    </div>
                </div>
                <div class="ep-col">
                    <div class="ep-field">
                        <label for="ep-phone">{{ ui('Phone') }} <b class="ep-star">*</b></label>
                        <input id="ep-phone" class="input" name="phone" value="{{ old('phone', $member->phone) }}" required maxlength="30">
                    </div>
                    <div class="ep-field">
                        <label for="ep-whatsapp">{{ ui('WhatsApp number') }}</label>
                        <input id="ep-whatsapp" class="input" name="whatsapp" value="{{ old('whatsapp', $member->whatsapp) }}" maxlength="30">
                    </div>
                    <div class="ep-field">
                        <label for="ep-blood">{{ ui('Blood group') }}</label>
                        <select id="ep-blood" name="blood_group" class="js-select2">
                            <option value="">{{ ui('Select') }}</option>
                            @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $group)
                                <option value="{{ $group }}" @selected(old('blood_group', $member->blood_group) === $group)>{{ $group }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </section>

        <section class="ep-card" style="margin-bottom: 18px;">
            <header class="ep-card__head">
                <span class="ep-card__icon" aria-hidden="true"><i class="fa-solid fa-briefcase"></i></span>
                <div>
                    <h2>{{ ui('Education and profession') }}</h2>
                    <p>{{ ui('পেশাগত ও শিক্ষাগত তথ্য হালনাগাদ করুন') }}</p>
                </div>
            </header>
            <div class="ep-cols">
                <div class="ep-col">
                    <div class="ep-field">
                        <label for="ep-qualification">{{ ui('Highest qualification') }}</label>
                        <input id="ep-qualification" class="input" name="qualification" value="{{ old('qualification', $member->qualification) }}" maxlength="255">
                    </div>
                    <div class="ep-field">
                        <label for="ep-profession">{{ ui('Profession') }}</label>
                        <select id="ep-profession" name="profession_id" class="js-select2">
                            <option value="">{{ ui('Select') }}</option>
                            @foreach ($professions as $profession)
                                <option value="{{ $profession->id }}" @selected((string) old('profession_id', $member->profession_id) === (string) $profession->id)>
                                    {{ $profession->displayName() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ep-field">
                        <label for="ep-designation">{{ ui('Designation') }}</label>
                        <select id="ep-designation" name="designation_id" class="js-select2">
                            <option value="">{{ ui('Select') }}</option>
                            @foreach ($designations as $designation)
                                <option value="{{ $designation->id }}" @selected((string) old('designation_id', $member->designation_id) === (string) $designation->id)>
                                    {{ $designation->displayName() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="ep-col">
                    <div class="ep-field">
                        <label for="ep-institution">{{ ui('Institution') }}</label>
                        <input id="ep-institution" class="input" name="institution" value="{{ old('institution', $member->institution) }}" maxlength="255">
                    </div>
                    <div class="ep-field">
                        <label for="ep-workplace">{{ ui('Workplace') }}</label>
                        <input id="ep-workplace" class="input" name="workplace" value="{{ old('workplace', $member->workplace) }}" maxlength="255">
                    </div>
                    <div class="ep-field">
                        <label for="ep-index">{{ ui('Index number') }}</label>
                        <input id="ep-index" class="input" name="index_number" value="{{ old('index_number', $member->index_number) }}" maxlength="100">
                    </div>
                    <div class="ep-field">
                        <label for="ep-experience">{{ ui('Work Experience') }}</label>
                        <input id="ep-experience" class="input" name="work_experience" value="{{ old('work_experience', $member->work_experience) }}" maxlength="255">
                    </div>
                </div>
            </div>
        </section>

        <section class="ep-card" style="margin-bottom: 18px;">
            <header class="ep-card__head">
                <span class="ep-card__icon" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>
                <div>
                    <h2>{{ ui('Present & permanent address') }}</h2>
                    <p>{{ ui('বর্তমান ও স্থায়ী ঠিকানা') }}</p>
                </div>
            </header>
            <div class="ep-cols">
                <div class="ep-col">
                    <div class="ep-field">
                        <label for="ep-div">{{ ui('Division') }}</label>
                        <select id="ep-div" name="division_id" class="js-select2">
                            <option value="">{{ ui('Select') }}</option>
                            @foreach ($divisions as $division)
                                <option value="{{ $division->id }}" @selected((string) old('division_id', $member->division_id) === (string) $division->id)>{{ $division->displayName() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ep-field">
                        <label for="ep-dist">{{ ui('District') }}</label>
                        <select id="ep-dist" name="district_id" class="js-select2" data-geo-target="district" data-geo-parent="#ep-div">
                            <option value="">{{ ui('Select') }}</option>
                            @foreach ($districts as $district)
                                <option value="{{ $district->id }}" data-parent="{{ $district->parent_id }}" @selected((string) old('district_id', $member->district_id) === (string) $district->id)>{{ $district->displayName() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ep-field">
                        <label for="ep-upz">{{ ui('Upazila') }}</label>
                        <select id="ep-upz" name="upazila_id" class="js-select2" data-geo-target="upazila" data-geo-parent="#ep-dist">
                            <option value="">{{ ui('Select') }}</option>
                            @foreach ($upazilas as $upazila)
                                <option value="{{ $upazila->id }}" data-parent="{{ $upazila->parent_id }}" @selected((string) old('upazila_id', $member->upazila_id) === (string) $upazila->id)>{{ $upazila->displayName() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ep-field">
                        <label for="ep-address">{{ ui('Present address') }}</label>
                        <textarea id="ep-address" class="textarea" name="address" rows="2" maxlength="1000">{{ old('address', $member->address) }}</textarea>
                    </div>
                </div>
                <div class="ep-col">
                    <div class="ep-field">
                        <label for="ep-pdiv">{{ ui('Division') }} ({{ ui('Permanent address') }})</label>
                        <select id="ep-pdiv" name="permanent_division_id" class="js-select2">
                            <option value="">{{ ui('Select') }}</option>
                            @foreach ($divisions as $division)
                                <option value="{{ $division->id }}" @selected((string) old('permanent_division_id', $member->permanent_division_id) === (string) $division->id)>{{ $division->displayName() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ep-field">
                        <label for="ep-pdist">{{ ui('District') }} ({{ ui('Permanent address') }})</label>
                        <select id="ep-pdist" name="permanent_district_id" class="js-select2" data-geo-target="district" data-geo-parent="#ep-pdiv">
                            <option value="">{{ ui('Select') }}</option>
                            @foreach ($districts as $district)
                                <option value="{{ $district->id }}" data-parent="{{ $district->parent_id }}" @selected((string) old('permanent_district_id', $member->permanent_district_id) === (string) $district->id)>{{ $district->displayName() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ep-field">
                        <label for="ep-pupz">{{ ui('Upazila') }} ({{ ui('Permanent address') }})</label>
                        <select id="ep-pupz" name="permanent_upazila_id" class="js-select2" data-geo-target="upazila" data-geo-parent="#ep-pdist">
                            <option value="">{{ ui('Select') }}</option>
                            @foreach ($upazilas as $upazila)
                                <option value="{{ $upazila->id }}" data-parent="{{ $upazila->parent_id }}" @selected((string) old('permanent_upazila_id', $member->permanent_upazila_id) === (string) $upazila->id)>{{ $upazila->displayName() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ep-field">
                        <label for="ep-paddress">{{ ui('Permanent address') }}</label>
                        <textarea id="ep-paddress" class="textarea" name="permanent_address" rows="2" maxlength="1000">{{ old('permanent_address', $member->permanent_address) }}</textarea>
                    </div>
                </div>
            </div>
        </section>

        <div class="ep-actions">
            <a class="btn btn--outline" href="{{ route('member.profile') }}">{{ ui('Cancel') }}</a>
            <button type="submit" class="btn btn--primary"><i class="fa-solid fa-check"></i> {{ ui('সংরক্ষণ করুন') }}</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
jQuery(function ($) {
    $('[data-geo-parent]').each(function () {
        const $child = $(this);
        const $parent = $($child.data('geo-parent'));
        const allOptions = $child.find('option').clone();

        function syncOptions(keepSelected) {
            const parentId = String($parent.val() || '');
            const currentVal = keepSelected ? String($child.val() || '') : '';
            $child.empty();
            allOptions.each(function () {
                const $opt = $(this).clone();
                const val = String($opt.attr('value') || '');
                const optParent = String($opt.data('parent') || '');
                if (val === '' || parentId === '' || optParent === parentId) {
                    $child.append($opt);
                }
            });
            if (currentVal !== '' && $child.find('option[value="' + currentVal + '"]').length) {
                $child.val(currentVal);
            } else {
                $child.val('');
            }
            $child.trigger('change.select2');
        }

        $parent.on('change', function () {
            syncOptions(false);
        });

        syncOptions(true);
    });
});
</script>
@endpush
