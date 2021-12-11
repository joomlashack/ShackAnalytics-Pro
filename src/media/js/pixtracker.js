/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2021 Joomlashack.com. All rights reserved
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 *
 * This file is part of ShackAnalytics-Pro.
 *
 * ShackAnalytics-Pro is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 2 of the License, or
 * (at your option) any later version.
 *
 * ShackAnalytics-Pro is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with ShackAnalytics-Pro.  If not, see <http://www.gnu.org/licenses/>.
 */

jQuery(function($) {
    $.noConflict();

    // Default Joomla submit button actions
    Joomla.submitbutton = function(task) {
        if (task === 'tag.cancel') {
            Joomla.submitform(task, document.getElementById('tag-form'));
        } else if (task !== 'tag.cancel' && document.formvalidator.isValid(document.getElementById('tag-form'))) {
            Joomla.submitform(task, document.getElementById('tag-form'));
        }
    };

    $(document).ready(function() {
        $('.toggle_unpublished input').click(function(evt) {
            let $this = $(this),
                value = parseInt($this.val()),
                $rows = $this.parents('.toggle_items').find('.state-0');

            if (value === 1) {
                $rows.show();
            } else {
                $rows.hide()
            }
        });

        // Opening modal
        $('a.modal-trigger').click(function(e) {
            e.preventDefault();
            let modal    = $('#pp-modal'),
                type     = $(this).data('type'),
                iframe   = $('[name=modal-iframe]'),
                backdrop = '<div id="pp-backdrop" class="modal-backdrop fade in"></div>';

            iframe.data('type', type);

            $('body').append(backdrop).css({'overflow': 'hidden'});
            iframe.attr('src', $(this).attr('href')).one('load', function() {
                modal.find('h3').hide().parent().find('[data-type=' + type + ']').show();
                modal.addClass('in').removeClass('hide out').attr('aria-hidden', 'false');
            });
        });

        $('#pp-modal > div > button').click(function(e) {
            e.preventDefault();

            let iframe   = $('[name=modal-iframe]'),
                action   = $(this).data('action'),
                dismiss  = $(this).data('dismiss'),
                modal    = $('#pp-modal'),
                backdrop = $('#pp-backdrop');

            iframe[0].contentWindow.Joomla.submitbutton($(iframe).data('type') + '.' + action);
            if (action === 'apply' || action === 'save') {
                modal.data('reload', true);
            }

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
    });
});
