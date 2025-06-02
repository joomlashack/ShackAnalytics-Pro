/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2025 Joomlashack.com. All rights reserved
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
    /**
     * @param {Event} task
     *
     * @return void
     */
    window.Joomla.submitbutton = function(task) {
        if (task === 'tag.cancel') {
            Joomla.submitform(task, document.getElementById('tag-form'));
        } else if (task !== 'tag.cancel' && document.formvalidator.isValid(document.getElementById('tag-form'))) {
            Joomla.submitform(task, document.getElementById('tag-form'));
        }
    };

    /**
     * @param {HTMLElement} button
     * @param {string}      modalId
     * @param {string}      task
     */
    window.shackProcessModal = function(button, modalId, task) {
        let $iframe = jQuery('#' + modalId + ' iframe');

        if ($iframe.length) {
            $iframe.get(0).contentWindow.Joomla.submitbutton(task);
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
    });
});
