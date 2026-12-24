jQuery(function ($) {
    const lang = document.documentElement.lang === 'bn' ? 'bn' : 'en';

    function initSelect2($scope) {
        $scope.find('select.js-select2').each(function () {
            const $el = $(this);
            if ($el.hasClass('select2-hidden-accessible')) {
                return;
            }
            const opts = {
                width: '100%',
                language: lang,
                allowClear: $el.data('allow-clear') === true,
                placeholder: $el.data('placeholder') || undefined,
            };
            const $modal = $el.closest('.modal');
            if ($modal.length) {
                opts.dropdownParent = $modal;
            }
            $el.select2(opts);
        });
    }

    initSelect2($(document));

    // Cascading Division -> District -> Upazila
    function filterChildSelect($parent, $child, dataAttr, placeholder) {
        if (!$parent.length || !$child.length) {
            return;
        }
        const items = JSON.parse($child.attr(dataAttr) || '[]');
        const parentVal = String($parent.val() || '');
        const currentVal = String($child.val() || $child.attr('data-selected') || '');
        const filtered = parentVal
            ? items.filter(function (row) { return String(row.parent_id) === parentVal; })
            : items;

        $child.empty().append(new Option(placeholder || '', '', false, false));
        let matched = false;
        filtered.forEach(function (row) {
            const selected = currentVal !== '' && String(row.id) === currentVal;
            if (selected) { matched = true; }
            $child.append(new Option(row.label, row.id, selected, selected));
        });
        if (!matched) {
            $child.val('');
        }
        $child.attr('data-selected', '');
        $child.trigger('change.select2');
    }

    $('[data-cascade-division]').each(function () {
        const $division = $(this);
        const $district = $($division.data('cascade-division'));
        if (!$district.length) {
            return;
        }
        const targetUpazila = $district.data('cascade-district');
        const $upazila = targetUpazila ? $(targetUpazila) : $();

        $division.on('change', function () {
            filterChildSelect($division, $district, 'data-districts', $district.attr('data-placeholder'));
            if ($upazila.length) {
                filterChildSelect($district, $upazila, 'data-upazilas', $upazila.attr('data-placeholder'));
            }
        });

        if ($upazila.length) {
            $district.on('change', function () {
                filterChildSelect($district, $upazila, 'data-upazilas', $upazila.attr('data-placeholder'));
            });
        }
    });

    // Level radio highlight
    $(document).on('change', '.cm-level-radio input[type="radio"]', function () {
        const name = $(this).attr('name');
        $('input[name="' + name + '"]').closest('.cm-level-radio').removeClass('checked');
        $(this).closest('.cm-level-radio').addClass('checked');
    });

    // Confirm forms
    $(document).on('submit', 'form[data-confirm]', function (e) {
        if (!window.confirm($(this).data('confirm'))) {
            e.preventDefault();
        }
    });

    // Row click live preview on List page
    const $previewRoot = $('[data-committee-previews]');
    if ($previewRoot.length) {
        let previews = {};
        try { previews = JSON.parse($previewRoot.attr('data-committee-previews') || '{}'); } catch (err) { previews = {}; }

        function escapeHtml(text) {
            return $('<div>').text(text || '').html();
        }

        function renderPreview(id) {
            const data = previews[id];
            if (!data) { return; }
            $('[data-preview-acronym]').text(data.acronym || 'SKO');
            $('[data-preview-name]').text(data.name_bn || data.name_en);
            $('[data-preview-status]').text(data.status_label).attr('class', 'cm-pill ' + (data.status_class || 'badge-current'));
            $('[data-preview-org]').text(data.organization);
            $('[data-preview-type]').text(data.type);
            $('[data-preview-level]').text(data.level);
            $('[data-preview-location]').text(data.location);
            $('[data-preview-tenure]').text(data.tenure);
            $('[data-preview-end-date]').text(data.end_date);
            $('[data-preview-ref]').text(data.reference_no);
            $('[data-preview-approval]').text(data.approval_label).attr('class', 'cm-pill ' + (data.approval_class || 'approval-pending'));
            $('[data-preview-approval-no]').text(data.approval_no || '—');
            $('[data-preview-members-count]').text(data.members_count);
            $('[data-preview-show]').attr('href', data.show_url);
            $('[data-preview-edit]').attr('href', data.edit_url);
            if (data.frontend_url) {
                $('[data-preview-frontend]').attr('href', data.frontend_url).removeClass('d-none');
            } else {
                $('[data-preview-frontend]').addClass('d-none');
            }
            $('[data-preview-full-btn]').text('পূর্ণ সদস্য তালিকা দেখুন (' + data.members_count + ')');

            const $list = $('[data-preview-members-list]');
            $list.empty();
            if (!data.members || !data.members.length) {
                $list.append('<p class="text-muted small mb-0">কোনো সদস্য তালিকাভুক্ত হয়নি।</p>');
            } else {
                data.members.forEach(function (m) {
                    const avatar = m.photo
                        ? '<img class="cm-avatar" src="' + escapeHtml(m.photo) + '" alt="">'
                        : '<span class="cm-avatar">' + escapeHtml((m.name || 'S').charAt(0)) + '</span>';
                    $list.append(
                        '<div class="cm-member-mini">'
                        + '<strong>' + escapeHtml(m.no) + '</strong>'
                        + avatar
                        + '<div class="flex-grow-1 min-w-0">'
                        + '<strong class="d-block text-truncate">' + escapeHtml(m.name) + '</strong>'
                        + '<small class="text-muted">' + escapeHtml(m.designation) + '</small>'
                        + '</div>'
                        + '<span class="text-nowrap small fw-semibold">' + escapeHtml(m.phone) + '</span>'
                        + '</div>'
                    );
                });
            }
        }

        $(document).on('click', 'tr[data-committee-row]', function (e) {
            if ($(e.target).closest('a, button, input, form, label').length) { return; }
            const id = $(this).data('committee-row');
            $('tr[data-committee-row]').removeClass('is-selected');
            $(this).addClass('is-selected');
            renderPreview(id);
        });
    }

    // Tab switcher for Details and Edit pages
    $(document).on('click', '[data-cm-tab-target]', function () {
        const target = $(this).data('cm-tab-target');
        const group = $(this).data('cm-tab-group') || 'default';
        $('[data-cm-tab-group="' + group + '"]').removeClass('active');
        $(this).addClass('active');
        $('[data-cm-pane-group="' + group + '"]').addClass('d-none');
        $(target).removeClass('d-none');
    });

    // Create Committee: Add Registered Member via Modal (requires member_id)
    let draftMemIndex = 0;
    const selectedMemberData = {};

    $('#cm-create-member-save').on('click', function () {
        const $memberSelect = $('#cm-draft-member-id');
        const memberId = String($memberSelect.val() || '');
        if (!memberId || !selectedMemberData[memberId]) {
            $('#cm-draft-member-error').text('অনুগ্রহ করে একজন নিবন্ধিত সদস্য নির্বাচন করুন।').removeClass('d-none');
            $memberSelect.select2('open');
            return;
        }

        const $tbody = $('#cm-create-members-body');
        if ($tbody.find('input[data-member-id="' + memberId + '"]').length) {
            $('#cm-draft-member-error').text('এই সদস্য ইতোমধ্যেই তালিকায় যুক্ত আছেন।').removeClass('d-none');
            return;
        }
        $('#cm-draft-member-error').addClass('d-none');

        const d = selectedMemberData[memberId];
        const idx = draftMemIndex++;
        const $desig = $('#cm-draft-designation');
        const desigId = String($desig.val() || '');
        if ($('#cm-member-app-form').length && !desigId) {
            $('#cm-draft-designation-error').removeClass('d-none');
            $desig.select2('open');
            return;
        }
        $('#cm-draft-designation-error').addClass('d-none');
        const desigLabel = desigId ? $desig.find('option:selected').text().trim() : 'সদস্য';
        const desigColor = desigId ? ($desig.find('option:selected').data('color') || 'bg-blue') : 'bg-blue';
        const isExec = $('#cm-draft-executive').is(':checked');
        const isTop = $('#cm-draft-top-leader').is(':checked');

        $tbody.find('tr[data-empty-row]').remove();

        const $tr = $('<tr>').attr('data-draft-idx', idx);
        $tr.append($('<td class="row-idx">').text($tbody.find('tr').length + 1));

        const $nameCell = $('<td>');
        $nameCell.append($('<strong>').text(d.name_bn || d.name_en || d.text));
        if (d.member_code) {
            $nameCell.append($('<small class="d-block text-muted">').text(d.member_code));
        }
        $tr.append($nameCell);

        $tr.append($('<td>').append($('<span>').addClass('cm-pill ' + desigColor).text(desigLabel)));
        $tr.append($('<td>').text(d.workplace || '—'));
        $tr.append($('<td class="text-nowrap">').text(d.phone || '—'));

        const $badgeCell = $('<td>');
        if (isTop) {
            $badgeCell.append('<span class="cm-pill pos-primary me-1">শীর্ষ</span>');
        }
        if (isExec) {
            $badgeCell.append('<span class="cm-pill pos-executive">কার্যকরী</span>');
        }
        if (!isTop && !isExec) {
            $badgeCell.append('<span class="cm-pill pos-general">সাধারণ</span>');
        }
        $tr.append($badgeCell);

        const $actionTd = $('<td>');
        $actionTd.append($('<input>', { type: 'hidden', name: 'members[' + idx + '][member_id]', value: memberId, 'data-member-id': memberId }));
        $actionTd.append($('<input>', { type: 'hidden', name: 'members[' + idx + '][committee_designation_id]', value: desigId }));
        $actionTd.append($('<input>', { type: 'hidden', name: 'members[' + idx + '][designation_label]', value: desigLabel }));
        $actionTd.append($('<input>', { type: 'hidden', name: 'members[' + idx + '][is_executive]', value: isExec ? '1' : '0' }));
        $actionTd.append($('<input>', { type: 'hidden', name: 'members[' + idx + '][is_top_leader]', value: isTop ? '1' : '0' }));
        $actionTd.append('<button type="button" class="cm-icon-btn danger cm-remove-draft-row" title="অপসারণ"><i class="fa-solid fa-trash-can"></i></button>');
        $tr.append($actionTd);

        $tbody.append($tr);
        if (typeof updateApplicationChargeSummary === 'function') {
            updateApplicationChargeSummary();
        }

        // Reset modal
        $memberSelect.val(null).trigger('change');
        $('#cm-create-member-modal-form [data-member-preview]').addClass('d-none');
        $desig.val('').trigger('change.select2');
        $('#cm-draft-executive').prop('checked', true);
        $('#cm-draft-top-leader').prop('checked', false);

        const modalEl = document.getElementById('cmCreateAddMemberModal');
        if (modalEl && window.bootstrap) {
            window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
        }
    });

    $(document).on('click', '.cm-remove-draft-row', function () {
        const $tr = $(this).closest('tr');
        const $tbody = $tr.closest('tbody');
        $tr.remove();
        if (!$tbody.find('tr').length) {
            $tbody.append(
                '<tr data-empty-row><td colspan="7" class="text-center py-4 text-muted">'
                + 'এখনো কোনো সদস্য যুক্ত করা হয়নি। <strong>“+ সদস্য যুক্ত করুন”</strong> বাটনে ক্লিক করে নিবন্ধিত সদস্য নির্বাচন করুন।'
                + '</td></tr>'
            );
        } else {
            $tbody.find('tr').each(function (i) {
                $(this).find('.row-idx').text(i + 1);
            });
        }
        if (typeof updateApplicationChargeSummary === 'function') {
            updateApplicationChargeSummary();
        }
    });

    $(document).on('click', '.cm-remove-row', function () {
        const $tbody = $(this).closest('tbody');
        $(this).closest('tr').remove();
        $tbody.find('tr').each(function (i) {
            $(this).find('.row-idx').text(i + 1);
        });
    });

    // Dynamic Document Row Add on Create page
    $('#cm-add-doc-input').on('click', function () {
        const idx = $('#cm-extra-docs .cm-doc-upload-extra').length + 3;
        $('#cm-extra-docs').append(
            '<div class="cm-doc-card cm-doc-upload-extra">'
            + '<input class="cm-input" name="document_titles[' + idx + ']" placeholder="নথির শিরোনাম">'
            + '<input type="hidden" name="document_types[' + idx + ']" value="other">'
            + '<input class="form-control form-control-sm" type="file" name="documents[' + idx + ']" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx">'
            + '</div>'
        );
    });

    // Member search AJAX Select2 inside modals (read-only preview from members table)
    $('.js-member-search').each(function () {
        const $el = $(this);
        const url = $el.data('search-url');
        const $modal = $el.closest('.modal');
        const excludeCommittee = $el.data('exclude-committee') || '';

        $el.select2({
            width: '100%',
            language: lang,
            dropdownParent: $modal.length ? $modal : undefined,
            placeholder: $el.data('placeholder') || 'সদস্য অনুসন্ধান করুন...',
            allowClear: true,
            ajax: {
                url: url,
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    const $comSelect = $modal.find('select[name="committee_id"]');
                    const $appCommittee = $('#cm-app-committee');
                    return {
                        q: params.term || '',
                        committee_id: excludeCommittee || ($comSelect.length ? $comSelect.val() : '') || ($appCommittee.length ? $appCommittee.val() : '') || '',
                    };
                },
                processResults: function (data) { return { results: data.results || [] }; },
            },
        }).on('select2:select', function (e) {
            const d = e.params.data || {};
            selectedMemberData[String(d.id)] = d;
            const $preview = $modal.find('[data-member-preview]');
            if ($preview.length) {
                const name = d.name_bn || d.name_en || d.text || '—';
                $preview.find('[data-mp-initial]').text(name.charAt(0));
                $preview.find('[data-mp-name]').text(name);
                $preview.find('[data-mp-code]').text(d.member_code || '—');
                $preview.find('[data-mp-phone]').text(d.phone || '—');
                $preview.find('[data-mp-email]').text(d.email || '—');
                $preview.find('[data-mp-workplace]').text(d.workplace || '—');
                $preview.removeClass('d-none');
            }
            $modal.find('#cm-draft-member-error').addClass('d-none');
        }).on('select2:clear', function () {
            $modal.find('[data-member-preview]').addClass('d-none');
        });
    });

    // Populate edit member modal (member identity read-only, committee role editable)
    $(document).on('click', '[data-edit-member]', function () {
        const payload = $(this).data('edit-member');
        const action = $(this).data('action');
        const $modal = $('#cmEditMemberModal');
        $modal.find('form').attr('action', action);
        $modal.find('[data-edit-member-name]').text(payload.name_bn || '—');
        $modal.find('[data-edit-member-code]').text(payload.member_code || '—');
        $modal.find('[data-edit-member-phone]').text(payload.phone || '—');
        $modal.find('[data-edit-member-workplace]').text(payload.workplace || '—');
        $modal.find('[name="committee_designation_id"]').val(payload.committee_designation_id || '').trigger('change.select2');
        $modal.find('[name="status"]').val(payload.status || 'active').trigger('change.select2');
        $modal.find('[name="is_executive"]').prop('checked', Boolean(payload.is_executive));
        $modal.find('[name="is_top_leader"]').prop('checked', Boolean(payload.is_top_leader));
    });

    // Populate committee approval / reject modal
    $(document).on('click', '[data-bs-target="#cmApprovalModal"]', function () {
        const $btn = $(this);
        const decision = $btn.data('decision') || 'approve';
        const $modal = $('#cmApprovalModal');
        $modal.find('form').attr('action', $btn.data('action'));
        $modal.find('input[name="decision"]').val(decision);
        $modal.find('[data-approval-committee-name]').text($btn.data('committee-name') || '');
        $modal.find('input[name="approval_no"]').val($btn.data('approval-no') || '');
        $modal.find('textarea[name="approval_note"]').val('');

        if (decision === 'approve') {
            $modal.find('[data-approval-modal-title]').text('কমিটি অনুমোদন করুন');
            $modal.find('[data-approval-no-wrap]').removeClass('d-none');
            $modal.find('[data-approval-submit-btn]')
                .attr('class', 'cm-btn cm-btn-sm cm-btn-green')
                .html('<i class="fa-solid fa-check"></i> অনুমোদন নিশ্চিত করুন');
        } else {
            $modal.find('[data-approval-modal-title]').text('কমিটির প্রস্তাব প্রত্যাখ্যান করুন');
            $modal.find('[data-approval-no-wrap]').addClass('d-none');
            $modal.find('[data-approval-submit-btn]')
                .attr('class', 'cm-btn cm-btn-sm cm-btn-soft-red')
                .html('<i class="fa-solid fa-xmark"></i> প্রত্যাখ্যান নিশ্চিত করুন');
        }
    });

    // Committee Member Application live charge calculator
    function updateApplicationChargeSummary() {
        const $appForm = $('#cm-member-app-form');
        if (!$appForm.length) { return; }

        const toDigits = function (val) {
            const s = String(val);
            if (lang !== 'bn') { return s; }
            return s.replace(/\d/g, function (d) { return '০১২৩৪৫৬৭৮৯'[Number(d)]; });
        };

        const $selected = $('#cm-app-committee').find('option:selected');
        const levelName = $selected.data('level-name') || '—';
        const unitCharge = parseFloat($selected.data('unit-charge') || '0') || 0;
        const memberCount = $('#cm-create-members-body tr[data-draft-idx]').length;
        const totalCharge = unitCharge * memberCount;

        $('[data-app-level-name]').text(levelName);
        $('[data-app-unit-charge]').text(toDigits(unitCharge.toFixed(2)));
        $('[data-app-member-count]').text(toDigits(memberCount));
        $('[data-app-total-charge]').text(toDigits(totalCharge.toFixed(2)));
    }

    if ($('#cm-member-app-form').length) {
        updateApplicationChargeSummary();
        $('#cm-app-committee').on('change', updateApplicationChargeSummary);
    }

    // Bulk committee approval / rejection on approvals page
    const $bulkBar = $('#cm-bulk-approval-bar');
    if ($bulkBar.length) {
        function toBanglaDigits(num) {
            if (lang !== 'bn') { return String(num); }
            return String(num).replace(/\d/g, function (d) { return '০১২৩৪৫৬৭৮৯'[Number(d)]; });
        }

        function updateBulkSelectionState() {
            const $boxes = $('.cm-approval-checkbox');
            const $checked = $boxes.filter(':checked');
            const count = $checked.length;

            $bulkBar.find('[data-bulk-selected-count]').text('নির্বাচিত: ' + toBanglaDigits(count) + ' টি');
            $bulkBar.find('[data-bulk-decision-btn]').prop('disabled', count === 0);

            const $selectAll = $('#cm-approval-select-all');
            $selectAll.prop('checked', $boxes.length > 0 && count === $boxes.length);
            $selectAll.prop('indeterminate', count > 0 && count < $boxes.length);
        }

        $(document).on('change', '#cm-approval-select-all', function () {
            $('.cm-approval-checkbox').prop('checked', $(this).is(':checked'));
            updateBulkSelectionState();
        });

        $(document).on('change', '.cm-approval-checkbox', updateBulkSelectionState);

        $(document).on('click', '[data-bulk-decision-btn]', function () {
            const $btn = $(this);
            const decision = $btn.data('decision') || 'approve';
            const ids = $('.cm-approval-checkbox:checked').map(function () { return $(this).val(); }).get();
            if (!ids.length) { return; }

            const $modal = $('#cmBulkApprovalModal');
            $modal.find('form').attr('action', $btn.data('action'));
            $modal.find('input[name="decision"]').val(decision);
            $modal.find('textarea[name="approval_note"]').val('');

            const $idsContainer = $modal.find('[data-bulk-id-inputs]').empty();
            ids.forEach(function (id) {
                $idsContainer.append($('<input>', { type: 'hidden', name: 'committee_ids[]', value: id }));
            });

            const countText = toBanglaDigits(ids.length);
            if (decision === 'approve') {
                $modal.find('[data-bulk-modal-title]').text('একাধিক কমিটি অনুমোদন করুন');
                $modal.find('[data-bulk-modal-summary]').text('নির্বাচিত ' + countText + ' টি কমিটি অনুমোদন ও ওয়েবসাইটে প্রকাশ করতে চান?');
                $modal.find('[data-bulk-submit-btn]')
                    .attr('class', 'cm-btn cm-btn-sm cm-btn-green')
                    .html('<i class="fa-solid fa-check-double"></i> অনুমোদন নিশ্চিত করুন');
            } else if (decision === 'reject') {
                $modal.find('[data-bulk-modal-title]').text('একাধিক কমিটি প্রত্যাখ্যান করুন');
                $modal.find('[data-bulk-modal-summary]').text('নির্বাচিত ' + countText + ' টি কমিটির প্রস্তাব প্রত্যাখ্যান করতে চান?');
                $modal.find('[data-bulk-submit-btn]')
                    .attr('class', 'cm-btn cm-btn-sm cm-btn-soft-red')
                    .html('<i class="fa-solid fa-xmark"></i> প্রত্যাখ্যান নিশ্চিত করুন');
            } else {
                $modal.find('[data-bulk-modal-title]').text('অপেক্ষমাণ তালিকায় পাঠান');
                $modal.find('[data-bulk-modal-summary]').text('নির্বাচিত ' + countText + ' টি কমিটি পুনরায় অপেক্ষমাণ তালিকায় পাঠাতে চান?');
                $modal.find('[data-bulk-submit-btn]')
                    .attr('class', 'cm-btn cm-btn-sm cm-btn-light')
                    .html('<i class="fa-solid fa-rotate-left"></i> নিশ্চিত করুন');
            }

            if (window.bootstrap) {
                window.bootstrap.Modal.getOrCreateInstance($modal[0]).show();
            }
        });
    }
});
