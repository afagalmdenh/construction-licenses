// assets/js/script.js

$(document).ready(function() {
    'use strict';

    // ================== عناصر مشتركة ==================
    const $body = $('body');
    const $window = $(window);

    // ================== معاينة الصورة قبل الرفع ==================
    const $imageInput = $('#croki_image_input');
    if ($imageInput.length) {
        // إنشاء عنصر المعاينة إن لم يكن موجوداً
        if ($('#image_preview').length === 0) {
            $imageInput.after('<img id="image_preview" src="#" alt="معاينة الصورة" style="max-width: 200px; max-height: 200px; margin-top: 15px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); display: none;" />');
        }

        $imageInput.on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#image_preview').attr('src', e.target.result).fadeIn(300);
                };
                reader.readAsDataURL(file);
            } else {
                $('#image_preview').fadeOut(300);
            }
        });
    }

    // ================== عرض الصور بشكل منبثق (Modal) ==================
    $(document).on('click', '.img-preview', function() {
        const imgSrc = $(this).attr('src');
        // إنشاء modal ديناميكي
        const modalHtml = `
            <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content" style="background: transparent; border: none;">
                        <div class="modal-body text-center">
                            <img src="${imgSrc}" class="modal-img img-fluid" style="border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
                        </div>
                    </div>
                </div>
            </div>
        `;
        $body.append(modalHtml);
        $('#imageModal').modal('show').on('hidden.bs.modal', function() {
            $(this).remove();
        });
    });

    // ================== تأكيد الحذف ==================
    $(document).on('click', '.delete-confirm', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        if (confirm('⚠️ هل أنت متأكد من حذف هذا الطلب؟ لا يمكن التراجع عن هذا الإجراء.')) {
            window.location.href = url;
        }
    });

    // ================== التحقق من صحة النموذج ==================
    $('form.needs-validation').on('submit', function(e) {
        let isValid = true;
        const $requiredFields = $(this).find('[required]');

        $requiredFields.each(function() {
            const $field = $(this);
            if ($field.val().trim() === '') {
                $field.addClass('is-invalid');
                isValid = false;
            } else {
                $field.removeClass('is-invalid');
            }
        });

        if (!isValid) {
            e.preventDefault();
            // عرض رسالة منبثقة أنيقة (يمكن استبدالها بتوست)
            const $alert = $('<div class="alert alert-danger">❌ الرجاء ملء جميع الحقول الإجبارية.</div>');
            $(this).prepend($alert);
            setTimeout(() => $alert.fadeOut(300, function() { $(this).remove(); }), 3000);
        }
    });

    // ================== تنسيق التاريخ الهجري تلقائياً ==================
    $('input[name="date_hijri"]').on('input', function() {
        let value = $(this).val().replace(/[^\d]/g, '');
        if (value.length > 2 && value.length <= 5) {
            value = value.slice(0,2) + '/' + value.slice(2);
        } else if (value.length > 5) {
            value = value.slice(0,2) + '/' + value.slice(2,5) + '/' + value.slice(5,8);
        }
        $(this).val(value);
    });

    // ================== زر العودة للأعلى ==================
    let $scrollBtn = $('#scrollTopBtn');
    if ($scrollBtn.length === 0) {
        $scrollBtn = $('<button id="scrollTopBtn"><i class="fas fa-arrow-up"></i></button>').appendTo('body');
    }

    $window.on('scroll', function() {
        if ($window.scrollTop() > 300) {
            $scrollBtn.fadeIn(300);
        } else {
            $scrollBtn.fadeOut(300);
        }
    });

    $scrollBtn.on('click', function() {
        $('html, body').animate({ scrollTop: 0 }, 500, 'easeInOutCubic');
    });

    // ================== تأثير hover للصفوف في الجدول ==================
    $('.table tbody tr').hover(
        function() { $(this).addClass('table-primary'); },
        function() { $(this).removeClass('table-primary'); }
    );

    // ================== استخراج رسائل من URL وعرضها ==================
    const urlParams = new URLSearchParams(window.location.search);
    const msg = urlParams.get('msg');
    if (msg) {
        const decodedMsg = decodeURIComponent(msg);
        const $alert = $('<div class="alert alert-success">✅ ' + decodedMsg + '</div>').prependTo('.container-fluid').hide().fadeIn(500);
        setTimeout(() => $alert.fadeOut(300, function() { $(this).remove(); }), 5000);
    }

    // ================== تحميل متأخر للصور (Lazy Loading) ==================
    $('img[data-src]').each(function() {
        const $img = $(this);
        $img.attr('src', $img.data('src')).on('load', function() {
            $img.addClass('loaded');
        });
    });

    // ================== تأثير ظهور تدريجي للعناصر عند التمرير (بسيط) ==================
    const animateOnScroll = function() {
        $('.card, .view-section').each(function() {
            const elementTop = $(this).offset().top;
            const viewportTop = $window.scrollTop();
            const windowHeight = $window.height();
            if (elementTop < viewportTop + windowHeight - 50) {
                $(this).addClass('fadeInUp');
            }
        });
    };

    // إضافة كلاس افتراضي للعناصر
    $('.card, .view-section').css('opacity', '0').css('transform', 'translateY(20px)').css('transition', 'all 0.5s');
    animateOnScroll();
    $window.on('scroll', animateOnScroll);
});