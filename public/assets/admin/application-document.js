jQuery(function ($) {
    const modalEl = document.getElementById('documentModal');
    if (!modalEl) return;

    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    const $body = $('#documentBody');
    const $actions = $('#documentPrint, #documentPdf');
    let filename = 'committee';
    let request = null;

    $(document).on('click', '.js-view-document', function () {
        filename = $(this).data('filename');
        if (request) request.abort();
        $actions.prop('disabled', true);
        $body.html('<p class="text-center py-5">লোড হচ্ছে...</p>');
        modal.show();

        request = $.get($(this).data('url'))
            .done(function (html) {
                $body.html(html);
                // A login page or error page must not be printed as the document
                $actions.prop('disabled', $body.find('.cad-page').length === 0);
            })
            .fail(function (xhr, status) {
                if (status !== 'abort') {
                    $body.html('<p class="text-center text-danger py-5">ডকুমেন্ট লোড করা যায়নি। পেজ রিফ্রেশ করে আবার চেষ্টা করুন।</p>');
                }
            });
    });

    $('#documentPrint').on('click', function () {
        const frame = document.createElement('iframe');
        frame.style.cssText = 'position:fixed;width:0;height:0;border:0';
        document.body.appendChild(frame);

        const doc = frame.contentDocument;
        doc.open();
        doc.write('<!doctype html><html lang="bn"><head><meta charset="utf-8"><title> </title></head><body style="margin:0">' + $body.html() + '</body></html>');
        doc.close();

        frame.contentWindow.onafterprint = () => frame.remove();
        setTimeout(function () {
            frame.contentWindow.focus();
            frame.contentWindow.print();
        }, 300);
    });

    $('#documentPdf').on('click', async function () {
        if (!window.html2canvas || !window.jspdf) {
            alert('PDF লাইব্রেরি লোড হয়নি। ইন্টারনেট সংযোগ দেখে আবার চেষ্টা করুন।');
            return;
        }
        $actions.prop('disabled', true);
        try {
            await document.fonts.ready;
            const pdf = new window.jspdf.jsPDF({ unit: 'mm', format: 'a4' });
            const pages = $body.find('.cad-page').toArray();
            for (let i = 0; i < pages.length; i++) {
                const canvas = await html2canvas(pages[i], { scale: 2, backgroundColor: '#ffffff' });
                if (i > 0) pdf.addPage();
                pdf.addImage(canvas.toDataURL('image/jpeg', 0.95), 'JPEG', 0, 0, 210, 297);
            }
            pdf.save(filename + '.pdf');
        } catch (error) {
            console.error(error);
            alert('PDF তৈরি করা যায়নি।');
        } finally {
            $actions.prop('disabled', false);
        }
    });
});
