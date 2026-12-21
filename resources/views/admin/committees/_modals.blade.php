@can('committees.edit')
    {{-- Add Registered Member Modal --}}
    <div class="modal fade cm-modal" id="cmAddMemberModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="{{ route('admin.committees.members.store', $committee) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-user-plus me-1"></i> কমিটিতে সদস্য যোগ করুন</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="cm-form-grid">
                        <div class="cm-field span-2">
                            <label>নিবন্ধিত সদস্য নির্বাচন <em>*</em></label>
                            <select name="member_id" class="js-member-search" required
                                data-search-url="{{ route('admin.committees.member-search') }}"
                                data-exclude-committee="{{ $committee->id }}"
                                data-placeholder="নাম, কোড, মোবাইল বা ইমেইল দিয়ে খুঁজুন...">
                                <option value=""></option>
                            </select>
                            <small class="text-muted">কমিটির সদস্য হতে অবশ্যই নিবন্ধিত সদস্য হতে হবে।</small>
                        </div>

                        <div class="cm-field span-2 d-none" data-member-preview>
                            <div class="border rounded-3 p-2 bg-light small">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="cm-avatar" data-mp-initial>S</span>
                                    <div class="flex-grow-1 min-w-0">
                                        <strong class="d-block text-primary" data-mp-name>—</strong>
                                        <span class="text-muted" data-mp-code>—</span>
                                    </div>
                                </div>
                                <div class="mt-2 d-flex flex-wrap gap-3 text-secondary">
                                    <span><i class="fa-solid fa-phone me-1"></i><span data-mp-phone>—</span></span>
                                    <span><i class="fa-regular fa-envelope me-1"></i><span data-mp-email>—</span></span>
                                </div>
                                <div class="mt-1 text-secondary"><i class="fa-solid fa-building-columns me-1"></i><span data-mp-workplace>—</span></div>
                            </div>
                        </div>

                        <div class="cm-field span-2">
                            <label>পদবি নির্বাচন <em>*</em></label>
                            <select name="committee_designation_id" class="js-select2" required>
                                <option value="">পদবি নির্বাচন করুন</option>
                                @foreach ($designations as $desig)
                                    <option value="{{ $desig->id }}">{{ $desig->localizedName() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="cm-field">
                            <label class="d-flex align-items-center gap-2 mt-1">
                                <input type="checkbox" name="is_executive" value="1" checked> কার্যকরী সদস্য
                            </label>
                        </div>
                        <div class="cm-field">
                            <label class="d-flex align-items-center gap-2 mt-1">
                                <input type="checkbox" name="is_top_leader" value="1"> শীর্ষ নেতৃত্ব
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="cm-btn cm-btn-sm cm-btn-light" data-bs-dismiss="modal">বাতিল</button>
                    <button type="submit" class="cm-btn cm-btn-sm cm-btn-green"><i class="fa-solid fa-check"></i> যুক্ত করুন</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Committee Member Role Modal --}}
    <div class="modal fade cm-modal" id="cmEditMemberModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-user-pen me-1"></i> সদস্য হালনাগাদ: <span data-edit-member-name></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="cm-form-grid">
                        <div class="cm-field span-2">
                            <div class="border rounded-3 p-2 bg-light small text-secondary">
                                <div><strong>সদস্য কোড:</strong> <span data-edit-member-code>—</span> | <strong>মোবাইল:</strong> <span data-edit-member-phone>—</span></div>
                                <div><strong>কর্মস্থল:</strong> <span data-edit-member-workplace>—</span></div>
                                <small class="text-muted">ব্যক্তিগত তথ্য পরিবর্তন করতে মূল সদস্য প্রোফাইল সম্পাদনা করুন।</small>
                            </div>
                        </div>
                        <div class="cm-field span-2">
                            <label>পদবি নির্বাচন</label>
                            <select name="committee_designation_id" class="js-select2">
                                <option value="">পদবি নির্বাচন</option>
                                @foreach ($designations as $desig)
                                    <option value="{{ $desig->id }}">{{ $desig->localizedName() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cm-field span-2">
                            <label>অবস্থা</label>
                            <select name="status" class="js-select2">
                                <option value="active">সক্রিয়</option>
                                <option value="inactive">নিষ্ক্রিয়</option>
                            </select>
                        </div>
                        <div class="cm-field">
                            <label class="d-flex align-items-center gap-2 mt-1">
                                <input type="checkbox" name="is_executive" value="1"> কার্যকরী সদস্য
                            </label>
                        </div>
                        <div class="cm-field">
                            <label class="d-flex align-items-center gap-2 mt-1">
                                <input type="checkbox" name="is_top_leader" value="1"> শীর্ষ নেতৃত্ব
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="cm-btn cm-btn-sm cm-btn-light" data-bs-dismiss="modal">বাতিল</button>
                    <button type="submit" class="cm-btn cm-btn-sm cm-btn-green">সংরক্ষণ</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Add Document Modal --}}
    <div class="modal fade cm-modal" id="cmAddDocModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="{{ route('admin.committees.documents.store', $committee) }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-upload me-1"></i> ডকুমেন্ট সংযুক্ত করুন</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="cm-form-grid">
                        <div class="cm-field span-2">
                            <label>শিরোনাম <em>*</em></label>
                            <input class="cm-input" name="title" placeholder="যেমন: কমিটির অনুমোদনপত্র" required>
                        </div>
                        <div class="cm-field span-2">
                            <label>ধরন</label>
                            <select name="document_type" class="js-select2">
                                @foreach (\App\Models\CommitteeDocument::TYPES as $key => $info)
                                    <option value="{{ $key }}">{{ $info['bn'] }} ({{ $info['en'] }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cm-field span-2">
                            <label>ফাইল (PDF, JPG, PNG, DOC, XLS – Max 10 MB) <em>*</em></label>
                            <input class="form-control" type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="cm-btn cm-btn-sm cm-btn-light" data-bs-dismiss="modal">বাতিল</button>
                    <button type="submit" class="cm-btn cm-btn-sm cm-btn-green"><i class="fa-solid fa-upload"></i> আপলোড</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Bulk CSV Import Modal --}}
    <div class="modal fade cm-modal" id="cmImportModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="{{ route('admin.committees.members.import', $committee) }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-file-csv me-1"></i> সদস্য বাল্ক ইমপোর্ট (CSV)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-2">
                        শুধুমাত্র নিবন্ধিত সদস্য যুক্ত হবে। CSV কলামের ক্রম:<br>
                        <code>member_code_or_phone_or_email, designation, is_top_leader(0/1)</code>
                    </p>
                    <div class="cm-field">
                        <label>CSV ফাইল <em>*</em></label>
                        <input class="form-control" type="file" name="csv_file" accept=".csv,.txt" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="cm-btn cm-btn-sm cm-btn-light" data-bs-dismiss="modal">বাতিল</button>
                    <button type="submit" class="cm-btn cm-btn-sm cm-btn-green"><i class="fa-solid fa-upload"></i> ইমপোর্ট</button>
                </div>
            </form>
        </div>
    </div>
@endcan
