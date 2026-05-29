(function ($) {
    'use strict';

    function refreshIndexes() {
        $('#mojasmc-slides-list .mojasmc-slide-row').each(function (index) {
            $(this).find('input').each(function () {
                const name = $(this).attr('name');

                if (!name) {
                    return;
                }

                const newName = name.replace(/mojasmc_slides\[[^\]]+\]/, 'mojasmc_slides[' + index + ']');
                $(this).attr('name', newName);
            });

            $(this).find('.mojasmc-slide-title').text('Slide ' + (index + 1));
        });
    }

    function bindUpload(context) {
        $(context).find('.mojasmc-upload-button').off('click').on('click', function (e) {
            e.preventDefault();

            const button = $(this);
            const box = button.closest('.mojasmc-upload-box');
            const urlInput = box.find('.mojasmc-image-url');
            const idInput = box.find('.mojasmc-image-id');
            const preview = box.find('.mojasmc-preview');

            const frame = wp.media({
                title: mojasmcAdmin.chooseImage || 'Choose Image',
                button: {
                    text: mojasmcAdmin.useImage || 'Use this image'
                },
                multiple: false
            });

            frame.on('select', function () {
                const attachment = frame.state().get('selection').first().toJSON();

                urlInput.val(attachment.url);
                idInput.val(attachment.id);
                preview.html('<img src="' + attachment.url + '" alt="">');
            });

            frame.open();
        });

        $(context).find('.mojasmc-clear-image').off('click').on('click', function (e) {
            e.preventDefault();

            const box = $(this).closest('.mojasmc-upload-box');

            box.find('.mojasmc-image-url').val('');
            box.find('.mojasmc-image-id').val('');
            box.find('.mojasmc-preview').empty();
        });
    }

    $(document).ready(function () {
        const list = $('#mojasmc-slides-list');
        const template = $('#mojasmc-slide-template').html();

        if ($.fn.wpColorPicker) {
            $('.mojasmc-color-field').wpColorPicker();
        }

        refreshIndexes();
        bindUpload(document);

        $('#mojasmc-add-slide').on('click', function () {
            const index = list.find('.mojasmc-slide-row').length;
            const html = template.replace(/__INDEX__/g, index);

            list.append(html);
            refreshIndexes();
            bindUpload(list.find('.mojasmc-slide-row').last());
        });

        list.on('click', '.mojasmc-remove-slide', function () {
            if (!window.confirm(mojasmcAdmin.removeSlide || 'Remove this slide?')) {
                return;
            }

            $(this).closest('.mojasmc-slide-row').remove();
            refreshIndexes();
        });

        if (list.length && $.fn.sortable) {
            list.sortable({
                items: '.mojasmc-slide-row',
                handle: '.mojasmc-slide-top',
                update: refreshIndexes
            });
        }
    });
})(jQuery);