/**
 * @contact        Joomlashack <help@joomlashack.com>
 * @link            https://www.joomlashack.com
 * @copyright    Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright    Copyright © Joomlashack 2018 All Rights Reserved.
 * @license        GNU General Public License version 2 or later; see LICENSE.txt
 */

jQuery(function($) {
    $.noConflict();

    // Def Joomla submit button actions
    Joomla.submitbutton = function(task) {
        if (task == 'tag.cancel') {
            Joomla.submitform(task, document.getElementById('tag-form'));
        } else if (task != 'tag.cancel' && document.formvalidator.isValid(document.id('tag-form'))) {
            Joomla.submitform(task, document.getElementById('tag-form'));
        }
    };

    // Run on DOM ready
    $(document).ready(function() {

        // Toggle unpublished Articles / Menu items
        $('[id^=toggle_] label').click(function() {
            // Def vars
            var label = $(this),
                radio = $('#' + $(this).attr('for')),
                value = radio.val(),
                run   = label.not('active'),
                rows  = $('#' + $(this).parent().attr('id').split('_')[1] + ' .state-0');
            // Checking state
            if (run) {
                if (value == 1) {
                    label.addClass('active btn-success');
                    label.siblings('label').removeClass('active btn-danger');
                    rows.show();
                } else {
                    label.addClass('active btn-danger');
                    label.siblings('label').removeClass('active btn-success');
                    rows.hide();
                }
            }
        });

        // Opening modal
        $('a.modal-trigger').click(function(e) {
            // Prevent link action
            e.preventDefault();
            // Def vars
            var modal    = $('#pp-modal'),
                type     = $(this).data('type'),
                iframe   = $('[name=modal-iframe]'),
                backdrop = '<div id="pp-backdrop" class="modal-backdrop fade in"></div>';
            // Set data type
            iframe.data('type', type);
            // Open modal
            $('body').append(backdrop).css({'overflow': 'hidden'});
            iframe.attr('src', $(this).attr('href')).one('load', function() {
                modal.find('h3').hide().parent().find('[data-type=' + type + ']').show();
                modal.addClass('in').removeClass('hide out').attr('aria-hidden', 'false');
            });
        });
        // Triggering tools
        $('#pp-modal > div > button').click(function(e) {
            e.preventDefault();
            // Def vars
            var iframe   = $('[name=modal-iframe]'),
                action   = $(this).data('action'),
                dismiss  = $(this).data('dismiss'),
                modal    = $('#pp-modal'),
                backdrop = $('#pp-backdrop');
            // Trigger action in iframe
            iframe[0].contentWindow.Joomla.submitbutton($(iframe).data('type') + '.' + action);
            // Set page to reload when data is stored
            if (action == 'apply' || action == 'save') {
                modal.data('reload', true);
            }
            // Close modal
            if (dismiss) {
                modal.removeClass('in').addClass('out hide').attr('aria-hidden', 'true');
                // Wait for the iframe page to load
                iframe.one('load', function() {
                    // Reload main page
                    if (modal.data('reload')) {
                        location.reload();
                    } else {
                        backdrop.remove();
                        $('body').css({'overflow': 'auto'});
                    }
                });
            }
        });

        // Store selected tab in the hash value
        $('ul.nav-tabs > li > a').on('shown.bs.tab', function(e) {
            var tab = 'T' + $(this).attr("href").substr(1);
            window.location.hash = tab;
        });
        // Load and select tab from the hash value
        var tab = window.location.hash.substr(2);
        $('ul.nav-tabs > li > a[href="#' + tab + '"]').tab('show');

        // Check header script for script tags
        $('#jform_head_script').change(function() {
            // Def vars
            var text  = $(this).val(),
                regex = /<script|<\/script>/ig;
            // Handle
            if (text.match(regex) != null) {
                alert($(this).attr('placeholder'));
            }
        });
    });
});